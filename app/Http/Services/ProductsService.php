<?php

use App\Models\Product;

class ProductsService {

  public static function createProduct(array $data){

    $product = Product::create([
      "name" => $data["product_name"],
      "price" => $data["price"],
      "image_path" => $data["image_url"],
      "description" => $data["description"],
    ]);

    return $product;
  }

}