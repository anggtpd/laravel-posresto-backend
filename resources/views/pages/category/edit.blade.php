@extends('layouts.app')

@section('title', 'Edit Category')

@section('main')
<div class="main-content">
    <section class="section">
        <div class="section-header">
            <h1>Edit Category</h1>
        </div>

        <div class="section-body">
            <div class="card">

                <form action="{{ route('category.update', $category) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="card-body">

                        {{-- NAME --}}
                        <div class="form-group">
                            <label>Name</label>
                            <input type="text" name="name"
                                class="form-control @error('name') is-invalid @enderror"
                                value="{{ old('name', $category->name) }}">

                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- DESCRIPTION --}}
                        <div class="form-group">
                            <label>Description</label>
                            <input type="text" name="description"
                                class="form-control @error('description') is-invalid @enderror"
                                value="{{ old('description', $category->description) }}">

                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- IMAGE --}}
                        {{-- <div class="form-group">
                            <label>Image</label> --}}

                            {{-- preview --}}
                            {{-- @if ($category->image)
                                <div class="mb-2">
                                    <img src="{{ asset('storage/' . $category->image) }}"
                                        alt="category image"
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
                        </div> --}}


                    </div>

                    <div class="card-footer text-right">
                        <button type="submit" class="btn btn-primary">
                            Update Category
                        </button>
                    </div>

                </form>

            </div>
        </div>
    </section>
</div>
@endsection
