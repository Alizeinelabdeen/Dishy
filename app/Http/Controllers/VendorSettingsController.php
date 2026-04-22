<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Vendor;
use Illuminate\Support\Facades\Auth;

class VendorSettingsController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'kitchen_name' => 'required|string|max:255',
            'description'  => 'nullable|string',
            'status'       => 'required|in:open,closed',
        ]);

        Vendor::updateOrCreate(
            ['user_id' => Auth::id()],
            [
                'kitchen_name' => $request->kitchen_name,
                'description'  => $request->description,
                'status'       => $request->status,
            ]
        );

        return redirect()->route('vendor.settings')->with('success', 'Settings saved!');
    }
}
