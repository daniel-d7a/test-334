@extends("layouts.app")

@section("title", "create")

@section("header", "Create Page")

@section('main')

    <main class="container py-4">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <h1 class="h3 mb-4"><i class="bi bi-plus-circle"></i> New Post</h1>

                <div class="card shadow-sm border-0">
                    <div class="card-body p-4">
                        <form action="add_post.html" method="post" enctype="multipart/form-data" novalidate
                            onsubmit="return false;">
                            <div class="mb-3">
                                <label for="title" class="form-label">Title</label>
                                <input type="text" name="title" id="title" class="form-control" value="" maxlength="200"
                                    required autofocus>
                            </div>
                            <div class="mb-3">
                                <label for="content" class="form-label">Content</label>
                                <textarea name="content" id="content" class="form-control" rows="10" required></textarea>
                            </div>
                            <div class="mb-4">
                                <label for="image" class="form-label">Image (optional)</label>
                                <input type="file" name="image" id="image" class="form-control"
                                    accept="image/jpeg,image/png,image/gif,image/webp">
                                <div class="form-text">JPG, PNG, GIF or WEBP. Maximum 2 MB.</div>
                            </div>
                            <div class="d-flex gap-2">
                                <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg"></i> Publish
                                    Post</button>
                                <a href="index.html" class="btn btn-outline-secondary">Cancel</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </main>
@endsection