<?php

namespace App\Http\Controllers\Admin\Marketplace;

use App\Http\Controllers\Controller;

class DashboardController extends Controller
{
    public function index()
    {
        // ini HARUS mengarah ke tampilan dashboard marketplace
        return view('admin.marketplace.dashboard');
    }
}
