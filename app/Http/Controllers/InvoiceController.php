<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\Project;
use App\Models\Payment;
use App\Models\Production;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class InvoiceController extends Controller
{
    /**
     * List semua invoice (hanya project milik user atau target_user)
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
     * Form create invoice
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
     * Simpan invoice baru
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

        Invoice::create($validated);

        return redirect()->route('invoices.index')
            ->with('success', 'Invoice berhasil dibuat.');
    }

    /**
     * Form edit invoice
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
     * Update invoice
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

        return redirect()->route('invoices.index')
            ->with('success', 'Invoice berhasil diperbarui.');
    }

    /**
     * Hapus invoice
     */
    public function destroy(Invoice $invoice)
    {
        $this->authorizeInvoice($invoice);

        $invoice->delete();

        return redirect()->route('invoices.index')
            ->with('success', 'Invoice berhasil dihapus.');
    }

    /**
     * Export PDF
     */
    public function exportPdf($id)
    {
        $invoice = Invoice::with('project.client')->findOrFail($id);
        $this->authorizeInvoice($invoice);

        $invoiceNumber = $invoice->invoice_number;

        $pdf = Pdf::loadView('pdf.invoice', compact('invoice', 'invoiceNumber'))
                  ->setPaper('A4', 'portrait');

        return $pdf->download("invoice_{$invoiceNumber}.pdf");
    }

    /**
     * Catat pembayaran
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

        // Simpan pembayaran baru
        $invoice->payments()->create([
            'amount'       => $validated['amount'],
            'payment_date' => $validated['payment_date'],
            'method'       => $validated['method'],
            'notes'        => $validated['notes'] ?? null,
            'user_id'      => auth()->id(),
        ]);

        // Hitung ulang status invoice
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

        return redirect()->route('invoices.detail', $invoice->id)
            ->with('success', 'Pembayaran berhasil dicatat.');
    }

    /**
     * Detail invoice (hanya baca)
     */
    public function detail($id)
    {
        $invoice = Invoice::with(['project.client', 'payments.user'])->findOrFail($id);
        $this->authorizeInvoice($invoice);

        return view('invoices.detail', compact('invoice'));
    }

    /**
     * Process invoice (form konfirmasi pembayaran)
     */
    public function process($id)
    {
        $invoice = Invoice::with(['project.client'])->findOrFail($id);
        $this->authorizeInvoice($invoice);

        return view('invoices.process', compact('invoice'));
    }

    public function show($id)
    {
        return $this->detail($id);
    }

    /**
     * 🔒 Helper otorisasi invoice berdasarkan project user_id/target_user_id
     */
    private function authorizeInvoice(Invoice $invoice)
    {
        $project = $invoice->project;

        if ($project->user_id !== auth()->id() && $project->target_user_id !== auth()->id()) {
            abort(403, 'Anda tidak berhak mengakses invoice ini.');
        }
    }

    private function authorizeInvoiceByProject(Project $project)
    {
        if ($project->user_id !== auth()->id() && $project->target_user_id !== auth()->id()) {
            abort(403, 'Anda tidak berhak membuat invoice untuk project ini.');
        }
    }
}
