<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class BrandController extends Controller
{
    public function index()
    {
        $brands = Brand::withCount('motorcycles')->orderBy('name')->paginate(10);

        return view('admin.brands.index', compact('brands'));
    }

    public function create()
    {
        return view('admin.brands.create');
    }

    public function store(Request $request)
    {
        $data = $this->validateBrand($request);
        $data['slug'] = Str::slug($data['name']) . '-' . Str::lower(Str::random(3));

        Brand::create($data);

        return redirect()->route('admin.brands.index')
            ->with('success', 'Đã thêm hãng xe mới thành công.');
    }

    public function edit(Brand $brand)
    {
        return view('admin.brands.edit', compact('brand'));
    }

    public function update(Request $request, Brand $brand)
    {
        $data = $this->validateBrand($request);
        $data['slug'] = Str::slug($data['name']) . '-' . $brand->id;

        $brand->update($data);

        return redirect()->route('admin.brands.index')
            ->with('success', 'Đã cập nhật thông tin hãng xe.');
    }

    public function destroy(Brand $brand)
    {
        if ($brand->motorcycles()->exists()) {
            return back()->with('error', 'Không thể xóa hãng xe đang có mẫu xe trong kho.');
        }

        $brand->delete();

        return redirect()->route('admin.brands.index')
            ->with('success', 'Đã xóa hãng xe.');
    }

    private function validateBrand(Request $request): array
    {
        return $request->validate([
            'name' => 'required|string|max:100',
            'country' => 'required|string|max:80',
            'website' => 'nullable|url|max:255',
            'description' => 'nullable|string|max:1000',
        ]);
    }
}
