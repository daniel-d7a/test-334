@extends("layouts.app")


@section("main-content")
  <div class="row">
    <div class="col-lg-8 mx-auto">
      <form method="POST" action="/products/{{ $product['id'] }}" class="border rounded p-4 shadow-sm bg-white">
        @method("PUT")

        <div class="mb-3">
          <label for="product_name" class="form-label fw-bold">Product Name</label>
          <input value="{{ old("product_name") ?? $product['name'] }}" type="text" id="product_name" name="product_name"
            class="form-control border border-success" placeholder="Enter product name">
          @error('product_name')
            <div class="text-red-500 text-sm">{{ $message }}</div>
          @enderror
        </div>

        <div class="mb-3">
          <label for="categories[]" class="form-label fw-bold">Categories</label>
          <select multiple id="categories[]" name="categories[]" class="form-select border border-success">
            @foreach ($categories as $c)
              <option @selected($product->categories->pluck('id')->contains($c->id)) value="{{ $c->id }}">
                {{ $c->name }}
              </option>
            @endforeach
          </select>
          @error('product_name')
            <div class="text-red-500 text-sm">{{ $message }}</div>
          @enderror
        </div>

        <div>
          @foreach ($categories->pluck('id')->toArray() as $c)
            <span>{{ $c }}</span>
          @endforeach
        </div>
        <div>
          @foreach ($product->categories->pluck('id')->toArray() as $c)
            <span>{{ $c }}</span>
          @endforeach
        </div>

        <div class="row">
          <div class="col-md-6 mb-3">
            <label for="price" class="form-label fw-bold">Price</label>
            <input value="{{  old("price") ?? $product['price'] }}" type="number" id="price" name="price"
              class="form-control border border-success" step="0.01" placeholder="0.00">
            @error('price')
              <div class="text-red-500 text-sm">{{ $message }}</div>
            @enderror
          </div>

          <div class="mb-3">
            <label for="image_url" class="form-label fw-bold">Image URL</label>
            <input value="{{  old("image_url") ?? $product['image_path'] }}" type="url" id="image_url" name="image_url"
              class="form-control border border-success" placeholder="https://example.com/product.jpg">
            @error('image_url')
              <div class="text-red-500 text-sm">{{ $message }}</div>
            @enderror
          </div>

          <div class="mb-3">
            <label for="description" class="form-label fw-bold">Description</label>
            <textarea required id="description" name="description" rows="5" class="form-control border border-success"
              placeholder="Write a short product description...">
                                        {{ old("description") ?? $product['description']  }}
                                      </textarea>
            @error('description')
              <div class="text-red-500 text-sm">{{ $message }}</div>
            @enderror

          </div>

          <div class="d-flex gap-2">
            <button class="btn btn-primary px-4" type="submit">Update Product</button>
            <a href="/products" class="btn btn-outline-secondary">Cancel</a>
          </div>
      </form>
    </div>
  </div>
@endsection