
@extends('common.main')

@section('content')
<link href="https://cdn.jsdelivr.net/npm/quill@2.0.3/dist/quill.snow.css" rel="stylesheet">
<div class="container">
    <h2>Blog Management</h2>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="container mt-4">

        <!-- Tab Navigation -->
        <ul class="nav nav-tabs" id="myTab" role="tablist">

            <li class="nav-item" role="presentation">
                <button class="nav-link"
                    id="home-tab"
                    data-bs-toggle="tab"
                    data-bs-target="#home-tab-pane"
                    type="button"
                    role="tab"
                    aria-controls="home-tab-pane"
                    aria-selected="false">
                    Users
                </button>
            </li>

            <li class="nav-item" role="presentation">
                <button class="nav-link active"
                    id="profile-tab"
                    data-bs-toggle="tab"
                    data-bs-target="#profile-tab-pane"
                    type="button"
                    role="tab"
                    aria-controls="profile-tab-pane"
                    aria-selected="true">
                    Blogs
                </button>
            </li>

            <li class="nav-item" role="presentation">
                <button class="nav-link"
                    id="contact-tab"
                    data-bs-toggle="tab"
                    data-bs-target="#contact-tab-pane"
                    type="button"
                    role="tab"
                    aria-controls="contact-tab-pane"
                    aria-selected="false">
                    New Blog
                </button>
            </li>

            <li class="nav-item">
                <a class="nav-link" href="{{ route('trash.index') }}">Trash</a>
            </li>

        </ul>

        <!-- Tab Content -->
        <div class="tab-content" id="myTabContent">

            <!-- USERS TAB -->
            <div class="tab-pane fade p-3"
                id="home-tab-pane"
                role="tabpanel"
                aria-labelledby="home-tab">

                <!-- User Form -->
                <form method="POST" action="{{ route('blog.user.store') }}">
                    @csrf

                    <div class="row g-3 align-items-end">

                        <div class="col-md-5">
                            <label for="name" class="form-label">Name</label>
                            <input type="text"
                                class="form-control @error('name') is-invalid @enderror"
                                id="name"
                                name="name"
                                value="{{ old('name') }}"
                                maxlength="255"
                                required>

                            @error('name')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-5">
                            <label for="email" class="form-label">Email</label>
                            <input type="email"
                                class="form-control @error('email') is-invalid @enderror"
                                id="email"
                                name="email"
                                placeholder="Enter email"
                                value="{{ old('email') }}"
                                required>

                            @error('email')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-5">
                            <label for="statuses" class="form-label">Status</label>
                            <select class="form-control" id="statuses" name="statuses">
                                <option value="" {{ old('statuses') == '' ? 'selected' : '' }}>No status</option>
                                <option value="active" {{ old('statuses') == 'active' ? 'selected' : '' }}>Active</option>
                                <option value="inactive" {{ old('statuses') == 'inactive' ? 'selected' : '' }}>Inactive</option>
                            </select>

                            @error('statuses')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-2">
                            <button class="btn-solid theme-primary w-100" type="submit">
                                Save User
                            </button>
                        </div>

                    </div>
                </form>

                <!-- Users Table -->
                <form method="GET" action="{{ route('blog.index') }}" class="mt-3">
                    <div class="input-group mb-3">
                        <input type="text"
                            class="form-control"
                            name="q"
                            placeholder="Search users by name or email"
                            value="{{ request('q') }}">

                        <select class="form-select" name="statuses">
                            <option value="">All Statuses</option>
                            <option value="active" {{ request('statuses') == 'active' ? 'selected' : '' }}>Active</option>
                            <option value="inactive" {{ request('statuses') == 'inactive' ? 'selected' : '' }}>Inactive</option>
                        </select>

                        <button class="btn btn-outline-secondary" type="submit">Filter</button>
                        <a href="{{ route('blog.index') }}" class="btn btn-outline-secondary">Reset</a>
                    </div>
                </form>

                <table class="table mt-4">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Status</th>
                            <th>Blogs</th>
                            <th>Actions</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($users as $user)
                            <tr>
                                <td>{{ $user->name }}</td>
                                <td>{{ $user->email }}</td>
                                <td>{{ $user->statuses }}</td>
                                <td>{{ $user->blogs_count }} blogs</td>
                                <td>
                                    <a href="{{ route('user.edits', $user->id) }}">Edit</a>

                                    <a href="#" class="text-danger"
                                        data-bs-toggle="modal"
                                        data-bs-target="#deleteDialog"
                                        data-action="{{ route('user.destroy', $user->id) }}"
                                        data-title="Delete user?"
                                        data-message="{{ $user->name }} will be moved to Trash. It can be restored.">
                                        Delete
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5">No users found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

                {{ $users->links() }}

            </div>


            <!-- BLOGS TAB -->
            <div class="tab-pane fade show active p-3"
                id="profile-tab-pane"
                role="tabpanel"
                aria-labelledby="profile-tab"
                tabindex="0">

                <h3>Blogs</h3>

                
            <form method="GET" action="{{ route('blog.index') }}" class="mt-3">
            @if (request('tag_id'))
                <input type="hidden" name="tag_id" value="{{ request('tag_id') }}">
            @endif
                <div class="row g-2 align-items-end">

                    <div class="col-md-4">
                        <label for="w" class="form-label">Search Blog</label>
                        <input type="text"
                            class="form-control"
                            id="w"
                            name="w"
                            placeholder="Search by blog title"
                            value="{{ request('w') }}">
                    </div>

                    <div class="col-md-3">
                        <label for="category_id" class="form-label">Category</label>
                        <select class="form-select"
                            id="category_id"
                            name="category_id">

                            <option value="">All Categories</option>

                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}"
                                    {{ request('category_id') == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-3">
                        <label for="user_id" class="form-label">Author</label>
                        <select name="user_id" id="user_id" class="form-select">

                            <option value="">All Authors</option>

                            @foreach ($authors as $author)
                                <option value="{{ $author->id }}"
                                    {{ request('user_id') == $author->id ? 'selected' : '' }}>
                                    {{ $author->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <input type="hidden" name="tab" value="blogs">

                    <div class="col-md-2">
                        <button class="btn btn-outline-secondary" type="submit">
                            Filter
                        </button>

                        <a href="{{ route('blog.index') }}"
                            class="btn btn-outline-secondary">
                            Reset
                        </a>
                    </div>

                </div>
            </form>


                <div class="row g-3">

                    @forelse ($blogs as $blog)

                        <div class="col-md-4">
                            <div class="card h-100">
                                <div class="card-body">

                                    <h4 class="card-title">

                                        @if ($blog->category)
                                            <div class="mb-2">
                                                <span class="badge rounded-pill bg-primary">
                                                    {{ $blog->category->name }}
                                                </span>
                                            </div>
                                        @endif

                                        <a href="{{ route('blog.show', $blog->id) }}"
                                            class="stretched-link text-decoration-none text-dark">
                                            {{ $blog->title }}
                                        </a>

                                    </h4>

                                    <p class="card-subtitle fg-3">
                                        By: {{ $blog->user?->name }}
                                    </p>

                                    <p class="text-muted">
                                        Date: {{ $blog->created_at->format('M d, Y') }}
                                    </p>

                                    <p class="card-subtitle fg-3">
                                        {{ Str::limit($blog->description, 90) }}
                                    </p>

                                    <p class="card-text">
                                        {{ Str::limit(strip_tags($blog->body), 90) }}
                                    </p>

                                    <div class="card-footer text-end position-relative"
                                        style="text-align: right; z-index: 2;">

                                        <a href="{{ route('blog.edit', $blog->id) }}">Edit</a>

                                        <a href="#" class="text-danger"
                                            data-bs-toggle="modal"
                                            data-bs-target="#deleteDialog"
                                            data-action="{{ route('blog.destroy', $blog->id) }}"
                                            data-title="Delete blog?"
                                            data-message="{{ $blog->title }} will be moved to Trash. It can be restored.">
                                            Delete
                                        </a>

                                    </div>

                                </div>
                            </div>
                        </div>

                    @empty
                        <p>No blogs found.</p>
                    @endforelse

                </div>

                <div class="mt-3">
                    {{ $blogs->links() }}
                </div>

            </div>


            <!-- NEW BLOG TAB -->
            <div class="tab-pane fade p-3"
                id="contact-tab-pane"
                role="tabpanel"
                aria-labelledby="contact-tab"
                tabindex="0">

                <h4>Create Blog</h4>

                <form method="POST" action="{{ route('blog.store') }}">
                    @csrf

                    <div class="col-md-3">
                        <label for="user_id" class="form-label">Author</label>

                        <select class="form-control" id="user_id" name="user_id" required>
                            <option value="" selected disabled>Choose an Author</option>

                            @foreach ($users as $user)
                                <option value="{{ $user->id }}">{{ $user->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-5">
                        <label for="title" class="form-label">Title</label>

                        <div class="input-group has-validation">
                            <input type="text"
                                class="form-control"
                                id="title"
                                name="title"
                                aria-describedby="inputGroupPrepend"
                                required>
                        </div>

                        <h6>Choose a Category</h6>

                        <div class="col-md-5">
                            <select class="form-control"
                                id="category_id"
                                name="category_id"
                                required>

                                <option value="" disabled selected>Select a Category</option>

                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}">
                                        {{ $category->name }}
                                    </option>
                                @endforeach

                            </select>
                        </div>

                        <div class="form-field">
                            <label for="description" class="form-label">Description</label>
                            <textarea class="form-control"
                                id="description"
                                name="description"
                                placeholder="Enter blog description..."></textarea>
                        </div>

                        <div class="form-field">
                            <h6>Tags:</h6>

                            @foreach ($tags as $tag)
                                <input type="checkbox"
                                    id="tag{{ $tag->id }}"
                                    class="check"
                                    name="tags[]"
                                    value="{{ $tag->id }}" />

                                <label for="tag{{ $tag->id }}">{{ $tag->name }}</label>
                            @endforeach
                        </div>

                        
                        <div class="form-field mb-3">
                            <label class="form-label">Body</label>

                            <div id="createToolbar">
                                <button type="button" class="ql-bold"></button>
                                <button type="button" class="ql-italic"></button>
                                <button type="button" class="ql-strike"></button>
                                <button type="button" class="ql-link"></button>

                                <select class="ql-header">
                                    <option value="1"></option>
                                    <option value="2"></option>
                                    <option selected></option>
                                </select>

                                <button type="button" class="ql-blockquote"></button>
                                <button type="button" class="ql-list" value="bullet"></button>
                                <button type="button" class="ql-list" value="ordered"></button>
                                <button type="button" id="createUndo">Undo</button>
                                <button type="button" id="createRedo">Redo</button>
                            </div>

                            <div id="createEditor" style="height: 300px;"></div>

                            <input type="hidden" name="body" id="createBody">

                            @error('body')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>


                        <div class="col-md-2">
                            <button class="btn-solid theme-primary w-100" type="submit">
                                Publish Blog
                            </button>
                        </div>

                    </div>
                </form>

            </div>

        </div>

    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        if (new URLSearchParams(window.location.search).get('tab') === 'blogs') {
            document.querySelector('#profile-tab').click();
        }
    });
</script>

<script src="https://cdn.jsdelivr.net/npm/quill@2.0.3/dist/quill.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const quill = new Quill('#createEditor', {
        theme: 'snow',
        modules: {
            toolbar: '#createToolbar',
            history: {
                delay: 1000,
                maxStack: 100,
                userOnly: true
            }
        }
    });

    const bodyField = document.getElementById('createBody');
    const form = document.querySelector(
        '#contact-tab-pane form'
    );

    function syncBody() {
        bodyField.value = quill.root.innerHTML;
    }

    quill.on('text-change', syncBody);

    document.getElementById('createUndo').addEventListener('click', function () {
        quill.history.undo();
    });

    document.getElementById('createRedo').addEventListener('click', function () {
        quill.history.redo();
    });

    form.addEventListener('submit', function () {
        syncBody();
    });

});
</script>

@endsection
