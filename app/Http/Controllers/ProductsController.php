<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $hamada = Product::query()
            ->orderByDesc("price")
            ->get();              

        // return view("home", ["hamada" => $all_products]);
        return view("home", compact("hamada"));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view("product-create");
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            "product_name" => "string|min:2|max:255|required",
            "price" => ["numeric", "min:1", "required"],
            "image_url" => ["nullable", "string", "url"],
            "description" => ["string", "max:1000", "required"]
        ]);


        // [
        //     "product_name" => "test car",
        //     "price" => "11",
        //     "image_url" => null,
        //     "description" => "asdfasdfasdfasdf"
        // ];
        Product::create([
            "name" => $data["product_name"],
            "price" => $data["price"],
            "image_path" => $data["image_url"],
            "description" => $data["description"],
        ]);

        session()->flash("success", "product created successfully");

        return redirect("/products");
        // return redirect("/products")->with("success", "product created successfully");
    }

    /**
     * Display the specified resource.
     */
    public function show(Product $product)
    {
        $related_products = Product::inRandomOrder()->limit(4)->get();

        // dd($product);

        // $product = Product::find($id);

        return view("product", compact("related_products", "product"));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Product $product)
    {
        return view("product-edit", compact("product"));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Product $product)
    {
        $data = $request->validate([
            "product_name" => "string|min:2|max:255|required",
            "price" => ["numeric", "min:1", "required"],
            "image_url" => ["nullable", "string", "url"],
            "description" => ["string", "max:1000", "required"]
        ]);

        $product->update([
            "name" => $data["product_name"],
            "price" => $data["price"],
            "image_path" => $data["image_url"],
            "description" => $data["description"],
        ]);

        return redirect("/products")->with("success", "product updated successfully");
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Product $product)
    {
        $product->delete();
        return redirect("/products")->with("success", "product deleted successfully");
    }
}
