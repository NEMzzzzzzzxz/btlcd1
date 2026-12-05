<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Warranty;
use Illuminate\Http\Request;

class WarrantyController extends Controller
{
    public function index(Request $request)
    {
        $query = Warranty::with(['order.customer', 'order.items.motorcycle']);

        if ($request->filled('search')) {
            $keyword = trim($request->input('search'));
            $query->where('warranty_code', 'like', "%{$keyword}%")
                ->orWhereHas('order', function ($oq) use ($keyword) {
                    $oq->where('order_code', 'like', "%{$keyword}%");
                });
        }

        $warranties = $query->orderByDesc('id')->paginate(10)->withQueryString();

        return view('admin.warranties.index', compact('warranties'));
    }

    public function update(Request $request, Warranty $warranty)
    {
        $validated = $request->validate([
            'status' => 'required|in:active,expired,void',
            'policy_notes' => 'nullable|string|max:1000',
        ]);

        $warranty->update($validated);

        return back()->with('success', 'Đã cập nhật thông tin phiếu bảo hành.');
    }
}
