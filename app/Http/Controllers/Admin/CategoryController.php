<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::withCount('motorcycles')->orderBy('name')->paginate(10);

        return view('admin.categories.index', compact('categories'));
    }

    public function create()
    {
        return view('admin.categories.create');
    }

    public function store(Request $request)
    {
        $data = $this->validateCategory($request);
        $data['slug'] = Str::slug($data['name']) . '-' . Str::lower(Str::random(3));

        Category::create($data);

        return redirect()->route('admin.categories.index')
            ->with('success', 'Đã thêm loại xe mới thành công.');
    }

    public function edit(Category $category)
    {
        return view('admin.categories.edit', compact('category'));
    }

    public function update(Request $request, Category $category)
    {
        $data = $this->validateCategory($request);
        $data['slug'] = Str::slug($data['name']) . '-' . $category->id;

        $category->update($data);

        return redirect()->route('admin.categories.index')
            ->with('success', 'Đã cập nhật loại xe.');
    }

    public function destroy(Category $category)
    {
        if ($category->motorcycles()->exists()) {
            return back()->with('error', 'Không thể xóa loại xe đang có xe máy liên kết.');
        }

        $category->delete();

        return redirect()->route('admin.categories.index')
            ->with('success', 'Đã xóa loại xe.');
    }

    private function validateCategory(Request $request): array
    {
        return $request->validate([
            'name' => 'required|string|max:100',
            'icon' => 'nullable|string|max:60',
            'description' => 'nullable|string|max:1000',
        ]);
    }
}
