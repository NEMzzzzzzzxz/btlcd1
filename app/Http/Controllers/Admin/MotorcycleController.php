<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Motorcycle;
use App\Models\Promotion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class MotorcycleController extends Controller
{
    public function index(Request $request)
    {
        $query = Motorcycle::with(['brand', 'category', 'spec', 'promotions']);

        if ($request->filled('search')) {
            $keyword = trim($request->input('search'));
            $query->where(function ($q) use ($keyword) {
                $q->where('name', 'like', "%{$keyword}%")
                    ->orWhere('model_code', 'like', "%{$keyword}%");
            });
        }

        if ($request->filled('brand_id')) {
            $query->where('brand_id', $request->integer('brand_id'));
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->integer('category_id'));
        }

        $motorcycles = $query->orderByDesc('id')->paginate(10)->withQueryString();
        $brands = Brand::orderBy('name')->get();
        $categories = Category::orderBy('name')->get();

        return view('admin.motorcycles.index', compact('motorcycles', 'brands', 'categories'));
    }

    public function create()
    {
        return view('admin.motorcycles.create', $this->formOptions());
    }

    public function store(Request $request)
    {
        $validated = $this->validatePayload($request);

        DB::transaction(function () use ($validated, $request) {
            $motoData = $this->extractMotorcycleAttributes($validated);
            $motoData['slug'] = Str::slug($motoData['name']) . '-' . Str::lower(Str::random(4));
            $motoData['image_url'] = $this->resolveImageUrl($request, $validated['image_url'] ?? null);

            $motorcycle = Motorcycle::create($motoData);
            $this->syncRelations($motorcycle, $validated);
        });

        return redirect()->route('admin.motorcycles.index')
            ->with('success', 'Đã thêm mẫu xe máy mới cùng thông số kỹ thuật 1–1 và khuyến mãi n–n.');
    }

    public function show(Motorcycle $motorcycle)
    {
        $motorcycle->load(['brand', 'category', 'spec', 'promotions', 'orderItems.order.customer']);

        return view('admin.motorcycles.show', compact('motorcycle'));
    }

    public function edit(Motorcycle $motorcycle)
    {
        $motorcycle->load(['spec', 'promotions']);

        return view('admin.motorcycles.edit', array_merge(
            ['motorcycle' => $motorcycle],
            $this->formOptions()
        ));
    }

    public function update(Request $request, Motorcycle $motorcycle)
    {
        $validated = $this->validatePayload($request, $motorcycle->id);

        DB::transaction(function () use ($validated, $request, $motorcycle) {
            $motoData = $this->extractMotorcycleAttributes($validated);
            $motoData['image_url'] = $this->resolveImageUrl($request, $validated['image_url'] ?? $motorcycle->image_url);

            $motorcycle->update($motoData);
            $this->syncRelations($motorcycle, $validated);
        });

        return redirect()->route('admin.motorcycles.index')
            ->with('success', 'Đã cập nhật thông tin xe máy và thông số kỹ thuật.');
    }

    public function destroy(Motorcycle $motorcycle)
    {
        if ($motorcycle->orderItems()->exists()) {
            return back()->with('error', 'Không thể xóa xe đã phát sinh đơn hàng. Hãy chuyển trạng thái sang Ngừng kinh doanh.');
        }

        $motorcycle->delete();

        return redirect()->route('admin.motorcycles.index')
            ->with('success', 'Đã xóa mẫu xe khỏi kho.');
    }

    private function formOptions(): array
    {
        return [
            'brands' => Brand::orderBy('name')->get(),
            'categories' => Category::orderBy('name')->get(),
            'promotions' => Promotion::orderByDesc('is_active')->orderBy('name')->get(),
            'presetImages' => [
                '/images/motorcycles/honda-sh-160i.jpg' => 'Honda SH 160i ABS',
                '/images/motorcycles/honda-air-blade-160.jpg' => 'Honda Air Blade 160',
                '/images/motorcycles/honda-winner-x.jpg' => 'Honda Winner X V4',
                '/images/motorcycles/yamaha-exciter-155.jpg' => 'Yamaha Exciter 155 GP',
                '/images/motorcycles/yamaha-r3.jpg' => 'Yamaha YZF-R3',
                '/images/motorcycles/kawasaki-ninja-400.jpg' => 'Kawasaki Ninja 400',
                '/images/motorcycles/suzuki-raider-150.jpg' => 'Suzuki Raider R150',
                '/images/motorcycles/vespa-elettrica.jpg' => 'Vespa Elettrica',
                '/images/motorcycles/honda-wave-alpha.jpg' => 'Honda Wave Alpha 110',
            ],
        ];
    }

    private function validatePayload(Request $request, ?int $ignoreId = null): array
    {
        return $request->validate([
            'brand_id' => 'required|exists:brands,id',
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:150',
            'model_code' => [
                'required',
                'string',
                'max:50',
                Rule::unique('motorcycles', 'model_code')->ignore($ignoreId),
            ],
            'engine_cc' => 'required|integer|min:49|max:2500',
            'color' => 'required|string|max:60',
            'year' => 'required|integer|min:2010|max:2030',
            'price' => 'required|numeric|min:1000000',
            'stock' => 'required|integer|min:0',
            'image_url' => 'nullable|string|max:255',
            'image_file' => 'nullable|image|max:2048',
            'description' => 'nullable|string|max:2000',
            'is_featured' => 'nullable|boolean',
            'status' => 'required|in:available,out_of_stock,discontinued',
            // 1-1 MotorcycleSpec fields
            'engine_type' => 'required|string|max:120',
            'horsepower' => 'required|string|max:60',
            'torque' => 'required|string|max:60',
            'transmission' => 'required|string|max:80',
            'fuel_capacity' => 'required|string|max:40',
            'weight_kg' => 'nullable|integer|min:40|max:500',
            'brake_system' => 'required|string|max:100',
            'seat_height_mm' => 'nullable|integer|min:600|max:1000',
            // n-n Promotion IDs
            'promotion_ids' => 'nullable|array',
            'promotion_ids.*' => 'exists:promotions,id',
            'promotion_note' => 'nullable|string|max:255',
        ]);
    }

    private function extractMotorcycleAttributes(array $validated): array
    {
        return [
            'brand_id' => $validated['brand_id'],
            'category_id' => $validated['category_id'],
            'name' => $validated['name'],
            'model_code' => strtoupper($validated['model_code']),
            'engine_cc' => $validated['engine_cc'],
            'color' => $validated['color'],
            'year' => $validated['year'],
            'price' => $validated['price'],
            'stock' => $validated['stock'],
            'description' => $validated['description'] ?? null,
            'is_featured' => ! empty($validated['is_featured']),
            'status' => $validated['status'],
        ];
    }

    private function syncRelations(Motorcycle $motorcycle, array $validated): void
    {
        $motorcycle->spec()->updateOrCreate(
            ['motorcycle_id' => $motorcycle->id],
            [
                'engine_type' => $validated['engine_type'],
                'horsepower' => $validated['horsepower'],
                'torque' => $validated['torque'],
                'transmission' => $validated['transmission'],
                'fuel_capacity' => $validated['fuel_capacity'],
                'weight_kg' => $validated['weight_kg'] ?? null,
                'brake_system' => $validated['brake_system'],
                'seat_height_mm' => $validated['seat_height_mm'] ?? null,
            ]
        );

        $syncData = [];
        $note = $validated['promotion_note'] ?? null;
        foreach ($validated['promotion_ids'] ?? [] as $promoId) {
            $syncData[$promoId] = ['note' => $note];
        }
        $motorcycle->promotions()->sync($syncData);
    }

    private function resolveImageUrl(Request $request, ?string $fallbackUrl): string
    {
        if ($request->hasFile('image_file')) {
            $file = $request->file('image_file');
            $filename = Str::random(16) . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/motorcycles'), $filename);

            return '/uploads/motorcycles/' . $filename;
        }

        return $fallbackUrl ?: '/images/motorcycles/scooter.svg';
    }
}
