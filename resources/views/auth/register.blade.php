@extends("layouts.auth")


@section("main-content")

  <div class="row">
    <div class="col-lg-8 mx-auto">

      <form action="/auth/register" method="post" class="border rounded p-4 shadow-sm bg-white">
        <div class="mb-3">
          <label for="email" class="form-label fw-bold">Email</label>
          <input type="email" id="email" name="email" class="form-control border border-success"
            placeholder="test@gmail.com">
          @error('email')
            <div class="text-red-500 text-sm">{{ $message }}</div>
          @enderror
        </div>
        <div class="mb-3">
          <label for="name" class="form-label fw-bold">name</label>
          <input type="text" id="name" name="name" class="form-control border border-success"
            placeholder="test@gmail.com">
          @error('name')
            <div class="text-red-500 text-sm">{{ $message }}</div>
          @enderror
        </div>

        <div class="col-md-8 mb-3">
          <label for="password" class="form-label fw-bold">Password</label>
          <input type="password" id="password" name="password" class="form-control border border-success">
          @error('password')
            <div class="text-red-500 text-sm">{{ $message }}</div>
          @enderror
        </div>
        <div class="col-md-8 mb-3">
          <label for="password_confirmation" class="form-label fw-bold">Password confirmation</label>
          <input type="password_confirmation" id="password_confirmation" name="password_confirmation"
            class="form-control border border-success">
          @error('password_confirmation')
            <div class="text-red-500 text-sm">{{ $message }}</div>
          @enderror
        </div>

        <div class="d-flex gap-2">
          <button class="btn btn-primary px-4" type="submit">register</button>
          <a href="/auth/login" class="btn btn-outline-secondary">login</a>
        </div>
      </form>
    </div>
  </div>
@endsection