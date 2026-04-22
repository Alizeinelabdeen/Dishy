<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Order;
use App\Models\Vendor;

class AdminDashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard', [
            'users'   => User::count(),
            'vendors' => Vendor::count(),
            'orders'  => Order::count(),
        ]);
    }
}
