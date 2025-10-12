<?php

namespace App\Http\Controllers\Crm;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\Message;
use App\Models\Product;

class DashboardController extends Controller
{
    /**
     * Tampilkan halaman utama CRM Dashboard
     */
    public function index()
    {
        // 📊 Contoh data ringkas untuk statistik dashboard CRM
        $stats = [
            'total_customers' => Customer::count(),
            'total_messages'  => Message::count(),
            'total_products'  => Product::count(),
        ];

        // ✅ Render view dengan layout CRM (layouts.crm)
        return view('crm.dashboard', compact('stats'));
    }
}
