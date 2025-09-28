<?php

namespace App\Http\Controllers;

use App\Models\DeliveryNote;
use App\Models\DeliveryNoteItem;
use App\Models\Project;
use App\Models\ProjectProduct;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Barryvdh\DomPDF\Facade\Pdf;

class DeliveryNoteController extends Controller
{
    /**
     * List semua surat jalan
     */
    public function index()
    {
        $deliveryNotes = DeliveryNote::with('project.client')
            ->latest()
            ->paginate(10);

        return view('delivery_notes.index', compact('deliveryNotes'));
    }

    /**
     * Form create surat jalan
     */
    public function create()
    {
        $projects = Project::with('client')
            ->where('status', 'deal')
            ->get();

        return view('delivery_notes.create', compact('projects'));
    }

    /**
     * API lama: ambil item project + sisa pengiriman
     */
    public function getProjectItems($id)
    {
        try {
            $project = Project::with(['projectProducts.product', 'projectProducts.deliveryNoteItems'])
                ->findOrFail($id);

            $items = $project->projectProducts->map(function ($pp) {
                $delivered = method_exists($pp, 'deliveryNoteItems')
                    ? $pp->deliveryNoteItems()->sum('qty')
                    : 0;

                $remaining = max(0, $pp->quantity - $delivered);

                return [
                    'product_id'    => $pp->product_id,
                    'product_name'  => $pp->product ? $pp->product->name : '-',
                    'ordered_qty'   => $pp->quantity,
                    'delivered_qty' => $delivered,
                    'remaining_qty' => $remaining,
                ];
            });

            return response()->json($items);

        } catch (\Exception $e) {
            return response()->json(['error' => 'Gagal memuat data produk: ' . $e->getMessage()], 500);
        }
    }

    /**
     * API baru: ambil semua produk sesuai project (untuk form create surat jalan)
     */
    public function getProjectProducts($projectId)
    {
        try {
            $project = Project::with(['projectProducts.product'])->findOrFail($projectId);

            $items = $project->projectProducts->map(function ($pp) {
                return [
                    'id'   => $pp->product_id,
                    'name' => $pp->product ? $pp->product->name : '-',
                    'qty'  => $pp->quantity,
                ];
            });

            return response()->json($items);

        } catch (\Exception $e) {
            return response()->json(['error' => 'Gagal memuat produk project: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Simpan surat jalan
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'project_id'         => 'required|exists:projects,id',
            'client_address'     => 'required|string|max:255',
            'date'               => 'required|date',
            'items'              => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.qty'        => 'required|integer|min:0',
        ]);

        DB::beginTransaction();

        try {
            // Validasi qty item
            foreach ($validated['items'] as $item) {
                $pp = ProjectProduct::where('project_id', $validated['project_id'])
                    ->where('product_id', $item['product_id'])
                    ->with(['deliveryNoteItems', 'product'])
                    ->first();

                if (!$pp) {
                    throw new \Exception("Produk tidak ditemukan di project.");
                }

                $delivered = $pp->deliveryNoteItems()->sum('qty');
                $remaining = max(0, $pp->quantity - $delivered);

                if ($item['qty'] > $remaining) {
                    $productName = $pp->product ? $pp->product->name : 'Produk';
                    throw new \Exception("Jumlah kirim untuk {$productName} melebihi sisa pesanan ({$remaining}).");
                }
            }

            // Simpan header surat jalan
            $deliveryNote = DeliveryNote::create([
                'project_id'     => $validated['project_id'],
                'client_address' => $validated['client_address'],
                'date'           => $validated['date'],
                'user_id'        => auth()->id(),
            ]);

            // Simpan detail item
            foreach ($validated['items'] as $item) {
                if ($item['qty'] > 0) {
                    $pp = ProjectProduct::where('project_id', $validated['project_id'])
                        ->where('product_id', $item['product_id'])
                        ->first();

                    DeliveryNoteItem::create([
                        'delivery_note_id'   => $deliveryNote->id,
                        'project_product_id' => $pp->id,
                        'product_id'         => $item['product_id'],
                        'qty'                => $item['qty'],
                    ]);
                }
            }

            DB::commit();

            // Generate PDF & simpan file
            try {
                $deliveryNote->load('project.client', 'items.product');
                $pdf = Pdf::loadView('pdf.delivery-note', compact('deliveryNote'))->setPaper('A4', 'portrait');

                $storagePath = "delivery-notes/SuratJalan-{$deliveryNote->id}.pdf";
                Storage::disk('public')->put($storagePath, $pdf->output());
            } catch (\Exception $e) {
                \Log::error("Gagal generate PDF surat jalan #{$deliveryNote->id}: " . $e->getMessage());
            }

            return redirect()->route('delivery_notes.show', $deliveryNote->id)
                ->with('success', '✅ Surat Jalan berhasil dibuat.');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['items' => $e->getMessage()])->withInput();
        }
    }

    /**
     * Detail surat jalan
     */
    public function show(DeliveryNote $deliveryNote)
    {
        $deliveryNote->load('project.client', 'items.projectProduct.product', 'items.projectProduct.deliveryNoteItems');

        // Tambahkan field tambahan untuk tiap item
        $deliveryNote->items->transform(function ($item) use ($deliveryNote) {
            $pp = $item->projectProduct;

            $item->ordered_qty      = $pp->quantity ?? 0;
            $item->delivered_before = $pp->deliveryNoteItems
                ->where('delivery_note_id', '!=', $deliveryNote->id)
                ->sum('qty');
            $item->delivered_now    = $item->qty;

            return $item;
        });

        return view('delivery_notes.show', compact('deliveryNote'));
    }

    /**
     * Cetak surat jalan ke PDF
     */
    public function pdf($id)
    {
        $deliveryNote = DeliveryNote::with('project.client', 'items.projectProduct.product', 'items.projectProduct.deliveryNoteItems')
            ->findOrFail($id);

        // Tambahkan field tambahan untuk PDF
        $deliveryNote->items->transform(function ($item) use ($deliveryNote) {
            $pp = $item->projectProduct;

            $item->ordered_qty      = $pp->quantity ?? 0;
            $item->delivered_before = $pp->deliveryNoteItems
                ->where('delivery_note_id', '!=', $deliveryNote->id)
                ->sum('qty');
            $item->delivered_now    = $item->qty;

            return $item;
        });

        $pdf = Pdf::loadView('pdf.delivery-note', compact('deliveryNote'))
            ->setPaper('A4', 'portrait');

        return $pdf->download("SuratJalan-{$deliveryNote->id}.pdf");
    }
}
