<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function orders()
    {
        $orders = Auth::user()->orders()->with('items.product')->latest()->get();
        return view('client.dashboard.orders', compact('orders'));
    }

    public function profile()
    {
        return view('client.dashboard.profile');
    }
}
