@extends('layouts.app')

@section('title', 'Category Listing')

@section('content')

<div class="container">
    <h1 class="text-center mb-4"><strong>Listing Items</strong></h1>

    <!-- ✅ Clean Validation & Success Messages -->
    @if ($errors->any())
        <div class="alert alert-danger fade show text-start" role="alert" id="alertBox">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if (session('success'))
        <div class="alert alert-success fade show text-start" role="alert" id="alertBox">
            {{ session('success') }}
        </div>
    @endif

    <!-- Add Category Button -->
    <div class="mb-3 text-end">
        <a href="{{ route('categories.create') }}" class="btn btn-primary">
            Add Category
        </a>
    </div>

    <!-- Table -->
    <div class="table-responsive">
        <table class="table table-bordered table-striped table-hover text-center align-middle">
            <thead class="table-primary">
                <tr>
                    <th>ID</th>
                    <th>Category Name</th>
                    <th>Description</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody class="tab">
                @forelse($categories as $category)
                    <tr>
                        <td>{{ $category->id }}</td>
                        <td>{{ $category->name }}</td>
                        <td>{{ $category->description }}</td>
                        <td>
                            <form action="{{ route('categories.destroy', $category->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <a href="{{ route('categories.edit', $category->id) }}" class="btn btn-sm btn-primary">Edit</a>
                                <a href="{{ route('categories.show', $category->id) }}" class="btn btn-sm btn-info">Detail</a>
                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this category?')">
                                    Delete
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center text-warning">No categories found</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- ✅ Pagination Links -->
    <div class="d-flex justify-content-end mt-3">
        {{ $categories->links('pagination::bootstrap-5') }}
    </div>
</div>


@endsection
