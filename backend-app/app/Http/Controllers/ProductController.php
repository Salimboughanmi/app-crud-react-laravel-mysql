<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Storage; //pour le storage
use Illuminate\Support\Carbon;
use App\Models\Product;
use Illuminate\Http\Request;
use Stringable;

class ProductController extends Controller
{
    public function index()
    {
        return Product::select('id', 'title', 'description', 'image')->get();
    }


    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required ',
            'description' => 'required',
            'image' => 'required |image'
        ]);
        $imageName = Str::random() . '.' . $request->image->getClientOriginalExtension();
        Storage::disk('public')->putFileAs('product/image', $request->image, $imageName);
        Product::create($request->post() + ['image' => $request->image]);
        return response()->json([
            "message" => 'item added seccessfully'
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(Product $product)
    {
        return response()->json([
            'Product' => $product
        ]);
    }

    public function update(Request $request, Product $product)
    {
        $request->validate([
            'title' => 'required ',
            'description' => 'required',
            'image' => 'required |image'
        ]);
        $product->fill($request->post())->update();

        if ($request->hasFile('image')) {
            if ($product->image) {
                $exist = Storage::disk('public')->exists('product/image/{$product->image}');
                if ($exist) {
                    $exist = Storage::disk('public')->delete('product/image/{$product->image}');
                }
            }
            $imageName = Str::random() . '.' . $request->image->getClientOriginalExtension();
            Storage::disk('public')->putFileAs('product/image', $request->image, $imageName);
            $product->image = $imageName;
            $product->save();
        }

        return response()->json([
            "message" => 'item updated seccessfully'
        ]);
    }



    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Product $product)
    {
        if ($product->image) {
            $exist = Storage::disk('public')->exists('product/image/{$request->image}');
            if ($exist) {
                $exist = Storage::disk('public')->delete('product/image/{$request->image}');
            }
        }
        $product->delete();
        return response()->json([
            'message' => "deleted"
        ]);
    }
}


//php artisan storage:link
