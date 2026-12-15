<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Category Details</title>
    <style>
        * { box-sizing: border-box; }
        body { font-family: Arial, sans-serif; background: #f4f6f9; margin: 0; padding: 30px; color: #333; }
        .container { max-width: 900px; margin: auto; background: white; padding: 30px; border-radius: 10px; }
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
</head>
<body>
    <div class="container">
        <h1>{{ $category->category_name }}</h1>
        <p>{{ $category->description ?? 'No description.' }}</p>

        <a href="{{ route('categories.edit', $category) }}" class="btn">Edit Category</a>

        <h2 style="margin-top: 30px;">Item Reports in this Category ({{ $category->itemReports->count() }})</h2>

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
                        <td><a href="{{ route('item-reports.show', $report->id) }}">{{ $report->item_name }}</a></td>
                        <td>{{ $report->report_type }}</td>
                        <td>{{ $report->location }}</td>
                        <td>{{ $report->date_reported }}</td>
                        <td>{{ $report->status }}</td>
                    </tr>
                @empty
                    <tr><td colspan="6" style="text-align:center;">No item reports in this category yet.</td></tr>
                @endforelse
            </tbody>
        </table>

        <a href="{{ route('categories.index') }}" class="back">← Back to Categories</a>
    </div>
</body>
</html>
