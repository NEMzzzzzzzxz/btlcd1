<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\Motorcycle;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Warranty;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $query = Order::with(['customer', 'user', 'warranty', 'items.motorcycle']);

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        if ($request->filled('search')) {
            $keyword = trim($request->input('search'));
            $query->where(function ($q) use ($keyword) {
                $q->where('order_code', 'like', "%{$keyword}%")
                    ->orWhereHas('customer', function ($cq) use ($keyword) {
                        $cq->where('full_name', 'like', "%{$keyword}%")
                            ->orWhere('phone', 'like', "%{$keyword}%");
                    });
            });
        }

        $orders = $query->orderByDesc('order_date')->orderByDesc('id')->paginate(10)->withQueryString();

        return view('admin.orders.index', compact('orders'));
    }

    public function create()
    {
        $customers = Customer::orderBy('full_name')->get();
        $motorcycles = Motorcycle::with(['brand', 'promotions'])
            ->where('stock', '>', 0)
            ->where('status', 'available')
            ->orderBy('name')
            ->get();

        return view('admin.orders.create', compact('customers', 'motorcycles'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'payment_method' => 'required|in:cash,bank_transfer,installment',
            'status' => 'required|in:pending,confirmed,completed',
            'warranty_months' => 'required|integer|min:6|max:60',
            'notes' => 'nullable|string|max:1000',
            'items' => 'required|array|min:1',
            'items.*.motorcycle_id' => 'required|exists:motorcycles,id',
            'items.*.quantity' => 'required|integer|min:1|max:20',
            'items.*.frame_number' => 'nullable|string|max:60',
            'items.*.engine_number' => 'nullable|string|max:60',
        ]);

        $order = DB::transaction(function () use ($validated) {
            $totalAmount = 0;
            $discountAmount = 0;
            $preparedItems = [];

            foreach ($validated['items'] as $line) {
                $moto = Motorcycle::with('promotions')->lockForUpdate()->findOrFail($line['motorcycle_id']);
                $qty = (int) $line['quantity'];

                if ($moto->stock < $qty) {
                    throw ValidationException::withMessages([
                        'items' => "Xe {$moto->name} chỉ còn {$moto->stock} chiếc trong kho.",
                    ]);
                }

                $unitPrice = (float) $moto->price;
                $discountPercent = $moto->best_discount_percent;
                $lineGross = $unitPrice * $qty;
                $lineDiscount = round($lineGross * $discountPercent / 100);
                $lineSubtotal = $lineGross - $lineDiscount;

                $totalAmount += $lineGross;
                $discountAmount += $lineDiscount;

                $preparedItems[] = [
                    'motorcycle' => $moto,
                    'quantity' => $qty,
                    'unit_price' => $unitPrice,
                    'discount_percent' => $discountPercent,
                    'subtotal' => $lineSubtotal,
                    'frame_number' => $line['frame_number'] ?? null,
                    'engine_number' => $line['engine_number'] ?? null,
                ];
            }

            $order = Order::create([
                'order_code' => 'DH-' . date('Ymd') . '-' . strtoupper(Str::random(4)),
                'customer_id' => $validated['customer_id'],
                'user_id' => auth()->id(),
                'order_date' => Carbon::now(),
                'total_amount' => $totalAmount,
                'discount_amount' => $discountAmount,
                'final_amount' => $totalAmount - $discountAmount,
                'payment_method' => $validated['payment_method'],
                'status' => $validated['status'],
                'notes' => $validated['notes'] ?? null,
            ]);

            foreach ($preparedItems as $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'motorcycle_id' => $item['motorcycle']->id,
                    'quantity' => $item['quantity'],
                    'unit_price' => $item['unit_price'],
                    'discount_percent' => $item['discount_percent'],
                    'subtotal' => $item['subtotal'],
                    'frame_number' => $item['frame_number'],
                    'engine_number' => $item['engine_number'],
                ]);

                $item['motorcycle']->decrement('stock', $item['quantity']);
                if ($item['motorcycle']->fresh()->stock === 0) {
                    $item['motorcycle']->update(['status' => 'out_of_stock']);
                }
            }

            $months = (int) $validated['warranty_months'];
            Warranty::create([
                'order_id' => $order->id,
                'warranty_code' => 'BH-' . date('Ymd') . '-' . strtoupper(Str::random(4)),
                'duration_months' => $months,
                'start_date' => Carbon::today(),
                'end_date' => Carbon::today()->addMonths($months),
                'policy_notes' => "Bảo hành chính hãng {$months} tháng tại hệ thống MotoZone.",
                'status' => 'active',
            ]);

            return $order;
        });

        return redirect()->route('admin.orders.show', $order)
            ->with('success', 'Đã lập đơn hàng mới, trừ tồn kho và cấp phiếu bảo hành 1–1 thành công.');
    }

    public function show(Order $order)
    {
        $order->load(['customer', 'user', 'items.motorcycle.brand', 'warranty']);

        return view('admin.orders.show', compact('order'));
    }

    public function updateStatus(Request $request, Order $order)
    {
        $validated = $request->validate([
            'status' => 'required|in:pending,confirmed,completed,cancelled',
        ]);

        DB::transaction(function () use ($order, $validated) {
            $oldStatus = $order->status;
            $newStatus = $validated['status'];

            if ($oldStatus !== 'cancelled' && $newStatus === 'cancelled') {
                foreach ($order->items as $item) {
                    $moto = Motorcycle::lockForUpdate()->find($item->motorcycle_id);
                    if ($moto) {
                        $moto->increment('stock', $item->quantity);
                        if ($moto->status === 'out_of_stock') {
                            $moto->update(['status' => 'available']);
                        }
                    }
                }
                if ($order->warranty) {
                    $order->warranty->update(['status' => 'void']);
                }
            } elseif ($oldStatus === 'cancelled' && $newStatus !== 'cancelled') {
                foreach ($order->items as $item) {
                    $moto = Motorcycle::lockForUpdate()->find($item->motorcycle_id);
                    if ($moto) {
                        if ($moto->stock < $item->quantity) {
                            throw ValidationException::withMessages([
                                'status' => "Không đủ tồn kho để khôi phục đơn cho xe {$moto->name}.",
                            ]);
                        }
                        $moto->decrement('stock', $item->quantity);
                        if ($moto->fresh()->stock === 0) {
                            $moto->update(['status' => 'out_of_stock']);
                        }
                    }
                }
                if ($order->warranty) {
                    $order->warranty->update(['status' => 'active']);
                }
            }

            $order->update(['status' => $newStatus]);
        });

        return back()->with('success', 'Đã cập nhật trạng thái đơn hàng.');
    }

    public function destroy(Order $order)
    {
        if ($order->status !== 'cancelled') {
            return back()->with('error', 'Vui lòng hủy đơn hàng trước khi xóa để hoàn trả tồn kho.');
        }

        $order->delete();

        return redirect()->route('admin.orders.index')
            ->with('success', 'Đã xóa đơn hàng đã hủy.');
    }
}
