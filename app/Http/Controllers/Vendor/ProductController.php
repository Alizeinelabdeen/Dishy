<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProductController extends Controller
{
    private function getVendor()
    {
        $vendor = Auth::user()->vendor;

        if (!$vendor) {
            return redirect()
                ->route('vendor.settings')
                ->with('error', 'Please complete your vendor profile first.');
        }

        return $vendor;
    }

    public function index()
    {
        $vendor = $this->getVendor();
        if ($vendor instanceof \Illuminate\Http\RedirectResponse) {
            return $vendor;
        }

        $products = $vendor->products()->get();
        return view('vendor.products.index', compact('products'));
    }

    public function create()
    {
        $vendor = $this->getVendor();
        if ($vendor instanceof \Illuminate\Http\RedirectResponse) {
            return $vendor;
        }

        return view('vendor.products.create');
    }

    // ✅ FIXED STORE (IMAGE UPLOAD)
    public function store(Request $request)
    {
        $vendor = $this->getVendor();
        if ($vendor instanceof \Illuminate\Http\RedirectResponse) {
            return $vendor;
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'base_price' => 'required|numeric|min:0',
            'description' => 'nullable|string',
            'image' => 'required|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        // ✅ upload image
        $imagePath = $request->file('image')->store('products', 'public');

        Product::create([
            'vendor_id' => $vendor->id,
            'name' => $request->name,
            'description' => $request->description,
            'image_url' => $imagePath,
            'base_price' => $request->base_price,
        ]);

        return redirect()->route('vendor.products.index')
            ->with('success', 'Product added successfully');
    }

    public function edit(Product $product)
    {
        $vendor = $this->getVendor();
        if ($vendor instanceof \Illuminate\Http\RedirectResponse) {
            return $vendor;
        }

        if ($product->vendor_id !== $vendor->id) {
            abort(403);
        }

        return view('vendor.products.edit', compact('product'));
    }

    // ✅ FIXED UPDATE (OPTIONAL IMAGE)
    public function update(Request $request, Product $product)
    {
        $vendor = $this->getVendor();
        if ($vendor instanceof \Illuminate\Http\RedirectResponse) {
            return $vendor;
        }

        if ($product->vendor_id !== $vendor->id) {
            abort(403);
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'base_price' => 'required|numeric|min:0',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('products', 'public');
            $product->image_url = $imagePath;
        }

        $product->update([
            'name' => $request->name,
            'description' => $request->description,
            'base_price' => $request->base_price,
        ]);

        return redirect()->route('vendor.products.index')
            ->with('success', 'Product updated successfully');
    }

    public function destroy(Product $product)
    {
        $vendor = $this->getVendor();
        if ($vendor instanceof \Illuminate\Http\RedirectResponse) {
            return $vendor;
        }

        if ($product->vendor_id !== $vendor->id) {
            abort(403);
        }

        $product->delete();

        return back()->with('success', 'Product deleted');
    }
}
