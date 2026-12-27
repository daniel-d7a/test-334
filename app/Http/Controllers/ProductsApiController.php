<?php

namespace App\Http\Controllers;

use App\ApiResponse;
use App\Http\Requests\CreateProductRequest;
use App\Http\Resources\ProductResource;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ProductsApiController extends Controller
{

    use ApiResponse;

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $products = Product::query()
            ->with("user", "categories")
            ->orderByDesc("original_price")
            ->paginate(5)
            ->toResourceCollection();

        return $this->responseSuccess($products);
        // return $this->responseSuccess(ProductResource::collection($products));
        // return response()->json([
        //     "data" => $products,
        //     "errors" => null,
        //     "message" => "product fetched successfully"
        // ], 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(CreateProductRequest $request)
    {
        $data = $request->validated();


        $image = $request->file("image_url");
        if (isset($image)) {
            $image_url = Storage::disk("public")->putFile("posts", $image);
        }

        $product = Auth::user()->products()->create([
            "name" => $data["product_name"],
            "original_price" => $data["price"],
            "image_path" => $image_url,
            "description" => $data["description"],
        ]);

        $product->categories()->attach($data['categories']);

        return $this->responseSuccess(new ProductResource($product));
    }

    /**
     * Display the specified resource.
     */
    public function show(Product $product)
    {
        return $this->responseSuccess(new ProductResource($product));

        // return response()->json([
        //     "data" => $product,
        //     "errors" => null,
        //     "message"=> "product fetched successfully"
        // ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Product $product)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Product $product)
    {
        //
    }
}
