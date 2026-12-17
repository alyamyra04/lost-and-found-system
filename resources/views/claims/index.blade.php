
@extends('layouts.app')

@section('title', 'Claims Management')

@section('content')

<style>
    * {
        box-sizing: border-box;
    }

    .container {
        max-width: 1200px;
        margin: auto;
        background: white;
        padding: 30px;
        border-radius: 10px;
    }

    h1 {
        margin-top: 0;
    }

    p {
        color: #666;
    }

    .btn {
        display: inline-block;
        padding: 11px 18px;
        background: #2563eb;
        color: white;
        border: none;
        border-radius: 5px;
        cursor: pointer;
        text-decoration: none;
        font-size: 14px;
    }

    .btn:hover {
        background: #1d4ed8;
    }

    .success {
        color: green;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 20px;
    }

    th, td {
        padding: 14px;
        text-align: left;
        border-bottom: 1px solid #ddd;
    }

    th {
        background: #eef2f7;
    }

    .actions a {
        margin-right: 12px;
        color: blue;
        text-decoration: none;
    }

    .actions a:hover {
        text-decoration: underline;
    }

    .delete-btn {
        background: #dc2626;
        color: white;
        padding: 6px 12px;
        border: none;
        border-radius: 5px;
        cursor: pointer;
    }

    .delete-btn:hover {
        background: #b91c1c;
    }

    form.inline {
        display: inline;
    }
</style>

<div class="container">

    <h1>Claims Management</h1>
    <p>Manage all claims submitted for lost and found items.</p>

    @if(session('success'))
        <p class="success">
            {{ session('success') }}
        </p>
    @endif

    <a href="{{ route('claims.create') }}" class="btn">
        + Submit New Claim
    </a>

    <table>
        <thead>
            <tr>
                <th>Claim ID</th>
                <th>User</th>
                <th>Item Report</th>
                <th>Description</th>
                <th>Status</th>
                <th>Date Submitted</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody>
            @forelse($claims as $claim)
                <tr>
                    <td>{{ $claim->id }}</td>
                    <td>{{ $claim->user->name ?? 'N/A' }}</td>
                    <td>{{ $claim->item_report_id }}</td>
                    <td>{{ $claim->claim_description }}</td>
                    <td>{{ $claim->status }}</td>
                    <td>{{ $claim->created_at }}</td>

                    <td class="actions">
                        <a href="{{ route('claims.edit', $claim->id) }}">
                            Edit
                        </a>

                        <form action="{{ route('claims.destroy', $claim->id) }}"
                              method="POST"
                              class="inline"
                              onsubmit="return confirm('Are you sure you want to delete this claim?');">

                            @csrf
                            @method('DELETE')

                            <button type="submit" class="delete-btn">
                                Delete
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" style="text-align:center;">
                        No claims found.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

</div>

@endsection
