<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Membership;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Plant;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard', [
            'stats' => [
                'users' => User::count(),
                'plants' => Plant::count(),
                'orders' => Order::count(),
                'pending_payments' => Payment::whereIn('status', ['pending', 'submitted'])->count(),
                'active_memberships' => Membership::where('status', 'active')->count(),
                'categories' => Category::count(),
            ],
            'latestOrders' => Order::with(['user','product','latestPayment'])->latest()->limit(10)->get(),
            'pendingPayments' => Payment::with(['order.user'])->whereIn('status',['pending','submitted'])->latest()->limit(10)->get(),
        ]);
    }
}
