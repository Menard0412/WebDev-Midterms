
@extends('common.main')

@section('content')

<div class="container mt-4">
    <h2>Edit User</h2>

    <form action="{{ route('user.update', $users->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="row g-3 align-items-end">

            <div class="col-md-5">
                <label for="name" class="form-label">Name</label>
                <input type="text"
                    class="form-control @error('name') is-invalid @enderror"
                    id="name"
                    name="name"
                    value="{{ old('name', $users->name) }}"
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
                    value="{{ old('email', $users->email) }}"
                    required>

                @error('email')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-5">
                <label for="statuses" class="form-label">Status</label>
                <select class="form-control" id="statuses" name="statuses">
                    <option value="">No status</option>
                    <option value="active"
                        {{ old('statuses', $users->statuses) == 'active' ? 'selected' : '' }}>
                        Active
                    </option>
                    <option value="inactive"
                        {{ old('statuses', $users->statuses) == 'inactive' ? 'selected' : '' }}>
                        Inactive
                    </option>
                </select>

                @error('statuses')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-2">
                <button class="btn-solid theme-primary w-100" type="submit">
                    Save Changes
                </button>
            </div>

            <div class="col-md-2">
                <a href="{{ route('blog.index') }}" class="btn-solid theme-primary">
                    Cancel
                </a>
            </div>

        </div>
    </form>
</div>

@endsection
