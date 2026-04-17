@extends('layouts.app')

@section('title', 'Edit Product')

@section('main')
<div class="main-content">
    <section class="section">
        <div class="section-header">
            <h1>Edit Product</h1>
        </div>

        <div class="section-body">
            <div class="card">

                <form action="{{ route('product.update', $product) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="card-body">

                        {{-- NAME --}}
                        <div class="form-group">
                            <label>Name</label>
                            <input type="text" name="name"
                                class="form-control @error('name') is-invalid @enderror"
                                value="{{ old('name', $product->name) }}">

                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- DESCRIPTION --}}
                        <div class="form-group">
                            <label>Description</label>
                            <input type="text" name="description"
                                class="form-control @error('description') is-invalid @enderror"
                                value="{{ old('description', $product->description) }}">

                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- PRICE --}}
                        <div class="form-group">
                            <label>Price</label>
                            <input type="number" name="price" step="0.01"
                                class="form-control @error('price') is-invalid @enderror"
                                value="{{ old('price', $product->price) }}">

                            @error('price')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- STOCK --}}
                        <div class="form-group">
                            <label>Stock</label>
                            <input type="number" name="stock"
                                class="form-control @error('stock') is-invalid @enderror"
                                value="{{ old('stock', $product->stock) }}">

                            @error('stock')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- CATEGORY --}}
                        <div class="form-group">
                            <label>Category</label>
                            <select name="category_id"
                                class="form-control @error('category_id') is-invalid @enderror">

                                <option value="">-- Select Category --</option>

                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}"
                                        {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>

                            @error('category_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- IMAGE --}}
                        <div class="form-group">
                            <label>Image</label>

                            {{-- preview --}}
                            @if ($product->image)
                                <div class="mb-2">
                                    <img src="{{ asset('storage/' . $product->image) }}"
                                        alt="product image"
                                        width="120"
                                        class="img-thumbnail">
                                </div>
                            @endif

                            <input type="file" name="image"
                                class="form-control @error('image') is-invalid @enderror">

                            <small class="text-muted">Leave empty if you don't want to change image</small>

                            @error('image')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- IS AVAILABLE --}}
                        <div class="form-group">
                            <label>
                                <input type="checkbox" name="is_available"
                                    {{ old('is_available', $product->is_available) ? 'checked' : '' }}>
                                Available
                            </label>
                        </div>

                        {{-- IS FAVORITE --}}
                        <div class="form-group">
                            <label>
                                <input type="checkbox" name="is_favorite"
                                    {{ old('is_favorite', $product->is_favorite) ? 'checked' : '' }}>
                                Favorite
                            </label>
                        </div>

                    </div>

                    <div class="card-footer text-right">
                        <button type="submit" class="btn btn-primary">
                            Update Product
                        </button>
                    </div>

                </form>

            </div>
        </div>
    </section>
</div>
@endsection
