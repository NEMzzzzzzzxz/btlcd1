<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Customer;
use App\Models\Motorcycle;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Promotion;
use App\Models\Warranty;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class StorefrontController extends Controller
{
    public function index(Request $request)
    {
        $query = Motorcycle::with(['brand', 'category', 'promotions'])
            ->where('status', 'available');

        if ($request->filled('search')) {
            $keyword = trim($request->input('search'));
            $query->where(function ($q) use ($keyword) {
                $q->where('name', 'like', "%{$keyword}%")
                    ->orWhere('model_code', 'like', "%{$keyword}%")
                    ->orWhere('color', 'like', "%{$keyword}%");
            });
        }

        if ($request->filled('brand_id')) {
            $query->where('brand_id', $request->integer('brand_id'));
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->integer('category_id'));
        }

        if ($request->filled('price_range')) {
            switch ($request->input('price_range')) {
                case 'under_40':
                    $query->where('price', '<', 40000000);
                    break;
                case '40_to_80':
                    $query->whereBetween('price', [40000000, 80000000]);
                    break;
                case 'over_80':
                    $query->where('price', '>', 80000000);
                    break;
            }
        }

        $sort = $request->input('sort', 'featured');
        if ($sort === 'price_asc') {
            $query->orderBy('price', 'asc');
        } elseif ($sort === 'price_desc') {
            $query->orderBy('price', 'desc');
        } elseif ($sort === 'newest') {
            $query->orderBy('year', 'desc')->orderBy('id', 'desc');
        } else {
            $query->orderBy('is_featured', 'desc')->orderBy('id', 'desc');
        }

        $motorcycles = $query->paginate(9)->withQueryString();
        $brands = Brand::withCount('motorcycles')->orderBy('name')->get();
        $categories = Category::withCount('motorcycles')->orderBy('name')->get();
        $activePromotions = Promotion::currentlyValid()->with('motorcycles')->get();

        return view('store.home', compact(
            'motorcycles',
            'brands',
            'categories',
            'activePromotions'
        ));
    }

    public function show(Motorcycle $motorcycle)
    {
        $motorcycle->load(['brand', 'category', 'spec', 'promotions']);

        $relatedMotorcycles = Motorcycle::with(['brand', 'promotions'])
            ->where('id', '!=', $motorcycle->id)
            ->where('status', 'available')
            ->where(function ($q) use ($motorcycle) {
                $q->where('category_id', $motorcycle->category_id)
                    ->orWhere('brand_id', $motorcycle->brand_id);
            })
            ->take(3)
            ->get();

        return view('store.show', compact('motorcycle', 'relatedMotorcycles'));
    }

    public function placeOrder(Request $request, Motorcycle $motorcycle)
    {
        $validated = $request->validate([
            'full_name' => 'required|string|max:120',
            'phone' => 'required|string|max:20',
            'email' => 'nullable|email|max:120',
            'address' => 'required|string|max:255',
            'quantity' => 'required|integer|min:1|max:10',
            'payment_method' => 'required|in:cash,bank_transfer,installment',
            'notes' => 'nullable|string|max:500',
        ]);

        if ($motorcycle->stock < $validated['quantity']) {
            return back()
                ->withInput()
                ->withErrors(['quantity' => 'Số lượng xe trong kho không đủ (hiện còn ' . $motorcycle->stock . ' chiếc).']);
        }

        $order = DB::transaction(function () use ($validated, $motorcycle) {
            $lockedMoto = Motorcycle::with('promotions')->lockForUpdate()->findOrFail($motorcycle->id);
            if ($lockedMoto->stock < $validated['quantity']) {
                abort(422, 'Số lượng xe trong kho không đủ.');
            }

            $customer = Customer::updateOrCreate(
                ['phone' => $validated['phone']],
                [
                    'full_name' => $validated['full_name'],
                    'email' => $validated['email'] ?? null,
                    'address' => $validated['address'],
                ]
            );

            $unitPrice = (float) $lockedMoto->price;
            $discountPercent = $lockedMoto->best_discount_percent;
            $qty = (int) $validated['quantity'];
            $totalAmount = $unitPrice * $qty;
            $discountAmount = round($totalAmount * $discountPercent / 100);
            $finalAmount = $totalAmount - $discountAmount;

            $order = Order::create([
                'order_code' => 'DH-' . date('Ymd') . '-' . strtoupper(Str::random(4)),
                'customer_id' => $customer->id,
                'user_id' => auth()->id(),
                'order_date' => Carbon::now(),
                'total_amount' => $totalAmount,
                'discount_amount' => $discountAmount,
                'final_amount' => $finalAmount,
                'payment_method' => $validated['payment_method'],
                'status' => 'pending',
                'notes' => $validated['notes'] ?? 'Đặt xe trực tuyến qua website',
            ]);

            OrderItem::create([
                'order_id' => $order->id,
                'motorcycle_id' => $lockedMoto->id,
                'quantity' => $qty,
                'unit_price' => $unitPrice,
                'discount_percent' => $discountPercent,
                'subtotal' => $finalAmount,
            ]);

            Warranty::create([
                'order_id' => $order->id,
                'warranty_code' => 'BH-' . date('Ymd') . '-' . strtoupper(Str::random(4)),
                'duration_months' => 24,
                'start_date' => Carbon::today(),
                'end_date' => Carbon::today()->addMonths(24),
                'policy_notes' => 'Bảo hành chính hãng 24 tháng hoặc 20.000 km tại hệ thống MotoZone.',
                'status' => 'active',
            ]);

            $lockedMoto->decrement('stock', $qty);
            if ($lockedMoto->fresh()->stock === 0) {
                $lockedMoto->update(['status' => 'out_of_stock']);
            }

            return $order;
        });

        return redirect()->route('store.order.success', $order)
            ->with('success', 'Đặt mua xe thành công! Nhân viên tư vấn sẽ liên hệ xác nhận trong thời gian sớm nhất.');
    }

    public function orderSuccess(Order $order)
    {
        $order->load(['customer', 'items.motorcycle.brand', 'warranty']);

        return view('store.order_success', compact('order'));
    }
}
