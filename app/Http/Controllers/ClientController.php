<?php

namespace App\Http\Controllers;

use App\Models\Client;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\Log;

class ClientController extends Controller
{
    /**
     * Menampilkan daftar client milik user yang sedang login
     */
    public function index()
    {
        $user = auth()->user();

        $clients = Client::visibleTo($user)
            ->latest()
            ->paginate(10);

        return view('clients.index', compact('clients'));
    }

    /**
     * Form tambah client manual
     */
    public function create()
    {
        return view('clients.create');
    }

    /**
     * Simpan client baru (support AJAX & non-AJAX)
     */
    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'name'            => 'required|string|max:255',
                'email'           => 'nullable|email|unique:clients,email',
                'phone'           => 'nullable|string|max:20',
                'npwp'            => 'required|string|max:30',
                'finance_contact' => 'required|string|max:50',
                'address'         => 'nullable|string|max:500',
            ], [
                'name.required'            => 'Nama client wajib diisi.',
                'npwp.required'            => 'NPWP wajib diisi.',
                'finance_contact.required' => 'Kontak finance wajib diisi.',
            ]);
        } catch (ValidationException $e) {
            // ✅ Jika request dari AJAX, kirim JSON error valid
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validasi gagal.',
                    'errors'  => $e->errors(),
                ], 422, ['Content-Type' => 'application/json; charset=UTF-8']);
            }

            throw $e;
        }

        try {
            $validated['user_id'] = auth()->id();
            $client = Client::create($validated);

            // ✅ Respons JSON untuk AJAX
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Client berhasil ditambahkan.',
                    'client'  => [
                        'id'              => $client->id,
                        'name'            => $client->name,
                        'email'           => $client->email,
                        'phone'           => $client->phone,
                        'npwp'            => $client->npwp,
                        'finance_contact' => $client->finance_contact,
                        'address'         => $client->address,
                    ],
                ], 201, ['Content-Type' => 'application/json; charset=UTF-8']);
            }

            // ✅ Untuk form manual (non-AJAX)
            return redirect()
                ->route('clients.index')
                ->with('success', 'Client berhasil ditambahkan.');
        } catch (\Throwable $e) {
            Log::error('Gagal menyimpan client', [
                'message' => $e->getMessage(),
                'trace'   => $e->getTraceAsString(),
            ]);

            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Terjadi kesalahan server saat menyimpan client.',
                    'error_detail' => $e->getMessage(),
                ], 500, ['Content-Type' => 'application/json; charset=UTF-8']);
            }

            throw $e;
        }
    }

    /**
     * Form edit client
     */
    public function edit(Client $client)
    {
        $user = auth()->user();

        if (!$user->hasRole('Super Admin') && $client->user_id !== $user->id) {
            abort(403, 'Anda tidak memiliki izin untuk mengedit client ini.');
        }

        return view('clients.edit', compact('client'));
    }

    /**
     * Update data client
     */
    public function update(Request $request, Client $client)
    {
        $user = auth()->user();

        if (!$user->hasRole('Super Admin') && $client->user_id !== $user->id) {
            abort(403, 'Anda tidak memiliki izin untuk memperbarui client ini.');
        }

        try {
            $validated = $request->validate([
                'name'            => 'required|string|max:255',
                'email'           => 'nullable|email|unique:clients,email,' . $client->id,
                'phone'           => 'nullable|string|max:20',
                'npwp'            => 'required|string|max:30',
                'finance_contact' => 'required|string|max:50',
                'address'         => 'nullable|string|max:500',
            ]);
        } catch (ValidationException $e) {
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validasi gagal.',
                    'errors'  => $e->errors(),
                ], 422, ['Content-Type' => 'application/json; charset=UTF-8']);
            }

            throw $e;
        }

        $client->update($validated);

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Client berhasil diperbarui.',
                'client'  => $client,
            ], 200, ['Content-Type' => 'application/json; charset=UTF-8']);
        }

        return redirect()->route('clients.index')->with('success', 'Client berhasil diperbarui.');
    }

    /**
     * Hapus client
     */
    public function destroy(Client $client)
    {
        $user = auth()->user();

        if (!$user->hasRole('Super Admin') && $client->user_id !== $user->id) {
            abort(403, 'Anda tidak memiliki izin untuk menghapus client ini.');
        }

        $client->delete();

        return redirect()
            ->route('clients.index')
            ->with('success', 'Client berhasil dihapus.');
    }
}
