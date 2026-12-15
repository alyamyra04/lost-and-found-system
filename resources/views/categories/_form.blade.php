@if ($errors->any())
    <div class="error">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<label>Category Name</label>
<input type="text" name="category_name" value="{{ old('category_name', $category->category_name ?? '') }}" required>

<label>Description</label>
<textarea name="description" rows="4">{{ old('description', $category->description ?? '') }}</textarea>
