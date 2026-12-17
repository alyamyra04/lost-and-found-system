
@extends('layouts.app')

@section('title', 'Edit Claim')

@section('content')

<style>
    * {
        box-sizing: border-box;
    }

    .container {
        max-width: 650px;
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

    label {
        display: block;
        margin-top: 15px;
        font-weight: bold;
    }

    select, textarea {
        display: block;
        width: 100%;
        padding: 10px;
        margin-top: 6px;
        border: 1px solid #ccc;
        border-radius: 5px;
        font-family: Arial, sans-serif;
    }

    textarea {
        min-height: 90px;
        resize: vertical;
    }

    button {
        margin-top: 20px;
        padding: 11px 18px;
        background: #2563eb;
        color: white;
        border: none;
        border-radius: 5px;
        cursor: pointer;
        font-size: 14px;
    }

    button:hover {
        background: #1d4ed8;
    }

    .back {
        display: inline-block;
        margin-top: 15px;
        color: #2563eb;
        text-decoration: none;
    }

    .error {
        color: #dc2626;
        font-size: 14px;
    }
</style>

<div class="container">

    <h1>Edit Claim</h1>
    <p>Update the details of this claim.</p>

    @if ($errors->any())
        <div class="error">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('claims.update', $claim->id) }}" method="POST">
        @csrf
        @method('PUT')

        <label>Select Item Report:</label>

        <select name="item_report_id" required>
            @foreach ($itemReports as $item)
                <option value="{{ $item->id }}"
                    {{ old('item_report_id', $claim->item_report_id) == $item->id ? 'selected' : '' }}>
                    Item Report #{{ $item->id }} - {{ $item->item_name }}
                </option>
            @endforeach
        </select>

        <label>Claim Description:</label>

        <textarea name="claim_description"
                  rows="5"
                  required>{{ old('claim_description', $claim->claim_description) }}</textarea>

        <button type="submit">Update Claim</button>

    </form>

    <a href="{{ route('claims.index') }}" class="back">
        ← Back to Claims
    </a>

</div>

@endsection
