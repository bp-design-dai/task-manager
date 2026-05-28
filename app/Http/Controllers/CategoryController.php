<?php

namespace App\Http\Controllers;

use App\Http\Requests\CategoryRequest;
use App\Models\Category;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::withCount('tasks')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('categories.index', compact('categories'));
    }

    public function create()
    {
        return view('categories.create');
    }

    public function store(CategoryRequest $request)
    {
        Category::create($request->validated());

        return redirect()->route('categories.index')
            ->with('success', 'カテゴリーを作成しました。');
    }

    public function show(Category $category)
    {
        $category->load('tasks');

        return view('categories.show', compact('category'));
    }

    public function edit(Category $category)
    {
        return view('categories.edit', compact('category'));
    }

    public function update(CategoryRequest $request, Category $category)
    {
        $category->update($request->validated());

        return redirect()->route('categories.index')
            ->with('success', 'カテゴリーを更新しました。');
    }

    public function destroy(Category $category)
    {
        if ($category->tasks()->count() > 0) {
            return redirect()->route('categories.index')
                ->with('error', 'タスクが紐づいているカテゴリーは削除できません。');
        }

        $category->delete();

        return redirect()->route('categories.index')
            ->with('success', 'カテゴリーを削除しました。');
    }
}