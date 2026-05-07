<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Services\Admin\CategoryService;
use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    //

    private $categoryService;

    public function __construct(CategoryService $categoryService)
    {
        $this->categoryService = $categoryService;
    }

     public function AllCategory()
    {
        $categories = Category::latest()->get();
        return view('backend.category.category_index', compact('categories'));
    }

    public function AddCategory()
    {
        return view('backend.category.add_category');
    }

    public function StoreCategory(Request $request)
    {
        return $this->categoryService->store($request);
    }

    public function EditCategory($id)
    {
        $category = Category::findOrFail($id);
        return view('backend.category.edit_category', compact('category'));
    }

    public function UpdateCategory(Request $request, $id)
    {
       return $this->categoryService->update($request, $id);
    }


    public function DeleteCategory($id)
    {
        Category::findOrFail($id)->delete();

        return redirect()->route('all.category')
            ->with('success', 'Category deleted successfully');
    }

}
