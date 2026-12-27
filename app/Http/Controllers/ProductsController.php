<?php

namespace App\Http\Controllers;

use App\Events\ProductCreatedEvent;
use App\Http\Requests\CreateProductRequest;
use App\Jobs\LogProduct;
use App\Mail\ProductCreated;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;

class ProductsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $products = Product::query()
            ->with("user", "categories")
            ->orderByDesc("original_price")
            ->paginate(5);

        // dd($products);

        // $products = Auth::user()->products()->orderBy("price")->get();
        // $products = Auth::user()->products;

        // dd($products);

        // return view("home", ["hamada" => $all_products]);
        return view("home", compact("products"));
        // return $products;
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Category::all();

        return view("product-create", compact("categories"));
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
            "price" => $data["price"],
            "image_path" => $image_url,
            "description" => $data["description"],
        ]);

        $product->categories()->attach($data['categories']);

        // ProductCreatedEvent::dispatch($product);

        session()->flash("success", "product created successfully");

        return redirect("/products");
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

        // dd($product->categories);
        $categories = Category::all();

        return view("product-edit", compact("product", 'categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(CreateProductRequest $request, Product $product)
    {
        $data = $request->validated();

        // $data = $request->validate([
        //     "product_name" => "string|min:2|max:255|required",
        //     "price" => ["numeric", "min:1", "required"],
        //     "image_url" => ["nullable", "string", "url"],
        //     "description" => ["string", "max:1000", "required"]
        // ]);

        $product->update([
            "name" => $data["product_name"],
            "price" => $data["price"],
            "image_path" => $data["image_url"],
            "description" => $data["description"],
        ]);

        $product->categories()->sync($data['categories']);


        return redirect("/products")->with("success", "product updated successfully");
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Product $product)
    {

        $product->categories()->detach();

        $image = str($product->image_path)->substr(str($product->image_path)->position("posts"));

        if (!empty($product->image_path)) {
            if (Storage::disk("public")->exists($image)) {
                Storage::disk("public")->delete($image);
            }
        }

        $product->delete();

        return redirect("/products")->with("success", "product deleted successfully");
    }
}
