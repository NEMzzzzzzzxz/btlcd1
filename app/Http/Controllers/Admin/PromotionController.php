<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Motorcycle;
use App\Models\Promotion;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PromotionController extends Controller
{
    public function index()
    {
        $promotions = Promotion::withCount('motorcycles')
            ->orderByDesc('is_active')
            ->orderByDesc('id')
            ->paginate(10);

        return view('admin.promotions.index', compact('promotions'));
    }

    public function create()
    {
        $motorcycles = Motorcycle::with('brand')->orderBy('name')->get();

        return view('admin.promotions.create', compact('motorcycles'));
    }

    public function store(Request $request)
    {
        $data = $this->validatePromotion($request);
        $promotion = Promotion::create([
            'name' => $data['name'],
            'code' => strtoupper($data['code']),
            'discount_percent' => $data['discount_percent'],
            'start_date' => $data['start_date'],
            'end_date' => $data['end_date'],
            'description' => $data['description'] ?? null,
            'is_active' => ! empty($data['is_active']),
        ]);

        $this->syncMotorcycles($promotion, $data['motorcycle_ids'] ?? [], $data['pivot_note'] ?? null);

        return redirect()->route('admin.promotions.index')
            ->with('success', 'Đã tạo chương trình khuyến mãi và liên kết các mẫu xe (n–n).');
    }

    public function edit(Promotion $promotion)
    {
        $promotion->load('motorcycles');
        $motorcycles = Motorcycle::with('brand')->orderBy('name')->get();

        return view('admin.promotions.edit', compact('promotion', 'motorcycles'));
    }

    public function update(Request $request, Promotion $promotion)
    {
        $data = $this->validatePromotion($request, $promotion->id);
        $promotion->update([
            'name' => $data['name'],
            'code' => strtoupper($data['code']),
            'discount_percent' => $data['discount_percent'],
            'start_date' => $data['start_date'],
            'end_date' => $data['end_date'],
            'description' => $data['description'] ?? null,
            'is_active' => ! empty($data['is_active']),
        ]);

        $this->syncMotorcycles($promotion, $data['motorcycle_ids'] ?? [], $data['pivot_note'] ?? null);

        return redirect()->route('admin.promotions.index')
            ->with('success', 'Đã cập nhật chương trình khuyến mãi.');
    }

    public function destroy(Promotion $promotion)
    {
        $promotion->delete();

        return redirect()->route('admin.promotions.index')
            ->with('success', 'Đã xóa chương trình khuyến mãi.');
    }

    private function validatePromotion(Request $request, ?int $ignoreId = null): array
    {
        return $request->validate([
            'name' => 'required|string|max:150',
            'code' => [
                'required',
                'string',
                'max:40',
                Rule::unique('promotions', 'code')->ignore($ignoreId),
            ],
            'discount_percent' => 'required|integer|min:1|max:80',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'description' => 'nullable|string|max:1000',
            'is_active' => 'nullable|boolean',
            'motorcycle_ids' => 'nullable|array',
            'motorcycle_ids.*' => 'exists:motorcycles,id',
            'pivot_note' => 'nullable|string|max:255',
        ]);
    }

    private function syncMotorcycles(Promotion $promotion, array $motorcycleIds, ?string $note): void
    {
        $syncData = [];
        foreach ($motorcycleIds as $motoId) {
            $syncData[$motoId] = ['note' => $note];
        }
        $promotion->motorcycles()->sync($syncData);
    }
}
