<?php

namespace App\Http\Controllers;

use App\Models\Client;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class ClientController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        // Gunakan scopeVisibleTo dari model untuk keamanan & konsistensi
        $clients = Client::visibleTo($user)
            ->latest()
            ->paginate(10);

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
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'errors'  => $e->errors(),
                ], 422);
            }
            throw $e;
        }

        // Simpan client dengan user_id dari user yang login
        $validated['user_id'] = auth()->id();

        $client = Client::create($validated);

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'client'  => $client,
            ]);
        }

        return redirect()->route('clients.index')->with('success', 'Client berhasil ditambahkan');
    }

    public function edit(Client $client)
    {
        $user = auth()->user();

        // Super Admin boleh edit semua, lainnya hanya data miliknya
        if (!$user->hasRole('Super Admin') && $client->user_id !== $user->id) {
            abort(403, 'Anda tidak memiliki akses untuk mengedit client ini.');
        }

        return view('clients.edit', compact('client'));
    }

    public function update(Request $request, Client $client)
    {
        $user = auth()->user();

        if (!$user->hasRole('Super Admin') && $client->user_id !== $user->id) {
            abort(403, 'Anda tidak memiliki akses untuk memperbarui client ini.');
        }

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
        $user = auth()->user();

        if (!$user->hasRole('Super Admin') && $client->user_id !== $user->id) {
            abort(403, 'Anda tidak memiliki akses untuk menghapus client ini.');
        }

        $client->delete();

        return redirect()->route('clients.index')->with('success', 'Client berhasil dihapus');
    }
}
