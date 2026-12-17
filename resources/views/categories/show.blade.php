
@extends('layouts.app')

@section('title', 'Category Details')

@section('content')

<style>
    * { box-sizing: border-box; }
    .container { max-width: 1000px; margin: auto; background: white; padding: 30px; border-radius: 10px; }
    h1 { margin-top: 0; }
    p { color: #666; }
    button, .btn { display: inline-block; padding: 11px 18px; background: #2563eb; color: white; border: none; border-radius: 5px; cursor: pointer; text-decoration: none; font-size: 14px; }
    button:hover, .btn:hover { background: #1d4ed8; }
    .back { display: inline-block; margin-top: 20px; margin-left: 12px; color: #2563eb; text-decoration: none; }
    table { width: 100%; border-collapse: collapse; margin-top: 20px; }
    th, td { padding: 14px; text-align: left; border-bottom: 1px solid #ddd; }
    th { background: #eef2f7; }
</style>

<div class="container">
    <h1>{{ $category->category_name }}</h1>
    <p>{{ $category->description ?? 'No description.' }}</p>

    <a href="{{ route('categories.edit', $category) }}" class="btn">Edit Category</a>

    <h2 style="margin-top: 30px;">
        Item Reports in this Category ({{ $category->itemReports->count() }})
    </h2>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Item Name</th>
                <th>Type</th>
                <th>Location</th>
                <th>Date Reported</th>
                <th>Status</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($category->itemReports as $report)
                <tr>
                    <td>{{ $report->id }}</td>

                    <td>
                        <a href="{{ route('item-reports.show', $report->id) }}">
                            {{ $report->item_name }}
                        </a>
                    </td>

                    <td>{{ $report->report_type }}</td>
                    <td>{{ $report->location }}</td>
                    <td>{{ $report->date_reported }}</td>
                    <td>{{ $report->status }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" style="text-align:center;">
                        No item reports in this category yet.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <a href="{{ route('categories.index') }}" class="back">← Back to Categories</a>
</div>

@endsection
