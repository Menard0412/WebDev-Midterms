
@extends('common.main')

@section('content')
<link href="https://cdn.jsdelivr.net/npm/quill@2.0.3/dist/quill.snow.css" rel="stylesheet">
<div class="container mt-4">

    <h2>Edit Blog</h2>

    <form id="editBlogForm" action="{{ route('blog.update', $blogs->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="user_id" class="form-label">Author</label>

            <select class="form-control" id="user_id" name="user_id" required>
                @foreach ($users as $user)
                    <option value="{{ $user->id }}"
                        {{ old('user_id', $blogs->user_id) == $user->id ? 'selected' : '' }}>
                        {{ $user->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label for="category_id" class="form-label">Category</label>

            <select class="form-control" id="category_id" name="category_id">
                <option value="">No category</option>

                @foreach ($categories as $category)
                    <option value="{{ $category->id }}"
                        {{ old('category_id', $blogs->category_id) == $category->id ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label for="title" class="form-label">Title</label>

            <input type="text"
                class="form-control @error('title') is-invalid @enderror"
                id="title"
                name="title"
                value="{{ old('title', $blogs->title) }}"
                maxlength="255"
                required>

            @error('title')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="description" class="form-label">Description</label>

            <textarea class="form-control @error('description') is-invalid @enderror"
                id="description"
                name="description"
                maxlength="255"
                rows="2">{{ old('description', $blogs->description) }}</textarea>

            @error('description')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>
                

        <div class="form-field mb-3">
    <h6>Tags:</h6>

    @foreach ($tags as $tag)
        <div class="form-check">
            <input type="checkbox"
                id="tag{{ $tag->id }}"
                class="form-check-input"
                name="tags[]"
                value="{{ $tag->id }}"
                {{ in_array($tag->id, old('tags', $blogs->tags->pluck('id')->toArray())) ? 'checked' : '' }}>

            <label class="form-check-label" for="tag{{ $tag->id }}">
                {{ $tag->name }}
            </label>
        </div>
            @endforeach

            @error('tags')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Body</label>

            <div id="toolbar">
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

                <button type="button" id="undo">Undo</button>
                <button type="button" id="redo">Redo</button>
            </div>

            <div id="editor" style="height: 300px;"></div>

            <input type="hidden"
                name="body"
                id="body"
                value="{{ old('body', $blogs->body) }}">

            @error('body')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit" class="btn btn-primary">Save changes</button>

        <a href="{{ route('blog.index') }}" class="btn btn-secondary">
            Cancel
        </a>

    </form>

</div>
<script src="https://cdn.jsdelivr.net/npm/quill@2.0.3/dist/quill.js"></script>

<script>
    
document.addEventListener('DOMContentLoaded', function () {
    const quill = new Quill('#editor', {
        theme: 'snow',
        modules: {
            toolbar: '#toolbar',
            history: {
                delay: 1000,
                maxStack: 100,
                userOnly: true
            }
        }
    });

    const bodyField = document.getElementById('body');
    const form = document.getElementById('editBlogForm');

    quill.clipboard.dangerouslyPasteHTML(bodyField.value);

    function syncBody() {
        bodyField.value = quill.root.innerHTML;
    }

    quill.on('text-change', syncBody);

    document.getElementById('undo').addEventListener('click', function () {
        quill.history.undo();
    });

    document.getElementById('redo').addEventListener('click', function () {
        quill.history.redo();
    });

    form.addEventListener('submit', function () {
        syncBody();
        console.log('Submitted body:', bodyField.value);
    });
});

</script>
@endsection
