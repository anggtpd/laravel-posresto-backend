@extends('layouts.app')

@section('title', 'Create Category')

@section('main')
    <div class="main-content">
        <section class="section">
            <div class="section-header">
                <h1>Create Category</h1>
            </div>

            <div class="section-body">
                <div class="card">

                    <form action="{{ route('category.store') }}" method="POST" enctype="multipart/form-data">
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

                            {{-- IMAGE --}}
                            {{-- <div class="form-group">
                                <label>Image</label>
                                <input type="file" name="image"
                                    class="form-control @error('image') is-invalid @enderror">

                                @error('image')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div> --}}

                        <div class="card-footer text-right">
                            <button type="submit" class="btn btn-primary">
                                Create Category
                            </button>
                        </div>

                    </form>

                </div>
            </div>
        </section>
    </div>
@endsection
