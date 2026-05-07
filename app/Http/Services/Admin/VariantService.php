<?php

namespace App\Http\Services\Admin;

use App\Models\AttributeValue;
use App\Models\VariantAttribute;

class VariantService
{
    public function AttributeStore($request)
    {
        try{
            $request->validate([
                'name' => 'required|string|max:255',
            ]);
 
        // Create a new variant attribute
        $variantAttribute = VariantAttribute::create([
            'name' => $request->name,
        ]);

        return redirect()->route('all.variant')
            ->with('success', 'Variant attribute created successfully');
    } catch (\Exception $e) {
        return redirect()->back()->with('error', 'An error occurred while creating the variant attribute: ' . $e->getMessage());
    }
       
    }

   
    public function AttributeDelete($id)
    {
        try {
            $attribute = VariantAttribute::findOrFail($id);
            $attribute->delete();

            return redirect()->route('attribute.index')
                ->with('success', 'Variant attribute deleted successfully');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'An error occurred while deleting the variant attribute: ' . $e->getMessage());
        }
    }

    public function storeValue($request)
    {
        // ✅ Validation
        $request->validate([
            'attribute_id' => 'required|exists:variant_attributes,id',
            'value' => 'required|array',
            'value.*' => 'required|string|max:255',
        ]);

        foreach ($request->value as $value) {

            if (!empty(trim($value))) {

                AttributeValue::create([
                    'attribute_id' => $request->attribute_id,
                    'value' => trim($value),
                ]);
            }
        }

        return redirect()->back()->with('success', 'Values added successfully!');
    }

}