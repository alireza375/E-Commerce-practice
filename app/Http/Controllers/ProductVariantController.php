<?php

namespace App\Http\Controllers;

use App\Http\Services\Admin\VariantProductService;
use App\Models\Category;
use App\Models\VariantAttribute;
use Illuminate\Http\Request;

class ProductVariantController extends Controller
{
    protected $variantProductService;

    public function __construct(VariantProductService $variantProductService)
    {
        $this->variantProductService = $variantProductService;
    }
    //
    public function Index(){
        $product_variants = VariantAttribute::all();
        $categories = Category::all();
        return view('backend.product_variant.index', compact('product_variants', 'categories'));
    }


    public function Store(Request $request)
    {
        return $this->variantProductService->store($request);
    }
}
