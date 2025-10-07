<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\Project;
use App\Models\Production;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Services\Activities\ActivityService;
use App\Services\MarketingShareService;

class InvoiceController extends Controller
{
    /**
     * 📄 List semua invoice.
     */
    public function index(Request $request)
    {
        $query = Invoice::with('project.client')
            ->whereHas('project', function ($q) {
                $q->where('user_id', auth()->id())
                  ->orWhere('target_user_id', auth()->id());
            });

        if ($request->filled('project_id')) {
            $query->where('project_id', $request->project_id);
        }

        $invoices = $query->latest()->paginate(10);

        return view('invoices.index', compact('invoices'));
    }

    /**
     * ➕ Form create invoice.
     */
    public function create()
    {
        $projects = Project::where(function ($q) {
            $q->where('user_id', auth()->id())
              ->orWhere('target_user_id', auth()->id());
        })->get();

        return view('invoices.create', compact('projects'));
    }

    /**
     * 💾 Simpan invoice baru.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'project_id' => 'required|exists:projects,id',
            'amount'     => 'required|numeric|min:0',
            'issue_date' => 'required|date',
            'due_date'   => 'required|date|after_or_equal:issue_date',
            'status'     => 'required|in:unpaid,partial,paid,overdue',
        ]);

        $project = Project::findOrFail($validated['project_id']);
        $this->authorizeInvoiceByProject($project);

        $invoice = Invoice::create($validated);

        ActivityService::add(
            'invoice_created',
            "Invoice #{$invoice->invoice_number} berhasil dibuat",
            $invoice
        );

        return redirect()->route('invoices.index')
            ->with('success', 'Invoice berhasil dibuat.');
    }

    /**
     * ✏️ Edit invoice.
     */
    public function edit(Invoice $invoice)
    {
        $this->authorizeInvoice($invoice);

        $projects = Project::where(function ($q) {
            $q->where('user_id', auth()->id())
              ->orWhere('target_user_id', auth()->id());
        })->get();

        return view('invoices.edit', compact('invoice', 'projects'));
    }

    /**
     * 🔄 Update invoice.
     */
    public function update(Request $request, Invoice $invoice)
    {
        $this->authorizeInvoice($invoice);

        $validated = $request->validate([
            'project_id' => 'required|exists:projects,id',
            'amount'     => 'required|numeric|min:0',
            'issue_date' => 'required|date',
            'due_date'   => 'required|date|after_or_equal:issue_date',
            'status'     => 'required|in:unpaid,partial,paid,overdue',
        ]);

        $invoice->update($validated);

        ActivityService::add(
            'invoice_updated',
            "Invoice #{$invoice->invoice_number} berhasil diperbarui",
            $invoice
        );

        return redirect()->route('invoices.index')
            ->with('success', 'Invoice berhasil diperbarui.');
    }

    /**
     * 🗑️ Hapus invoice.
     */
    public function destroy(Invoice $invoice)
    {
        $this->authorizeInvoice($invoice);

        $invoiceNumber = $invoice->invoice_number;
        $invoice->delete();

        ActivityService::add(
            'invoice_deleted',
            "Invoice #{$invoiceNumber} berhasil dihapus",
            $invoice
        );

        return redirect()->route('invoices.index')
            ->with('success', 'Invoice berhasil dihapus.');
    }

    /**
     * 📑 Export PDF invoice (support +PPN/Non-PPN).
     */
    public function exportPdf($id, Request $request)
    {
        $invoice = Invoice::with(['project.client', 'project.projectProducts', 'project.owner'])
            ->findOrFail($id);
        $this->authorizeInvoice($invoice);

        $type = $request->get('type', 'ppn'); // default: ppn

        if ($type === 'non-ppn') {
            // Gunakan template non-ppn (tanpa PPh & PPN)
            $invoice->include_ppn = false;
            $invoice->include_pph = false;
            $view = 'pdf.invoice-nonppn';
        } else {
            // Gunakan template utama (dengan pajak)
            $invoice->include_ppn = true;
            $invoice->include_pph = true;
            $view = 'pdf.invoice';
        }

        $invoiceNumber = $invoice->invoice_number;

        $pdf = Pdf::loadView($view, compact('invoice', 'invoiceNumber'))
            ->setPaper('A4', 'portrait');

        $label = $type === 'non-ppn' ? 'non_ppn' : 'ppn';
        return $pdf->download("invoice_{$invoiceNumber}_{$label}.pdf");
    }

    /**
     * 💰 Catat pembayaran invoice.
     */
    public function recordPayment(Request $request, $id)
    {
        $invoice = Invoice::with('project')->findOrFail($id);
        $this->authorizeInvoice($invoice);

        $validated = $request->validate([
            'amount'       => 'required|numeric|min:1',
            'payment_date' => 'required|date',
            'method'       => 'required|string|in:BCA,BRI,Mandiri',
            'notes'        => 'nullable|string',
        ]);

        $payment = $invoice->payments()->create([
            'amount'       => $validated['amount'],
            'payment_date' => $validated['payment_date'],
            'method'       => $validated['method'],
            'notes'        => $validated['notes'] ?? null,
            'user_id'      => auth()->id(),
        ]);

        $amountPaid = $invoice->payments()->sum('amount');

        if ($amountPaid >= $invoice->amount) {
            $invoice->status = 'paid';
        } elseif ($amountPaid > 0 && $amountPaid < $invoice->amount) {
            $invoice->status = 'partial';
        } else {
            $invoice->status = 'unpaid';
        }

        $invoice->save();

        // 🚀 Masukkan project ke produksi jika sudah ada DP atau Lunas
        if (in_array($invoice->status, ['partial', 'paid'])) {
            Production::firstOrCreate(
                ['project_id' => $invoice->project_id],
                ['status' => 'pending']
            );
        }

        ActivityService::add(
            'invoice_payment',
            "Pembayaran sebesar Rp {$payment->amount} dicatat untuk Invoice #{$invoice->invoice_number}",
            $invoice
        );

        // ✅ Distribusi profit jika semua invoice sudah paid & produksi selesai
        $project = $invoice->project;
        $allPaid = $project->invoices()->where('status', '!=', 'paid')->count() === 0;
        $productionDone = $project->productions()->where('status', '!=', 'done')->count() === 0;

        if ($allPaid && $productionDone) {
            MarketingShareService::distribute($project);
        }

        return redirect()->route('invoices.detail', $invoice->id)
            ->with('success', 'Pembayaran berhasil dicatat.');
    }

    /**
     * 🔍 Detail invoice.
     */
    public function detail($id)
    {
        $invoice = Invoice::with(['project.client', 'project.owner', 'project.targetUser', 'payments.user'])
            ->findOrFail($id);
        $this->authorizeInvoice($invoice);

        return view('invoices.detail', compact('invoice'));
    }

    /**
     * ⚙️ Process invoice.
     */
    public function process($id)
    {
        $invoice = Invoice::with(['project.client'])->findOrFail($id);
        $this->authorizeInvoice($invoice);

        return view('invoices.process', compact('invoice'));
    }

    /**
     * Alias detail untuk route show.
     */
    public function show($id)
    {
        return $this->detail($id);
    }

    /**
     * 🔒 Otorisasi akses invoice by instance.
     */
    private function authorizeInvoice(Invoice $invoice)
    {
        $project = $invoice->project;

        if ($project->user_id !== auth()->id() && $project->target_user_id !== auth()->id()) {
            abort(403, 'Anda tidak berhak mengakses invoice ini.');
        }
    }

    /**
     * 🔒 Otorisasi akses invoice by project.
     */
    private function authorizeInvoiceByProject(Project $project)
    {
        if ($project->user_id !== auth()->id() && $project->target_user_id !== auth()->id()) {
            abort(403, 'Anda tidak berhak membuat invoice untuk project ini.');
        }
    }
}
