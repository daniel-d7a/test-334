@extends("layouts.app")

@section("main-content")

  @session("success")
    <p class="mx-auto text-2xl">{{ $value }}</p>
  @endsession

  @session("error")
    <p>{{ $value }}</p>
  @endsession


  <section class=" py-5">
    <div class="container px-4 px-lg-5 mt-5">
      <div class="row gx-4 gx-lg-5 row-cols-2 row-cols-md-3 row-cols-xl-4 justify-content-center">
        @foreach ($products as $p)
          <div class="col mb-5">
            <div class="card h-100">
              <!-- Product image-->
              <span>{{asset("storage/" . $p['image_path'])}}</span>
              <img class="card-img-top" src="{{ $p['image_path']}}" alt="..." />
              <!-- Product details-->
              <div class="card-body p-4">
                <div class="text-center">
                  <!-- Product name-->
                  <h5 class="fw-bolder">{{$p['name']}}</h5>
                  <h5 class="fw-bolder">sold by {{isset($p['user']) ? $p['user']['name'] : "unknown"}}</h5>
                  <!-- Product price-->
                  {{$p['price']}} USD
                </div>
                <div>
                  @forelse($p->categories as $c)
                    <span>{{ $c->name }}</span>
                  @empty
                    <span> no cactegories</span>
                  @endforelse
                </div>
              </div>
              <!-- Product actions-->
              <div class="card-footer p-4 pt-0 border-top-0 bg-transparent d-flex gap-2">
                <div class="text-center"><a class="btn btn-outline-dark mt-auto" href="/products/{{ $p['id'] }}">View
                    options</a></div>
                <div class="text-center"><a class="btn btn-outline-dark mt-auto" href="/products/{{ $p['id'] }}/edit">update
                    product</a></div>
                <div class=" text-center">
                  <form method="post" action="/products/{{$p['id']}}">
                    @method('DELETE')
                    <button class="btn btn-danger mt-auto">
                      Delete
                    </button>
                  </form>
                </div>
              </div>
            </div>
          </div>
        @endforeach
      </div>
    </div>
  </section>
@endsection