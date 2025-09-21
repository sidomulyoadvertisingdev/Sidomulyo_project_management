<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Client;
use App\Models\User;
use App\Models\Invoice;
use App\Models\Product;
use App\Models\ProjectNegotiation; // ✅ untuk history negosiasi
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;

class ProjectController extends Controller
{
    /**
     * List project + filter
     */
    public function index(Request $request)
    {
        $query = Project::with(['client', 'owner', 'products', 'projectProducts.product']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('user_id')) {
            $query->where('user_id', $request->user_id);
        }

        if ($request->filled('start_date') && $request->filled('end_date')) {
            $query->whereBetween('start_date', [$request->start_date, $request->end_date]);
        }

        $projects   = $query->latest()->paginate(10);
        $users      = User::all();
        $marketings = User::where('role', 'marketing')->get();

        return view('projects.index', compact('projects', 'users', 'marketings'));
    }

    /**
     * Form create
     */
    public function create()
    {
        $clients    = Client::all();
        $users      = User::all();
        $marketings = User::where('role', 'marketing')->get();
        $products   = Product::all();

        return view('projects.create', compact('clients', 'users', 'marketings', 'products'));
    }

    /**
     * Store project
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'        => 'required|string|max:255',
            'description' => 'nullable|string',
            'client_id'   => 'nullable|exists:clients,id',
            'user_id'     => 'required|exists:users,id',
            'terms'       => 'nullable|string',
            'start_date'  => 'nullable|date',
            'end_date'    => 'nullable|date|after_or_equal:start_date',
        ]);

        $validated['status'] = 'pengajuan';

        DB::transaction(function () use ($validated, $request) {
            $project = Project::create($validated);

            $grandTotal = 0;

            // Produk lama (pivot)
            if ($request->has('products')) {
                $sync = [];
                foreach ($request->products as $p) {
                    if (empty($p['id'])) continue;

                    $total = $p['total_price'] ?? 0;
                    $grandTotal += $total;

                    $sync[$p['id']] = [
                        'quantity'    => $p['quantity'] ?? 1,
                        'width'       => $p['width'] ?? 0,
                        'height'      => $p['height'] ?? 0,
                        'total_area'  => $p['total_area'] ?? 0,
                        'price'       => $p['price'] ?? 0,
                        'total_price' => $total,
                    ];
                }
                if (!empty($sync)) {
                    $project->products()->sync($sync);
                }
            }

            // Produk baru (project_products)
            if ($request->has('product_id')) {
                foreach ($request->product_id as $index => $productId) {
                    if (!$productId) continue;

                    $total = $request->total_price[$index] ?? 0;
                    $grandTotal += $total;

                    $project->projectProducts()->create([
                        'product_id'  => $productId,
                        'quantity'    => $request->quantity[$index] ?? 1,
                        'width'       => $request->width[$index] ?? 0,
                        'height'      => $request->height[$index] ?? 0,
                        'total_area'  => $request->total_area[$index] ?? 0,
                        'price'       => $request->price[$index] ?? 0,
                        'total_price' => $total,
                    ]);
                }
            }

            $project->update(['offer' => $grandTotal]);
        });

        return redirect()->route('projects.index')
            ->with('success', 'Project berhasil dibuat.');
    }

    /**
     * Edit form
     */
    public function edit(Project $project)
    {
        $clients    = Client::all();
        $users      = User::all();
        $marketings = User::where('role', 'marketing')->get();
        $products   = Product::all();

        $project->load('products', 'projectProducts.product');

        return view('projects.edit', compact('project', 'clients', 'users', 'marketings', 'products'));
    }

    /**
     * Update project
     */
    public function update(Request $request, Project $project)
    {
        $validated = $request->validate([
            'name'        => 'required|string|max:255',
            'description' => 'nullable|string',
            'client_id'   => 'nullable|exists:clients,id',
            'user_id'     => 'required|exists:users,id',
            'terms'       => 'nullable|string',
            'status'      => 'required|in:pengajuan,negosiasi,deal,progress,completed,on_hold,cancelled,diterima',
            'start_date'  => 'nullable|date',
            'end_date'    => 'nullable|date|after_or_equal:start_date',
        ]);

        DB::transaction(function () use ($validated, $project, $request) {
            $project->update($validated);

            $grandTotal = 0;

            // Produk lama (pivot)
            $sync = [];
            if ($request->has('products')) {
                foreach ($request->products as $p) {
                    if (empty($p['id'])) continue;

                    $total = $p['total_price'] ?? 0;
                    $grandTotal += $total;

                    $sync[$p['id']] = [
                        'quantity'    => $p['quantity'] ?? 1,
                        'width'       => $p['width'] ?? 0,
                        'height'      => $p['height'] ?? 0,
                        'total_area'  => $p['total_area'] ?? 0,
                        'price'       => $p['price'] ?? 0,
                        'total_price' => $total,
                    ];
                }
                $project->products()->sync($sync);
            }

            // Produk baru (project_products)
            $project->projectProducts()->delete();

            if ($request->has('product_id')) {
                foreach ($request->product_id as $index => $productId) {
                    if (!$productId) continue;

                    $total = $request->total_price[$index] ?? 0;
                    $grandTotal += $total;

                    $project->projectProducts()->create([
                        'product_id'  => $productId,
                        'quantity'    => $request->quantity[$index] ?? 1,
                        'width'       => $request->width[$index] ?? 0,
                        'height'      => $request->height[$index] ?? 0,
                        'total_area'  => $request->total_area[$index] ?? 0,
                        'price'       => $request->price[$index] ?? 0,
                        'total_price' => $total,
                    ]);
                }
            }

            $project->update(['offer' => $grandTotal]);
        });

        return redirect()->route('projects.index')
            ->with('success', 'Project berhasil diperbarui.');
    }

    /**
     * Soft delete
     */
    public function destroy(Project $project)
    {
        $project->delete();
        return redirect()->route('projects.index')
            ->with('success', 'Project berhasil dihapus.');
    }

    public function restore($id)
    {
        $project = Project::withTrashed()->findOrFail($id);
        $project->restore();

        return redirect()->route('projects.index')
            ->with('success', 'Project berhasil direstore.');
    }

    public function forceDelete($id)
    {
        $project = Project::withTrashed()->findOrFail($id);
        $project->forceDelete();

        return redirect()->route('projects.index')
            ->with('success', 'Project dihapus permanen.');
    }

    /**
     * Deal project → generate invoice
     */
    public function deal($id)
    {
        DB::transaction(function () use ($id) {
            $project = Project::findOrFail($id);

            $project->update(['status' => 'deal']);

            $total = $project->offer ?? 0;
            $terms = json_decode($project->terms, true) ?? [];

            if (empty($terms)) {
                Invoice::create([
                    'project_id'     => $project->id,
                    'invoice_number' => 'INV-' . str_pad($project->id, 5, '0', STR_PAD_LEFT) . '-1',
                    'amount'         => $total,
                    'issue_date'     => now(),
                    'due_date'       => now()->addDays(30),
                    'status'         => 'unpaid',
                ]);
            } else {
                foreach ($terms as $index => $term) {
                    $percent = $term['percent'] ?? 0;
                    $amount  = ($total * $percent) / 100;

                    Invoice::create([
                        'project_id'     => $project->id,
                        'invoice_number' => 'INV-' . str_pad($project->id, 5, '0', STR_PAD_LEFT) . '-' . ($index + 1),
                        'amount'         => $amount,
                        'issue_date'     => now(),
                        'due_date'       => now()->addDays($term['due_days'] ?? 30),
                        'status'         => 'unpaid',
                    ]);
                }
            }
        });

        return redirect()->route('projects.index')
            ->with('success', 'Project berhasil di-deal & invoice otomatis dibuat.');
    }

    /**
     * Terima project
     */
    public function terima($id)
    {
        $project = Project::findOrFail($id);
        $project->update(['status' => 'diterima']);

        return redirect()->route('projects.index')
            ->with('success', "Project '{$project->name}' berhasil diterima.");
    }

    /**
     * Export PDF
     */
    public function exportPdf($id)
    {
        $project = Project::with(['client', 'products', 'projectProducts.product'])->findOrFail($id);
        $pdf     = Pdf::loadView('pdf.project-detail', compact('project'));

        return $pdf->download("project_{$project->id}.pdf");
    }

    /**
     * Negosiasi
     */
    public function negosiasi($id)
    {
        $project = Project::findOrFail($id);
        return view('projects.negosiasi', compact('project'));
    }

    public function storeNegosiasi(Request $request, $id)
    {
        $project = Project::findOrFail($id);

        $validated = $request->validate([
            'offer' => 'required|numeric|min:0',
            'terms' => 'nullable|string',
            'notes' => 'nullable|string',
        ]);

        ProjectNegotiation::create([
            'project_id' => $project->id,
            'offer'      => $validated['offer'],
            'terms'      => $validated['terms'] ?? null,
            'notes'      => $validated['notes'] ?? null,
            'user_id'    => auth()->id(),
        ]);

        $project->update([
            'offer'  => $validated['offer'],
            'terms'  => $validated['terms'] ?? null,
            'notes'  => $validated['notes'] ?? null,
            'status' => 'negosiasi',
        ]);

        return redirect()->route('projects.index')
            ->with('success', 'Project berhasil masuk tahap negosiasi & history dicatat.');
    }

    /**
     * Show detail
     */
    public function show(Project $project)
    {
        $project->load('products', 'projectProducts.product', 'negotiations.user');
        return view('projects.show', compact('project'));
    }

    /**
     * Cancel project
     */
    public function cancel($id)
    {
        $project = Project::findOrFail($id);
        $project->update(['status' => 'cancelled']);

        return redirect()->route('projects.index')
            ->with('success', 'Project berhasil dibatalkan.');
    }

    /**
     * API get project items
     */
    public function getProjectItems($id)
    {
        $project = Project::with(['projectProducts.product', 'deliveryNotes.items'])->findOrFail($id);

        $items = $project->projectProducts->map(function ($pp) {
            $delivered = $pp->deliveryNoteItems()->sum('qty');
            return [
                'product_id'    => $pp->product_id,
                'product_name'  => $pp->product->name,
                'ordered_qty'   => $pp->quantity,
                'delivered_qty' => $delivered,
                'remaining_qty' => max(0, $pp->quantity - $delivered),
            ];
        });

        return response()->json($items);
    }

    public function items(Project $project)
    {
        $items = $project->orders()->with('product')->get()->map(function ($order) {
            return [
                'product_id'    => $order->product_id,
                'product_name'  => $order->product->name,
                'ordered_qty'   => $order->quantity,
                'delivered_qty' => $order->delivered_qty,
                'remaining_qty' => $order->quantity - $order->delivered_qty,
            ];
        });

        return response()->json($items);
    }
}
