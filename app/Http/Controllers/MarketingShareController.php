<?php

namespace App\Http\Controllers;

use App\Models\MarketingShare;
use App\Services\MarketingShareService;

class MarketingShareController extends Controller
{
    protected $service;

    public function __construct(MarketingShareService $service)
    {
        $this->middleware('auth');
        $this->service = $service;
    }

    /**
     * 📌 List bagi hasil marketing
     */
    public function index()
    {
        // ✅ Generate otomatis sebelum tampilkan data
        $this->service->generateShares();

        $shares = MarketingShare::with(['project.client', 'user'])
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('marketing.shares.index', compact('shares'));
    }

    /**
     * 📌 Tandai bagi hasil sudah dibayar
     */
    public function markAsPaid(MarketingShare $share)
    {
        // ✅ Pastikan hanya 'paid' yang disimpan
        $share->update(['status' => 'paid']);

        return redirect()->route('marketing_shares.index')
            ->with('success', '✅ Bagi hasil marketing ditandai sudah dibayar!');
    }
}
