<?php

namespace App\Http\Controllers\Api\Reseller;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\{Order, Affiliate, Reseller};

class ResellerDashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $reseller = Reseller::where('user_id', $user->id)->first();

        return response()->json([
            'user' => $user,
            'reseller' => $reseller,
            'total_orders' => Order::where('user_id', $user->id)->count(),
            'total_commission' => $reseller->commission_balance ?? 0
        ]);
    }

    public function affiliate(Request $request)
    {
        $affiliate = Affiliate::where('user_id', $request->user()->id)->first();
        return response()->json($affiliate);
    }

    public function order(Request $request)
    {
        $orders = Order::with('items')->where('user_id', $request->user()->id)->latest()->paginate(10);
        return response()->json($orders);
    }
}
