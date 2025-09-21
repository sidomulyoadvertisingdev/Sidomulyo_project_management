<?php

namespace App\Http\Controllers;

use App\Models\DeliveryNote;
use App\Models\DeliveryNoteItem;
use App\Models\Project;
use App\Models\ProjectProduct; // pastikan ada model ini
use Illuminate\Http\Request;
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
     * API: ambil item project + sisa pengiriman
     */
    public function getProjectItems($id)
    {
        $project = Project::with(['projectProducts.product', 'projectProducts.deliveryNoteItems'])
            ->findOrFail($id);

        $items = $project->projectProducts->map(function ($pp) {
            $delivered = $pp->deliveryNoteItems->sum('qty');
            return [
                'product_id'    => $pp->product_id,
                'product_name'  => $pp->product->name ?? '-',
                'ordered_qty'   => $pp->quantity,
                'delivered_qty' => $delivered,
                'remaining_qty' => max(0, $pp->quantity - $delivered),
            ];
        });

        return response()->json($items);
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

        // Cek validasi qty tidak boleh melebihi sisa
        foreach ($validated['items'] as $item) {
            $pp = ProjectProduct::where('project_id', $validated['project_id'])
                ->where('product_id', $item['product_id'])
                ->with('deliveryNoteItems')
                ->first();

            $delivered = $pp->deliveryNoteItems->sum('qty');
            $remaining = $pp->quantity - $delivered;

            if ($item['qty'] > $remaining) {
                return back()->withErrors([
                    "Jumlah kirim untuk {$pp->product->name} melebihi sisa pesanan ({$remaining})."
                ])->withInput();
            }
        }

        // Simpan surat jalan
        $deliveryNote = DeliveryNote::create([
            'project_id'     => $validated['project_id'],
            'client_address' => $validated['client_address'],
            'date'           => $validated['date'],
        ]);

        // Simpan item surat jalan
        foreach ($validated['items'] as $item) {
            if ($item['qty'] > 0) {
                DeliveryNoteItem::create([
                    'delivery_note_id' => $deliveryNote->id,
                    'product_id'       => $item['product_id'],
                    'qty'              => $item['qty'],
                ]);
            }
        }

        return redirect()->route('delivery_notes.show', $deliveryNote->id)
            ->with('success', '✅ Surat Jalan berhasil dibuat.');
    }

    /**
     * Detail surat jalan
     */
    public function show(DeliveryNote $deliveryNote)
    {
        $deliveryNote->load('project.client', 'items.product');
        return view('delivery_notes.show', compact('deliveryNote'));
    }

    /**
     * Cetak surat jalan ke PDF
     */
    public function pdf($id)
    {
        $deliveryNote = DeliveryNote::with('project.client', 'items.product')->findOrFail($id);

        $pdf = Pdf::loadView('pdf.delivery-note', compact('deliveryNote'))
            ->setPaper('A4', 'portrait');

        return $pdf->download("SuratJalan-{$deliveryNote->id}.pdf");
    }
}
