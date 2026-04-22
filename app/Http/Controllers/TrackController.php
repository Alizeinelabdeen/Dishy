<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;

class TrackController extends Controller
{
    // Show track page
    public function index()
    {
        return view('track.index', [
            'order' => null,
            'searched' => false
        ]);
    }

    // Handle search
    public function search(Request $request)
    {
        $request->validate([
            'order_id' => 'required|integer',
        ]);

        $order = Order::find($request->order_id);

        return view('track.index', [
            'order' => $order,
            'searched' => true
        ]);
    }
}
