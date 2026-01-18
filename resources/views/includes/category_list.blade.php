@php
use App\Models\Category;
$categories = Category::all();
@endphp

@foreach($categories as $category)
    <option value="{{ $category->id }}" {{ (isset($selected) && $selected == $category->id) ? 'selected' : '' }}>
        {{ $category->title }}
    </option>
@endforeach
