<?php

namespace App\Http\Controllers;

use App\Models\Vendor;
use Illuminate\Http\Request;

class KitchenController extends Controller
{
    /**
     * Show all kitchens
     */
    public function index()
    {
        // Get all vendors that have a kitchen profile
        $vendors = Vendor::whereNotNull('kitchen_name')->get();

        return view('kitchens.index', compact('vendors'));
    }

    /**
     * Show single kitchen menu
     */
    public function show($id)
    {
        $vendor = Vendor::with('products')->findOrFail($id);

        $products = $vendor->products;

        return view('kitchens.show', compact('vendor', 'products'));
    }
}
