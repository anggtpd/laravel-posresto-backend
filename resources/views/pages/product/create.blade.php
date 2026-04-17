@extends('layouts.app')

@section('title', 'Create Product')

@section('main')
    <div class="main-content">
        <section class="section">
            <div class="section-header">
                <h1>Create Product</h1>
            </div>

            <div class="section-body">
                <div class="card">

                    <form action="{{ route('product.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <div class="card-body">

                            {{-- NAME --}}
                            <div class="form-group">
                                <label>Name</label>
                                <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                                    value="{{ old('name') }}">

                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- DESCRIPTION --}}
                            <div class="form-group">
                                <label>Description</label>
                                <input type="text" name="description"
                                    class="form-control @error('description') is-invalid @enderror"
                                    value="{{ old('description') }}">

                                @error('description')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- PRICE --}}
                            <div class="form-group">
                                <label>Price</label>
                                <input type="number" name="price" step="0.01"
                                    class="form-control @error('price') is-invalid @enderror" value="{{ old('price') }}">

                                @error('price')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- STOCK --}}
                            <div class="form-group">
                                <label>Stock</label>
                                <input type="number" name="stock"
                                    class="form-control @error('stock') is-invalid @enderror" value="{{ old('stock') }}">

                                @error('stock')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- CATEGORY --}}
                            <div class="form-group">
                                <label>Category</label>

                                <select name="category_id" class="form-control @error('category_id') is-invalid @enderror">

                                    <option value="">-- Select Category --</option>

                                    @foreach ($categories as $category)
                                        <option value="{{ $category->id }}"
                                            {{ old('category_id', $product->category_id ?? '') == $category->id ? 'selected' : '' }}>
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
                                <input type="file" name="image"
                                    class="form-control @error('image') is-invalid @enderror">

                                @error('image')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- IS AVAILABLE --}}
                            <div class="form-group">
                                <label>
                                    <input type="checkbox" name="is_available"
                                        {{ old('is_available', $product->is_available ?? true) ? 'checked' : '' }}>
                                    Available
                                </label>
                            </div>

                            {{-- IS FAVORITE --}}
                            <div class="form-group">
                                <label>
                                    <input type="checkbox" name="is_favorite"
                                        {{ old('is_favorite', $product->is_favorite ?? false) ? 'checked' : '' }}>
                                    Favorite
                                </label>
                            </div>

                        </div>

                        <div class="card-footer text-right">
                            <button type="submit" class="btn btn-primary">
                                Create Product
                            </button>
                        </div>

                    </form>

                </div>
            </div>
        </section>
    </div>
@endsection
