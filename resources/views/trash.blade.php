@extends('common.main')

@section('content')
<div class="container">
  <h3>Trash</h3>

  @if (session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
      {{ session('success') }}
      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
  @endif

  <h5 class="mt-4">Users</h5>
  @forelse ($users as $user)
    <div class="d-flex justify-content-between border-bottom py-2">
      <span>{{ $user->name }} · deleted {{ $user->deleted_at->diffForHumans() }}</span>
      <span class="d-flex gap-3">
        <form method="POST" action="{{ route('trash.users.restore', $user->id) }}">
          @csrf
          @method('PATCH')
          <button class="btn btn-link text-success p-0">Restore</button>
        </form>
        <a href="#" class="text-danger"
           data-bs-toggle="modal"
           data-bs-target="#deleteDialog"
           data-action="{{ route('trash.users.force', $user->id) }}"
           data-title="Delete user forever?"
           data-message="{{ $user->name }} will be permanently removed and cannot be undone. Their blogs and comments will be removed too."
           data-label="Delete forever">Delete forever</a>
      </span>
    </div>
  @empty
    <p class="text-muted">No deleted users.</p>
  @endforelse

  <h5 class="mt-4">Blogs</h5>
  @forelse ($blogs as $blog)
    <div class="d-flex justify-content-between border-bottom py-2">
      <span>{{ $blog->title }} · by {{ $blog->user?->name }} · deleted {{ $blog->deleted_at->diffForHumans() }}</span>
      <span class="d-flex gap-3">
        <form method="POST" action="{{ route('trash.blogs.restore', $blog->id) }}">
          @csrf
          @method('PATCH')
          <button class="btn btn-link text-success p-0">Restore</button>
        </form>
        <a href="#" class="text-danger"
           data-bs-toggle="modal"
           data-bs-target="#deleteDialog"
           data-action="{{ route('trash.blogs.force', $blog->id) }}"
           data-title="Delete blog forever?"
           data-message="{{ $blog->title }} will be permanently removed and cannot be undone."
           data-label="Delete forever">Delete forever</a>
      </span>
    </div>
  @empty
    <p class="text-muted">No deleted blogs.</p>
  @endforelse
</div>

<a href="{{ route('blog.index') }}"
       class="btn btn-secondary mt-3">
        Back to Blogs
    </a>
@endsection