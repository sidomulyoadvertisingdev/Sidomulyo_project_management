<?php

namespace App\Http\Controllers;

use App\Models\DeliveryNote;
use App\Models\Project;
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
        $projects = Project::with('client')->get();
        return view('delivery_notes.create', compact('projects'));
    }

    /**
     * Simpan surat jalan
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'project_id'      => 'required|exists:projects,id',
            'client_address'  => 'required|string|max:255',
            'date'            => 'required|date',
            'items'           => 'required|array|min:1',
            'items.*.name'    => 'required|string|max:255',
            'items.*.qty'     => 'required|integer|min:1',
        ]);

       $deliveryNote = DeliveryNote::create([
    'project_id'     => $validated['project_id'],
    'client_address' => $validated['client_address'],
    'items'          => $validated['items'],
    'date'           => $validated['date'],
]);

        return redirect()->route('delivery_notes.show', $deliveryNote->id)
            ->with('success', '✅ Surat Jalan berhasil dibuat.');
    }

    /**
     * Detail surat jalan
     */
    public function show(DeliveryNote $deliveryNote)
    {
        $deliveryNote->load('project.client');
        return view('delivery_notes.show', compact('deliveryNote'));
    }

    /**
     * Cetak surat jalan ke PDF
     */
    public function pdf($id)
    {
        $deliveryNote = DeliveryNote::with('project.client')->findOrFail($id);

        $pdf = Pdf::loadView('pdf.delivery-note', compact('deliveryNote'))
            ->setPaper('A4', 'portrait');

        return $pdf->download("SuratJalan-{$deliveryNote->number}.pdf");
    }
}
