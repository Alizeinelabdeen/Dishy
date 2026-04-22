<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Vendor;

class VendorController extends Controller
{
    // =========================
    // GET ALL VENDORS
    // =========================
    public function index()
    {
        $vendors = Vendor::with('user')->get();

        return response()->json($vendors);
    }

    // =========================
    // GET SINGLE VENDOR + PRODUCTS
    // =========================
    public function show($id)
    {
        $vendor = Vendor::with(['user', 'products'])->find($id);

        if (!$vendor) {
            return response()->json([
                'message' => 'Vendor not found'
            ], 404);
        }

        return response()->json($vendor);
    }
}