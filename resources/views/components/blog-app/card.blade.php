@props(['title', 'description'])

<div class="col-md-6 col-lg-4">
  <div class="card h-100 shadow-sm post-card">
    <a href="post.html">
      <img src="https://dummyimage.com/450x300/495057/ffffff.png&text=Welcome" class="card-img-top post-thumb"
        alt="Welcome to the Blog">
    </a>
    <div class="card-body d-flex flex-column">
      <h5 class="card-title">
        <a href="post.html" class="text-decoration-none text-dark">{{ $title }}</a>
      </h5>
      <p class="card-text text-muted flex-grow-1">{{ $description }}</p>
      <div class="d-flex justify-content-between align-items-center mt-2">
        <small class="text-muted">
          <i class="bi bi-person"></i> Admin
          &middot; <i class="bi bi-calendar"></i> Jan 5, 2026
        </small>
      </div>
    </div>
    <div class="card-footer bg-white d-flex gap-2">
      <a href="edit_post.html" class="btn btn-sm btn-outline-primary">
        <i class="bi bi-pencil"></i> Edit
      </a>
      <form action="index.html" method="post" class="ms-auto" onsubmit="return false;">
        <button type="submit" class="btn btn-sm btn-outline-danger">
          <i class="bi bi-trash"></i> Delete
        </button>
      </form>
    </div>
  </div>
</div>