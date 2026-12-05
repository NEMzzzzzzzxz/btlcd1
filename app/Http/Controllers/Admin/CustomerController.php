<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CustomerController extends Controller
{
    public function index(Request $request)
    {
        $query = Customer::withCount('orders')->withSum('orders', 'final_amount');

        if ($request->filled('search')) {
            $keyword = trim($request->input('search'));
            $query->where(function ($q) use ($keyword) {
                $q->where('full_name', 'like', "%{$keyword}%")
                    ->orWhere('phone', 'like', "%{$keyword}%")
                    ->orWhere('email', 'like', "%{$keyword}%");
            });
        }

        $customers = $query->orderByDesc('id')->paginate(10)->withQueryString();

        return view('admin.customers.index', compact('customers'));
    }

    public function create()
    {
        return view('admin.customers.create');
    }

    public function store(Request $request)
    {
        $data = $this->validateCustomer($request);
        Customer::create($data);

        return redirect()->route('admin.customers.index')
            ->with('success', 'Đã thêm hồ sơ khách hàng mới.');
    }

    public function show(Customer $customer)
    {
        $customer->load(['orders.items.motorcycle', 'orders.warranty']);

        return view('admin.customers.show', compact('customer'));
    }

    public function edit(Customer $customer)
    {
        return view('admin.customers.edit', compact('customer'));
    }

    public function update(Request $request, Customer $customer)
    {
        $data = $this->validateCustomer($request, $customer->id);
        $customer->update($data);

        return redirect()->route('admin.customers.index')
            ->with('success', 'Đã cập nhật thông tin khách hàng.');
    }

    public function destroy(Customer $customer)
    {
        if ($customer->orders()->exists()) {
            return back()->with('error', 'Không thể xóa khách hàng đã có lịch sử đơn hàng.');
        }

        $customer->delete();

        return redirect()->route('admin.customers.index')
            ->with('success', 'Đã xóa khách hàng.');
    }

    private function validateCustomer(Request $request, ?int $ignoreId = null): array
    {
        return $request->validate([
            'full_name' => 'required|string|max:120',
            'phone' => [
                'required',
                'string',
                'max:20',
                Rule::unique('customers', 'phone')->ignore($ignoreId),
            ],
            'email' => 'nullable|email|max:120',
            'id_card' => 'nullable|string|max:20',
            'address' => 'required|string|max:255',
            'notes' => 'nullable|string|max:1000',
        ]);
    }
}
