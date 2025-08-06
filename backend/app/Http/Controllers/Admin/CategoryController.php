<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Category::withCount('products');

        // 搜索功能
        if ($request->has('search')) {
            $search = $request->get('search');
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        // 状态筛选
        if ($request->has('status')) {
            $query->where('is_active', $request->status === 'active');
        }

        // 排序
        $sortBy = $request->get('sort_by', 'created_at');
        $sortOrder = $request->get('sort_order', 'desc');
        $query->orderBy($sortBy, $sortOrder);

        $categories = $query->paginate(15);

        return response()->json([
            'success' => true,
            'data' => $categories
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'image' => 'nullable|string|max:255',
            'is_active' => 'boolean'
        ]);

        // 生成slug
        $validated['slug'] = Str::slug($validated['name']);
        
        // 确保slug唯一
        $originalSlug = $validated['slug'];
        $counter = 1;
        while (Category::where('slug', $validated['slug'])->exists()) {
            $validated['slug'] = $originalSlug . '-' . $counter;
            $counter++;
        }

        $category = Category::create($validated);

        return response()->json([
            'success' => true,
            'message' => '分类创建成功',
            'data' => $category
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Category $category)
    {
        return response()->json([
            'success' => true,
            'data' => $category->loadCount('products')
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Category $category)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'image' => 'nullable|string|max:255',
            'is_active' => 'boolean'
        ]);

        // 如果名称改变，更新slug
        if ($validated['name'] !== $category->name) {
            $validated['slug'] = Str::slug($validated['name']);
            
            // 确保slug唯一
            $originalSlug = $validated['slug'];
            $counter = 1;
            while (Category::where('slug', $validated['slug'])->where('id', '!=', $category->id)->exists()) {
                $validated['slug'] = $originalSlug . '-' . $counter;
                $counter++;
            }
        }

        $category->update($validated);

        return response()->json([
            'success' => true,
            'message' => '分类更新成功',
            'data' => $category
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Category $category)
    {
        // 检查是否有相关产品
        if ($category->products()->exists()) {
            return response()->json([
                'success' => false,
                'message' => '该分类下还有产品，无法删除'
            ], 422);
        }

        $category->delete();

        return response()->json([
            'success' => true,
            'message' => '分类删除成功'
        ]);
    }

    /**
     * 批量操作
     */
    public function bulkAction(Request $request)
    {
        $validated = $request->validate([
            'action' => 'required|in:activate,deactivate,delete',
            'category_ids' => 'required|array',
            'category_ids.*' => 'exists:categories,id'
        ]);

        $categories = Category::whereIn('id', $validated['category_ids']);

        switch ($validated['action']) {
            case 'activate':
                $categories->update(['is_active' => true]);
                $message = '分类已激活';
                break;
            case 'deactivate':
                $categories->update(['is_active' => false]);
                $message = '分类已停用';
                break;
            case 'delete':
                // 检查是否有产品
                $hasProducts = $categories->whereHas('products')->exists();
                if ($hasProducts) {
                    return response()->json([
                        'success' => false,
                        'message' => '部分分类下还有产品，无法删除'
                    ], 422);
                }
                $categories->delete();
                $message = '分类已删除';
                break;
        }

        return response()->json([
            'success' => true,
            'message' => $message
        ]);
    }
}
