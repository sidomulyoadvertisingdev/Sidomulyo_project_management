<?php

namespace App\Http\Controllers;

use App\Models\{
    Project,
    Client,
    User,
    Product,
    Invoice,
    ProjectNegotiation,
    ProjectPo,
    Production
};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Services\Activities\ActivityService;
use Carbon\Carbon;

class ProjectController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:view_project')->only(['index', 'show']);
        $this->middleware('permission:create_project')->only(['create', 'store']);
        $this->middleware('permission:edit_project')->only(['edit', 'update']);
        $this->middleware('permission:delete_project')->only(['destroy']);
        $this->middleware('permission:negosiasi_project')->only(['negosiasi', 'storeNegosiasi', 'acceptNegotiation']);
    }

    /** =====================
     * INDEX
     * ===================== */
    public function index(Request $request)
    {
        $query = Project::with(['client', 'owner', 'targetUser', 'projectProducts.product'])
            ->where(function ($q) {
                $q->where('user_id', auth()->id())
                    ->orWhere('target_user_id', auth()->id());
            });

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $projects = $query->latest()->paginate(10);
        $users = User::all();

        return view('projects.index', compact('projects', 'users'));
    }

    /** =====================
      * CREATE
     * ===================== */
    public function create()
    {
        $clients = Client::where('user_id', auth()->id())->orderBy('name')->get();
        $users = User::all();
        $products = Product::all();

        return view('projects.create', compact('clients', 'users', 'products'));
    }

    /** =====================
     * STORE
     * ===================== */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'           => 'required|string|max:255',
            'description'    => 'nullable|string',
            'client_id'      => 'required|exists:clients,id',
            'user_id'        => 'required|exists:users,id',
            'target_user_id' => 'required|exists:users,id',
            'terms'          => 'required|string|in:cash,tempo',
            'tempo_due_date' => 'nullable|date|required_if:terms,tempo',
        ]);

        $validated['status'] = 'pengajuan';

        DB::transaction(function () use ($validated, $request) {
            $project = Project::create($validated);
            $grandTotal = 0;

            if ($request->has('product_id')) {
                foreach ($request->product_id as $i => $pid) {
                    if (!$pid) continue;
                    $total = (float)($request->total_price[$i] ?? 0);
                    $grandTotal += $total;

                    $project->projectProducts()->create([
                        'product_id'  => $pid,
                        'quantity'    => (int)($request->quantity[$i] ?? 1),
                        'width'       => (float)($request->width[$i] ?? 0),
                        'height'      => (float)($request->height[$i] ?? 0),
                        'price'       => (float)($request->price[$i] ?? 0),
                        'total_price' => $total,
                    ]);
                }
            }

            $project->update([
                'offer'          => $grandTotal,
                'tempo_due_date' => $request->tempo_due_date ?? null,
            ]);

            ActivityService::add('project_created', $project->name, $project, auth()->id());
        });

        return redirect()->route('projects.index')->with('success', '✅ Project berhasil dibuat.');
    }

    /** =====================
     * SHOW
     * ===================== */
    public function show(Project $project)
    {
        $this->authorizeProject($project);
        $project->load('client', 'projectProducts.product', 'negotiations.user', 'acceptedBy', 'pos');
        return view('projects.show', compact('project'));
    }

    /** =====================
     * EDIT
     * ===================== */
    public function edit(Project $project)
    {
        $this->authorizeProject($project);
        $clients = Client::where('user_id', auth()->id())->orderBy('name')->get();
        $users = User::all();
        $products = Product::all();
        $project->load('projectProducts.product');

        return view('projects.edit', compact('project', 'clients', 'users', 'products'));
    }

    /** =====================
     * UPDATE
     * ===================== */
    public function update(Request $request, Project $project)
    {
        $this->authorizeProject($project);

        $validated = $request->validate([
            'name'           => 'required|string|max:255',
            'description'    => 'nullable|string',
            'client_id'      => 'required|exists:clients,id',
            'target_user_id' => 'required|exists:users,id',
            'terms'          => 'required|string|in:cash,tempo',
            'tempo_due_date' => 'nullable|date|required_if:terms,tempo',
            'status'         => 'required|string|in:pengajuan,negosiasi,deal,cancelled,completed,on_hold',
        ]);

        DB::transaction(function () use ($validated, $project, $request) {
            $project->update($validated);
            $grandTotal = 0;

            $project->projectProducts()->delete();

            if ($request->has('product_id')) {
                foreach ($request->product_id as $i => $pid) {
                    if (!$pid) continue;
                    $total = (float)($request->total_price[$i] ?? 0);
                    $grandTotal += $total;

                    $project->projectProducts()->create([
                        'product_id'  => $pid,
                        'quantity'    => (int)($request->quantity[$i] ?? 1),
                        'width'       => (float)($request->width[$i] ?? 0),
                        'height'      => (float)($request->height[$i] ?? 0),
                        'price'       => (float)($request->price[$i] ?? 0),
                        'total_price' => $total,
                    ]);
                }
            }

            $project->update([
                'offer'          => $grandTotal,
                'tempo_due_date' => $request->tempo_due_date ?? null,
            ]);

            ActivityService::add('project_updated', $project->name, $project, auth()->id());
        });

        return redirect()->route('projects.index')->with('success', '✅ Project berhasil diperbarui.');
    }

    /** =====================
     * NEGOSIASI
     * ===================== */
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
            'notes' => 'nullable|string',
        ]);

        ProjectNegotiation::create([
            'project_id' => $project->id,
            'offer'      => (float)$validated['offer'],
            'user_id'    => auth()->id(),
            'notes'      => $validated['notes'] ?? null,
        ]);

        $project->update([
            'offer'  => (float)$validated['offer'],
            'status' => 'negosiasi',
        ]);

        ActivityService::add('project_negotiation', $project->name, $project, auth()->id());

        return redirect()->route('projects.show', $project->id)
            ->with('success', '💬 Negosiasi berhasil diajukan.');
    }

    /** =====================
     * ACCEPT NEGOTIATION
     * ===================== */
    public function acceptNegotiation($id, $negoId)
    {
        $project = Project::findOrFail($id);
        $this->authorizeProject($project);

        $nego = ProjectNegotiation::findOrFail($negoId);

        DB::transaction(function () use ($project, $nego) {
            $project->update([
                'offer'       => (float)$nego->offer,
                'status'      => 'deal',
                'accepted_by' => auth()->id(),
                'accepted_at' => now(),
            ]);

            if (strtolower(trim($project->terms)) === 'tempo' && $project->tempo_due_date) {
                $invoice = Invoice::where('project_id', $project->id)->latest()->first();

                $invoiceData = [
                    'project_id'     => $project->id,
                    'invoice_number' => 'INV-' . str_pad($project->id, 5, '0', STR_PAD_LEFT),
                    'amount'         => $project->offer,
                    'issue_date'     => now(),
                    'due_date'       => $project->tempo_due_date,
                    'status'         => 'partial',
                ];

                if ($invoice) {
                    $invoice->update($invoiceData);
                } else {
                    $invoice = Invoice::create($invoiceData);
                }

                Production::firstOrCreate(['project_id' => $project->id], ['status' => 'pending']);
            } else {
                $invoice = Invoice::where('project_id', $project->id)->latest()->first();

                $invoiceData = [
                    'project_id'     => $project->id,
                    'invoice_number' => 'INV-' . str_pad($project->id, 5, '0', STR_PAD_LEFT),
                    'amount'         => $project->offer,
                    'issue_date'     => now(),
                    'status'         => 'unpaid',
                ];

                if ($invoice) {
                    $invoice->update($invoiceData);
                } else {
                    Invoice::create($invoiceData);
                }
            }

            ActivityService::add('project_negotiation_accepted', $project->name, $project, auth()->id());
        });

        return redirect()->route('projects.show', $project->id)
            ->with('success', '✅ Negosiasi diterima. Project DEAL dengan jatuh tempo: ' .
                ($project->tempo_due_date ? Carbon::parse($project->tempo_due_date)->translatedFormat('d M Y') : 'Tidak ada (Cash).'));
    }

    /** =====================
     * UPLOAD PO — hanya Marketing/Client
     * ===================== */
    public function uploadPo(Request $request, $id)
    {
        $user = auth()->user();

        // 🚫 Hanya Marketing & Client yang boleh upload PO
        if (!$user->hasRole('Marketing') && !$user->hasRole('Client')) {
            return redirect()->back()->with('error', '❌ Hanya Marketing atau Client yang dapat mengunggah PO.');
        }

        $project = Project::findOrFail($id);
        $this->authorizeProject($project);

        $request->validate([
            'po_file' => 'required|file|mimes:pdf,jpg,jpeg,png|max:4096',
        ]);

        // ✅ Simpan langsung ke public/storage/po_files
        $file = $request->file('po_file');
        $filename = time() . '_' . $file->getClientOriginalName();
        $destination = public_path('storage/po_files');

        if (!file_exists($destination)) {
            mkdir($destination, 0755, true);
        }

        $file->move($destination, $filename);

        $path = 'po_files/' . $filename;

        ProjectPo::create([
            'project_id'    => $project->id,
            'file_path'     => $path,
            'original_name' => $file->getClientOriginalName(),
            'uploaded_by'   => $user->id,
        ]);

        ActivityService::add('project_upload_po', $project->name, $project, $user->id);

        return redirect()->route('projects.show', $project->id)
            ->with('success', '📄 File PO berhasil diunggah.');
    }

    /** =====================
     * CANCEL
     * ===================== */
    public function cancel($id)
    {
        $project = Project::findOrFail($id);
        $this->authorizeProject($project);

        $project->update(['status' => 'cancelled']);

        ActivityService::add('project_cancelled', $project->name, $project, auth()->id());

        return redirect()->route('projects.index')->with('success', '❌ Project dibatalkan.');
    }

    /** =====================
     * AUTHORIZE PROJECT ACCESS
     * ===================== */
    private function authorizeProject(Project $project)
    {
        if (
            $project->user_id === auth()->id() ||
            $project->target_user_id === auth()->id() ||
            auth()->user()->can('view_project')
        ) {
            return true;
        }

        abort(403, 'Anda tidak memiliki akses ke project ini.');
    }
}
