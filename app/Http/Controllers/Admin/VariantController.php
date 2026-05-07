<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Services\Admin\VariantService;
use App\Models\AttributeValue;
use App\Models\VariantAttribute;
use Dom\Attr;
use Illuminate\Http\Request;

class VariantController extends Controller
{
    //
    private $variantService;

    public function __construct(VariantService $variantService)
    {
        $this->variantService = $variantService;
    }

    public function index()
    {
        return view('backend.variants.variant_index');
    }


    // Attribute Methods

    public function AttributeIndex()
    {
        $attributes  = VariantAttribute::latest()->get();
        return view('backend.variants.attribute_index', compact('attributes'));
    }

    public function AttributeStore(Request $request)
    {
      return $this->variantService->AttributeStore($request);
    }

    public function AttributeEdit($id)
    {
        $attribute = VariantAttribute::findOrFail($id);
        return view('backend.variants.attribute_index', compact('attribute'));
    }

   public function AttributeUpdate(Request $request, $id)
    {
        try {
            $request->validate([
                'name' => 'required|string|max:255',
            ]);

            $attribute = VariantAttribute::findOrFail($id);

            $attribute->update([
                'name' => $request->name,
            ]);

            return redirect()->back()
                ->with('success', 'Variant attribute updated successfully');

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Error: ' . $e->getMessage());
        }
    }
    

    public function AttributeDelete($id)
    {
        return $this->variantService->AttributeDelete($id);
    }

    public function StoreValue(Request $request)
    {
        return $this->variantService->storeValue($request);
    }


    // Attribute Value Methods
    public function AttributeValueIndex()
    {
        $attributeValues = AttributeValue::latest()->get();
        $variantatAttributes = VariantAttribute::latest()->get();
        return view('backend.variants.value_index', compact('attributeValues', 'variantatAttributes'));
    }



}
