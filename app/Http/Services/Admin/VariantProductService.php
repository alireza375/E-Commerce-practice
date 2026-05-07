<?php
namespace App\Http\Services\Admin;

use App\Models\ProductVarient;
use Illuminate\Support\Facades\DB;

class VariantProductService
{
//   public function store($request)
//     {
//         $request->validate([
//             'name'            => 'required|string|max:255',
//             'category_id'     => 'required',
//             'unit'            => 'required',
//             'product_type'    => 'required',
//             'buy_price'       => 'required|numeric',
//             'sell_price'      => 'required|numeric',
//             'description'     => 'nullable|string',
//             'image'           => 'nullable|image|mimes:jpg,jpeg,png,webp',
//             'stock_quantity'  => 'nullable|numeric',

//             'variant_id'              => 'nullable|array',
//             'variant_value_id'        => 'nullable|array',
//             'variant_value_id.*'      => 'nullable|array',
        
//         ]);

//         DB::beginTransaction();

//         try {

//             $variantData = [];

//             // VARIANT BUILD
//             if ($request->filled('variant_id')) {

//                 foreach ($request->variant_id as $index => $variantId) {
//                     if (!empty($request->variant_value_id[$index])) {
//                         foreach ($request->variant_value_id[$index] as $valueId) {
//                             $variantData[] = [
//                                 'variant_id'       => $variantId,
//                                 'variant_value_id' => $valueId,
//                                 'stock'            => $request->stock[$index][$valueId] ?? 0,
//                             ];
//                         }
//                     }
//                 }
//             }

//             // IMAGE UPLOAD
//             $imageName = null;

//             if ($request->hasFile('image')) {
//                 $image = $request->file('image');
//                 $imageName = time() . '.' . $image->getClientOriginalExtension();
//                 $image->move(public_path('upload/products'), $imageName);
//             }

//             // CREATE PRODUCT
//             $product = ProductVarient::create([
//                 'name'           => $request->name,
//                 'category_id'    => $request->category_id,
//                 'unit'           => $request->unit,
//                 'product_type'   => $request->product_type,

//                 // store JSON safely
//                 'variant_data'   => $variantData,

//                 'buy_price'      => $request->buy_price,
//                 'sell_price'     => $request->sell_price,

//                 'stock_quantity' => $request->product_type === 'single'
//                                     ? $request->stock_quantity
//                                     : 0,

//                 'description'    => $request->description,
//                 'image'          => $imageName,
//             ]);

//             DB::commit();

//             return redirect()->back()->with([
//                 'message'    => 'Product Created Successfully',
//                 'alert-type' => 'success'
//             ]);

//         } catch (\Exception $e) {

//             DB::rollBack();

//             return redirect()->back()->with([
//                 'message'    => $e->getMessage(),
//                 'alert-type' => 'error'
//             ]);
//         }
//     }

    public function store($request)
    {
        $request->validate([
            'name'         => 'required|string|max:255',
            'category_id'  => 'required|integer',
            'unit'         => 'nullable|string',
            'product_type' => 'required|in:single,variant',
            'buy_price'    => 'nullable|numeric',
            'sell_price'   => 'nullable|numeric',
            'description'  => 'nullable|string',
            'image'        => 'nullable|image',

            // variant validation
            'variant_data'              => 'nullable|array',
            'variant_data.*.variant'    => 'required_with:variant_data|string',
            'variant_data.*.values'     => 'required_with:variant_data|array',
        ]);

        // Create Product
        $product = new ProductVarient();

        $product->name         = $request->name;
        $product->category_id  = $request->category_id;
        $product->unit         = $request->unit;
        $product->product_type = $request->product_type;
        $product->buy_price    = $request->buy_price;
        $product->sell_price   = $request->sell_price;
        $product->description  = $request->description;

        // Image upload
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = time() . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('uploads/products'), $imageName);
            $product->image = 'uploads/products/' . $imageName;
        }

        /**
         * IMPORTANT:
         * Store entire variant structure as JSON
         */
        $product->variant_data = $request->product_type === 'variant'
            ? json_encode($request->variant_data)
            : null;

        /**
         * Optional: total stock calculation
         */
        if ($request->product_type === 'single') {
            $product->stock_quantity = $request->stock_quantity ?? 0;
        } else {
            $totalStock = 0;

            if ($request->variant_data) {
                foreach ($request->variant_data as $variant) {
                    foreach ($variant['values'] as $value) {
                        $totalStock += $value['stock'] ?? 0;
                    }
                }
            }

            $product->stock_quantity = $totalStock;
        }

        $product->save();

        return response()->json([
            'success' => true,
            'message' => 'Product stored successfully',
            'data'    => $product
        ]);
    }
}