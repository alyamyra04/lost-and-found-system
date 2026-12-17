
@extends('layouts.app')

@section('title', 'Categories')

@section('content')

<style>
    * { box-sizing: border-box; }
    .container { max-width: 1000px; margin: auto; background: white; padding: 30px; border-radius: 10px; }
    h1 { margin-top: 0; }
    p { color: #666; }
    label { display: block; margin-top: 15px; font-weight: bold; }
    input, textarea { display: block; width: 100%; padding: 10px; margin-top: 6px; border: 1px solid #ccc; border-radius: 5px; }
    button, .btn { display: inline-block; padding: 11px 18px; background: #2563eb; color: white; border: none; border-radius: 5px; cursor: pointer; text-decoration: none; font-size: 14px; }
    button:hover, .btn:hover { background: #1d4ed8; }
    .back { display: inline-block; margin-top: 20px; margin-left: 12px; color: #2563eb; text-decoration: none; }
    .error { color: #dc2626; font-size: 14px; }
    .success { color: green; }
    table { width: 100%; border-collapse: collapse; margin-top: 20px; }
    th, td { padding: 14px; text-align: left; border-bottom: 1px solid #ddd; }
    th { background: #eef2f7; }
    .actions a { margin-right: 12px; color: blue; text-decoration: none; }
    .delete-btn { background: #dc2626; padding: 6px 12px; }
    form.inline { display: inline; }
    .search { display: flex; gap: 8px; margin-top: 15px; }
    .search input { margin-top: 0; max-width: 300px; }
</style>

<div class="container">
    <h1>Categories</h1>
    <p>Manage the categories of lost and found items.</p>

    @if (session('success'))
        <p class="success">{{ session('success') }}</p>
    @endif

    @if (session('error'))
        <p class="error">{{ session('error') }}</p>
    @endif

    <a href="{{ route('categories.create') }}" class="btn">+ Add New Category</a>

    <form action="{{ route('categories.index') }}" method="GET" class="search">
        <input type="text" name="search" placeholder="Search category name" value="{{ request('search') }}">
        <button type="submit">Search</button>
    </form>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Category Name</th>
                <th>Description</th>
                <th>No. of Items</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($categories as $category)
                <tr>
                    <td>{{ $category->id }}</td>

                    <td>
                        <a href="{{ route('categories.show', $category) }}">
                            {{ $category->category_name }}
                        </a>
                    </td>

                    <td>{{ $category->description ?? '-' }}</td>
                    <td>{{ $category->item_reports_count }}</td>

                    <td class="actions">
                        <a href="{{ route('categories.show', $category) }}">View</a>

                        <a href="{{ route('categories.edit', $category) }}">Edit</a>

                        <form action="{{ route('categories.destroy', $category) }}" method="POST" class="inline"
                              onsubmit="return confirm('Delete this category?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="delete-btn">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" style="text-align:center;">No categories found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

@endsection
