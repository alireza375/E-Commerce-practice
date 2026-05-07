<?php

namespace App\Http\Services\Admin;
use App\Models\Category;

class CategoryService{

    public function store($request)
    {
      $cateName = $request->name;
        if (Category::where('name', $cateName)->exists()) {
            return redirect()->back()->with('error', 'Category name already exists.');
        }
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        Category::create($request->all());

        return redirect()->route('all.category')
            ->with('success', 'Category created successfully');
    }

    public function update($request, $id)
    {
        try{
                $category = Category::findOrFail($id);
            $cateName = $request->name;
            if (Category::where('name', $cateName)->where('id', '!=', $id)->exists()) {
                return redirect()->back()->with('error', 'Category name already exists.');
            }
            $request->validate([
                'name' => 'required|string|max:255',
            ]);

            $category->update($request->all());

            return redirect()->route('all.category')
                ->with('success', 'Category updated successfully');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'An error occurred while updating the category: ' . $e->getMessage());
        }
       
    }
}