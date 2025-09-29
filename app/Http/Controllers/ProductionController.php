<?php

namespace App\Http\Controllers;

use App\Models\Production;
use App\Models\ProductionProgress;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Services\MarketingShareService;

class ProductionController extends Controller
{
    public function __construct()
    {
        // 🔒 Pastikan hanya user login yang bisa akses
        $this->middleware('auth');
    }

    /**
     * 📌 List produksi (hanya milik user terkait)
     */
    public function index(Request $request)
    {
        $userId = Auth::id();

        $query = Production::with(['project.client'])
            ->whereHas('project', function ($q) use ($userId) {
                $q->where('user_id', $userId)
                  ->orWhere('target_user_id', $userId);
            });

        // 🔍 Filter status
        if ($request->has('status') && in_array($request->status, ['pending', 'progress', 'done'])) {
            $query->where('status', $request->status);
        }

        // 🔍 Filter berdasarkan nama project
        if ($request->filled('project')) {
            $query->whereHas('project', function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->project . '%');
            });
        }

        $productions = $query->latest()->paginate(10);

        return view('production.index', compact('productions'));
    }

    /**
     * 📌 Detail produksi per project
     */
    public function show($id)
    {
        $production = Production::with([
            'project.client',
            'progressUpdates.user',
            'expenses',
            'mobilityCosts',
            'manpowerInvites.user',
        ])->findOrFail($id);

        $this->authorizeAccess($production);

        if (request()->ajax()) {
            return view('production.show', compact('production'))->render();
        }

        return view('production.show', compact('production'));
    }

    /**
     * 📌 Update status produksi
     */
    public function updateStatus(Request $request, Production $production)
    {
        $this->authorizeAccess($production);

        $validated = $request->validate([
            'status' => 'required|in:pending,progress,done',
        ]);

        $production->update($validated);

        // ✅ Jika produksi sudah selesai, cek distribusi profit
        if ($validated['status'] === 'done') {
            $project = $production->project;

            $allPaid = $project->invoices()->where('status', '!=', 'paid')->count() === 0;
            if ($allPaid) {
                MarketingShareService::distribute($project);
            }
        }

        return back()->with('success', '✅ Status produksi berhasil diperbarui!');
    }

    /**
     * 📌 Tambah progress produksi
     */
    public function updateProgress(Request $request, Production $production)
    {
        $this->authorizeAccess($production);

        $validated = $request->validate([
            'ready_qty' => 'required|integer|min:0',
            'note'      => 'nullable|string',
            'photo'     => 'nullable|image|max:2048',
        ]);

        // Hitung persentase progress berdasarkan target_qty produksi
        $targetQty = $production->target_qty ?? 0;
        $progressPercent = $targetQty > 0
            ? min(100, round(($validated['ready_qty'] / $targetQty) * 100))
            : 0;

        $data = [
            'production_id' => $production->id,
            'user_id'       => Auth::id(),
            'ready_qty'     => $validated['ready_qty'],
            'progress'      => $progressPercent,
            'note'          => $validated['note'] ?? null,
        ];

        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')->store('progress_photos', 'public');
        }

        ProductionProgress::create($data);

        if ($production->status !== 'done') {
            $production->update(['status' => 'progress']);
        }

        return back()->with('success', '✅ Progress produksi berhasil ditambahkan!');
    }

    /**
     * 🔒 Batasi akses berdasarkan project.user_id & project.target_user_id
     */
    private function authorizeAccess(Production $production)
    {
        $userId = Auth::id();

        if (
            $production->project->user_id !== $userId &&
            $production->project->target_user_id !== $userId
        ) {
            abort(403, 'Anda tidak memiliki akses ke produksi ini.');
        }
    }
}
