@extends('layouts.app')

@section('title', 'Category Details')

@section('content')
<div class="container mt-4">
    <h2 class="mb-4">Category Details</h2>

    <table class="table table-bordered w-50">
        <tr>
            <th>ID</th>
            <td>{{ $result->id }}</td>
        </tr>
        <tr>
            <th>Name</th>
            <td>{{ $result->name }}</td>
        </tr>
        <tr>
            <th>Description</th>
            <td>{{ $result->description }}</td>
        </tr>
    </table>

    <div class="mt-3">
        <a href="{{ route('categories.edit', $result->id) }}" class="btn btn-sm btn-warning">Edit</a>
        <a href="{{ route('categories.index') }}" class="btn btn-sm btn-secondary">Back</a>
    </div>
</div>
@endsection
