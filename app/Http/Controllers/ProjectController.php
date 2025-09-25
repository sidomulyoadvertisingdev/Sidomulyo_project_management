<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Client;
use App\Models\User;
use App\Models\Invoice;
use App\Models\Product;
use App\Models\ProjectNegotiation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Services\Activities\ActivityService;

class ProjectController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:view_project')->only(['index','show']);
        $this->middleware('permission:create_project')->only(['create','store']);
        $this->middleware('permission:edit_project')->only(['edit','update']);
        $this->middleware('permission:delete_project')->only(['destroy','restore','forceDelete']);
        $this->middleware('permission:export_po')->only(['exportPdf']);
        $this->middleware('permission:send_project')->only(['send']);
        $this->middleware('permission:back_project')->only(['back']);
        $this->middleware('permission:negosiasi_project')->only(['negosiasi','storeNegosiasi']);
    }

    /**
     * List project (hanya project milik user atau target user)
     */
    public function index(Request $request)
    {
        $query = Project::with(['client', 'owner', 'targetUser', 'products', 'projectProducts.product'])
            ->where(function ($q) {
                $q->where('user_id', auth()->id())
                  ->orWhere('target_user_id', auth()->id());
            });

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('start_date') && $request->filled('end_date')) {
            $query->whereBetween('start_date', [$request->start_date, $request->end_date]);
        }

        $projects   = $query->latest()->paginate(10);
        $users      = User::all();
        $marketings = User::where('role', 'marketing')->get();

        return view('projects.index', compact('projects', 'users', 'marketings'));
    }

    public function create()
    {
        $clients    = Client::all();
        $users      = User::all();
        $marketings = User::where('role', 'marketing')->get();
        $products   = Product::all();

        return view('projects.create', compact('clients', 'users', 'marketings', 'products'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'           => 'required|string|max:255',
            'description'    => 'nullable|string',
            'client_id'      => 'nullable|exists:clients,id',
            'user_id'        => 'required|exists:users,id',
            'target_user_id' => 'required|exists:users,id',
            'terms'          => 'nullable|string',
            'start_date'     => 'nullable|date',
            'end_date'       => 'nullable|date|after_or_equal:start_date',
        ]);

        $validated['status'] = 'pengajuan';

        DB::transaction(function () use ($validated, $request) {
            $project = Project::create($validated);

            $grandTotal = 0;

            if ($request->has('products')) {
                $sync = [];
                foreach ($request->products as $p) {
                    if (empty($p['id'])) continue;

                    $total = (float)($p['total_price'] ?? 0);
                    $grandTotal += $total;

                    $sync[$p['id']] = [
                        'quantity'    => (int)($p['quantity'] ?? 1),
                        'width'       => (float)($p['width'] ?? 0),
                        'height'      => (float)($p['height'] ?? 0),
                        'total_area'  => (float)($p['total_area'] ?? 0),
                        'price'       => (float)($p['price'] ?? 0),
                        'total_price' => $total,
                    ];
                }
                if (!empty($sync)) {
                    $project->products()->sync($sync);
                }
            }

            if ($request->has('product_id')) {
                foreach ($request->product_id as $index => $productId) {
                    if (!$productId) continue;

                    $total = (float)($request->total_price[$index] ?? 0);
                    $grandTotal += $total;

                    $project->projectProducts()->create([
                        'product_id'  => $productId,
                        'quantity'    => (int)($request->quantity[$index] ?? 1),
                        'width'       => (float)($request->width[$index] ?? 0),
                        'height'      => (float)($request->height[$index] ?? 0),
                        'total_area'  => (float)($request->total_area[$index] ?? 0),
                        'price'       => (float)($request->price[$index] ?? 0),
                        'total_price' => $total,
                    ]);
                }
            }

            $project->update(['offer' => $grandTotal]);

            // 🔔 Tambah aktivitas
            ActivityService::add('project_created', $project->name, $project, auth()->id());
        });

        return redirect()->route('projects.index')
            ->with('success', 'Project berhasil dibuat.');
    }

    public function edit(Project $project)
    {
        $this->authorizeProject($project);

        $clients    = Client::all();
        $users      = User::all();
        $marketings = User::where('role', 'marketing')->get();
        $products   = Product::all();

        $project->load('products', 'projectProducts.product');

        return view('projects.edit', compact('project', 'clients', 'users', 'marketings', 'products'));
    }

    public function update(Request $request, Project $project)
    {
        $this->authorizeProject($project);

        $validated = $request->validate([
            'name'           => 'required|string|max:255',
            'description'    => 'nullable|string',
            'client_id'      => 'nullable|exists:clients,id',
            'user_id'        => 'required|exists:users,id',
            'target_user_id' => 'required|exists:users,id',
            'terms'          => 'nullable|string',
            'status'         => 'required|in:pengajuan,negosiasi,deal,progress,completed,on_hold,cancelled,diterima',
            'start_date'     => 'nullable|date',
            'end_date'       => 'nullable|date|after_or_equal:start_date',
        ]);

        DB::transaction(function () use ($validated, $project, $request) {
            $project->update($validated);

            $grandTotal = 0;
            $sync = [];

            if ($request->has('products')) {
                foreach ($request->products as $p) {
                    if (empty($p['id'])) continue;

                    $total = (float)($p['total_price'] ?? 0);
                    $grandTotal += $total;

                    $sync[$p['id']] = [
                        'quantity'    => (int)($p['quantity'] ?? 1),
                        'width'       => (float)($p['width'] ?? 0),
                        'height'      => (float)($p['height'] ?? 0),
                        'total_area'  => (float)($p['total_area'] ?? 0),
                        'price'       => (float)($p['price'] ?? 0),
                        'total_price' => $total,
                    ];
                }
                if (!empty($sync)) {
                    $project->products()->sync($sync);
                }
            }

            $project->projectProducts()->delete();

            if ($request->has('product_id')) {
                foreach ($request->product_id as $index => $productId) {
                    if (!$productId) continue;

                    $total = (float)($request->total_price[$index] ?? 0);
                    $grandTotal += $total;

                    $project->projectProducts()->create([
                        'product_id'  => $productId,
                        'quantity'    => (int)($request->quantity[$index] ?? 1),
                        'width'       => (float)($request->width[$index] ?? 0),
                        'height'      => (float)($request->height[$index] ?? 0),
                        'total_area'  => (float)($request->total_area[$index] ?? 0),
                        'price'       => (float)($request->price[$index] ?? 0),
                        'total_price' => $total,
                    ]);
                }
            }

            $project->update(['offer' => $grandTotal]);

            // 🔔 Tambah aktivitas
            ActivityService::add('project_updated', $project->name, $project, auth()->id());
        });

        return redirect()->route('projects.index')
            ->with('success', 'Project berhasil diperbarui.');
    }

    public function destroy(Project $project)
    {
        $this->authorizeProject($project);

        $project->delete();

        ActivityService::add('project_deleted', $project->name, $project, auth()->id());

        return redirect()->route('projects.index')
            ->with('success', 'Project berhasil dihapus.');
    }

    public function restore($id)
    {
        $project = Project::withTrashed()->findOrFail($id);
        $this->authorizeProject($project);

        $project->restore();

        ActivityService::add('project_restored', $project->name, $project, auth()->id());

        return redirect()->route('projects.index')
            ->with('success', 'Project berhasil direstore.');
    }

    public function forceDelete($id)
    {
        $project = Project::withTrashed()->findOrFail($id);
        $this->authorizeProject($project);

        $project->forceDelete();

        ActivityService::add('project_forcedelete', $project->name, $project, auth()->id());

        return redirect()->route('projects.index')
            ->with('success', 'Project dihapus permanen.');
    }

    public function deal(Project $project)
    {
        $this->authorizeProject($project);

        if ($project->status === 'deal') {
            return redirect()->route('projects.index')
                ->with('info', 'Project sudah berstatus deal sebelumnya.');
        }

        DB::transaction(function () use ($project) {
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
                    $percent = (float)($term['percent'] ?? 0);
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

            ActivityService::add('project_deal', $project->name, $project, auth()->id());
        });

        return redirect()->route('projects.index')
            ->with('success', 'Project berhasil di-deal & invoice otomatis dibuat.');
    }

    public function acceptNegotiation(Request $request, $id, $negotiationId = null)
    {
        $project = Project::findOrFail($id);
        $this->authorizeProject($project);

        if ($project->status === 'deal') {
            return redirect()->route('projects.show', $project->id)
                ->with('info', 'Project sudah berstatus deal.');
        }

        if ($negotiationId) {
            $lastNegotiation = ProjectNegotiation::where('id', $negotiationId)
                ->where('project_id', $project->id)
                ->first();
            if (!$lastNegotiation) {
                return redirect()->back()->with('error', 'Negosiasi tidak ditemukan untuk project ini.');
            }
        } else {
            $lastNegotiation = ProjectNegotiation::where('project_id', $project->id)
                ->latest()
                ->first();
            if (!$lastNegotiation) {
                return redirect()->back()->with('error', 'Belum ada negosiasi yang bisa diterima.');
            }
        }

        $project->update([
            'offer'       => $lastNegotiation->offer,
            'terms'       => $lastNegotiation->terms,
            'notes'       => $lastNegotiation->notes,
            'accepted_by' => auth()->id(),
            'accepted_at' => now(),
        ]);

        ActivityService::add('project_negotiation_accepted', $project->name, $project, auth()->id());

        return $this->deal($project);
    }

    public function terima($id)
    {
        $project = Project::findOrFail($id);
        $this->authorizeProject($project);

        $project->update(['status' => 'diterima']);

        ActivityService::add('project_accepted', $project->name, $project, auth()->id());

        return redirect()->route('projects.index')
            ->with('success', "Project '{$project->name}' berhasil diterima.");
    }

    public function exportPdf($id)
    {
        $project = Project::with(['client', 'products', 'projectProducts.product'])->findOrFail($id);
        $this->authorizeProject($project);

        $pdf = Pdf::loadView('pdf.project-detail', compact('project'));
        return $pdf->download("project_{$project->id}.pdf");
    }

    public function negosiasi($id)
    {
        $project = Project::findOrFail($id);
        $this->authorizeProject($project);

        return view('projects.negosiasi', compact('project'));
    }

    public function storeNegosiasi(Request $request, $id)
    {
        $project = Project::findOrFail($id);
        $this->authorizeProject($project);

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
            'terms'  => $validated['terms'] ?? $project->terms,
            'notes'  => $validated['notes'] ?? $project->notes,
            'status' => 'negosiasi',
        ]);

        ActivityService::add('project_negotiation', $project->name, $project, auth()->id());

        return redirect()->route('projects.index')
            ->with('success', 'Project berhasil masuk tahap negosiasi & history dicatat.');
    }

    public function show(Project $project)
    {
        $this->authorizeProject($project);

        $project->load('products', 'projectProducts.product', 'negotiations.user', 'acceptedBy', 'targetUser');
        return view('projects.show', compact('project'));
    }

    public function cancel($id)
    {
        $project = Project::findOrFail($id);
        $this->authorizeProject($project);

        $project->update(['status' => 'cancelled']);

        ActivityService::add('project_cancelled', $project->name, $project, auth()->id());

        return redirect()->route('projects.index')
            ->with('success', 'Project berhasil dibatalkan.');
    }

    public function getProjectItems($id)
    {
        $project = Project::with(['projectProducts.product', 'deliveryNotes.items'])->findOrFail($id);
        $this->authorizeProject($project);

        $items = $project->projectProducts->map(function ($pp) {
            $delivered = method_exists($pp, 'deliveryNoteItems')
                ? $pp->deliveryNoteItems()->sum('qty')
                : 0;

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
        $this->authorizeProject($project);

        $items = $project->orders()
            ->with('product')
            ->get()
            ->map(function ($order) {
                return [
                    'product_id'    => $order->product_id,
                    'product_name'  => $order->product->name,
                    'ordered_qty'   => $order->quantity,
                    'delivered_qty' => $order->delivered_qty ?? 0,
                    'remaining_qty' => max(0, $order->quantity - ($order->delivered_qty ?? 0)),
                ];
            });

        return response()->json($items);
    }

    /**
     * 🔒 Helper otorisasi project berdasarkan user_id atau target_user_id
     */
    private function authorizeProject(Project $project)
    {
        if ($project->user_id !== auth()->id() && $project->target_user_id !== auth()->id()) {
            abort(403, 'Anda tidak berhak mengakses project ini.');
        }
    }
}
