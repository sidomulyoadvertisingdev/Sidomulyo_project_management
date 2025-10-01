<?php

namespace App\Http\Controllers;

use App\Models\Client;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class ClientController extends Controller
{
    public function index()
    {
        $clients = Client::latest()->paginate(10);
        return view('clients.index', compact('clients'));
    }

    public function create()
    {
        return view('clients.create');
    }

    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'name'            => 'required|string|max:255',
                'email'           => 'nullable|email|unique:clients,email',
                'phone'           => 'nullable|string|max:20',
                'npwp'            => 'required|string|max:30',
                'finance_contact' => 'required|string|max:20',
                'address'         => 'nullable|string',
            ], [
                'npwp.required'            => 'NPWP wajib diisi.',
                'finance_contact.required' => 'Nomor Kontak Finance wajib diisi.',
            ]);
        } catch (ValidationException $e) {
            // 👉 Kalau AJAX → balikan JSON error
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'errors'  => $e->errors(),
                ], 422);
            }
            // 👉 Kalau normal → biarkan default redirect
            throw $e;
        }

        $client = Client::create($validated);

        // 👉 Kalau request AJAX
        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'client'  => $client,
            ]);
        }

        // 👉 Default redirect
        return redirect()->route('clients.index')->with('success', 'Client berhasil ditambahkan');
    }

    public function edit(Client $client)
    {
        return view('clients.edit', compact('client'));
    }

    public function update(Request $request, Client $client)
    {
        $validated = $request->validate([
            'name'            => 'required|string|max:255',
            'email'           => 'nullable|email|unique:clients,email,' . $client->id,
            'phone'           => 'nullable|string|max:20',
            'npwp'            => 'required|string|max:30',
            'finance_contact' => 'required|string|max:20',
            'address'         => 'nullable|string',
        ], [
            'npwp.required'            => 'NPWP wajib diisi.',
            'finance_contact.required' => 'Nomor Kontak Finance wajib diisi.',
        ]);

        $client->update($validated);

        return redirect()->route('clients.index')->with('success', 'Client berhasil diperbarui');
    }

    public function destroy(Client $client)
    {
        $client->delete();
        return redirect()->route('clients.index')->with('success', 'Client berhasil dihapus');
    }
}
