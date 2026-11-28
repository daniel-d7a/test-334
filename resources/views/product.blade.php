@extends("layouts.app")

@section("main-content")

  <section class="py-5">
    <div class="container px-4 px-lg-5 my-5">
      <div class="row gx-4 gx-lg-5 align-items-center">
        <div class="col-md-6">
          <div class="card shadow-sm">
            <img class="card-img-top mb-5 mb-md-0" src="{{ $product['image_path'] }}" alt="Product image" />
          </div>
        </div>
        <div class="col-md-6">
          <h1 class="display-5 fw-bolder">Shop</h1>
          <div class="fs-5 mb-3">
            <span class="ms-2">{{ $product['name'] }}</span>
          </div>
          <p class="lead">{{ $product['price'] }}</p>

          <p class="lead">{{ $product['description'] }}</p>

          <div class="d-flex mb-4">
            <input class="form-control text-center me-3" id="inputQuantity" type="num" value="1"
              style="max-width: 5rem" />
            <a href="./handlers/cart/add.php?id=" class="btn btn-outline-dark flex-shrink-0">
              <i class="bi-cart-fill me-1"></i>
              Add to cart
            </a>
          </div>

          <div class="d-flex gap-2">
            <button class="btn btn-dark" type="button">Buy Now</button>
            <button class="btn btn-outline-secondary" type="button">Save for Later</button>
          </div>
        </div>
      </div>
    </div>
  </section>

  <section class="py-5">
    <div class="container px-4 px-lg-5 mt-5">
      <h2 class="fw-bolder mb-4">Related products</h2>
      <div class="row gx-4 gx-lg-5 row-cols-2 row-cols-md-3 row-cols-xl-4 justify-content-center">
        @foreach ($related_products as $p)
          <div class="col mb-5">
            <div class="card h-100">
              <img class="card-img-top" src="{{ $p['image_path'] }}" alt="..." />
              <div class="card-body p-4">
                <div class="text-center">
                  <h5 class="fw-bolder">{{ $p['name'] }}</h5>
                  ${{ $p['price'] }}
                </div>
              </div>
              <div class="card-footer p-4 pt-0 border-top-0 bg-transparent">
                <div class="text-center"><a class="btn btn-outline-dark mt-auto" href="product.php">View item</a></div>
              </div>
            </div>
          </div>

        @endforeach

      </div>
    </div>
  </section>

@endsection