<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Vendor;

class AdminVendorController extends Controller
{
    public function index()
    {
        $vendors = Vendor::with('user')->orderBy('id')->get();
        return view('admin.vendors', compact('vendors'));
    }

    public function approve(Vendor $vendor)
    {
        $vendor->status = 'approved';
        $vendor->save();

        return redirect()->back()->with('success', 'Vendor approved successfully.');
    }

    public function suspend(Vendor $vendor)
    {
        $vendor->status = 'pending';
        $vendor->save();

        return redirect()->back()->with('success', 'Vendor suspended successfully.');
    }
}
