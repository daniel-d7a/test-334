@extends("layouts.app")

@section("title", "home")

@section("header", "Home Page")

@section("main")

    <main class="container py-4">
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            Post created successfully!
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>

        <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
            <div>
                <h1 class="h3 mb-1">Latest Posts</h1>
                <p class="text-muted mb-0">6 posts published</p>
            </div>
            <a href="add_post.html" class="btn btn-primary">
                <i class="bi bi-plus-circle"></i> New Post
            </a>
        </div>

        <div class="row g-4">
            @forelse ($posts as $p)
                <x-card :title="$p['title']" :description="$p['description']"></x-card>
            @empty
                <p>no posts</p>
            @endforelse
        </div>
    </main>
@endsection