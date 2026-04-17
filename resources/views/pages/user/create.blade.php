@extends('layouts.app')

@section('title', 'Create User')

@section('main')
<div class="main-content">
    <section class="section">

        <div class="section-header">
            <h1>Create User</h1>
        </div>

        <div class="section-body">
            <div class="card">

                <form action="{{ route('user.store') }}" method="POST">
                    @csrf

                    <div class="card-body">

                        {{-- NAME --}}
                        <div class="form-group">
                            <label>Name</label>
                            <input type="text"
                                name="name"
                                class="form-control @error('name') is-invalid @enderror"
                                value="{{ old('name') }}">

                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- EMAIL --}}
                        <div class="form-group">
                            <label>Email</label>
                            <input type="email"
                                name="email"
                                class="form-control @error('email') is-invalid @enderror"
                                value="{{ old('email') }}">

                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- PASSWORD --}}
                        <div class="form-group">
                            <label>Password</label>
                            <input type="password"
                                name="password"
                                class="form-control @error('password') is-invalid @enderror">

                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- PHONE --}}
                        <div class="form-group">
                            <label>Phone</label>
                            <input type="text"
                                name="phone"
                                class="form-control @error('phone') is-invalid @enderror"
                                value="{{ old('phone') }}">

                            @error('phone')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- ROLE --}}
                        <div class="form-group">
                            <label class="form-label">Role</label>

                            <div class="selectgroup w-100">
                                @foreach (['admin' => 'Admin', 'user' => 'User'] as $value => $label)
                                    <label class="selectgroup-item">
                                        <input type="radio"
                                            name="roles"
                                            value="{{ $value }}"
                                            class="selectgroup-input"
                                            {{ old('roles', 'user') == $value ? 'checked' : '' }}>

                                        <span class="selectgroup-button">
                                            {{ $label }}
                                        </span>
                                    </label>
                                @endforeach
                            </div>

                            @error('roles')
                                <div class="text-danger mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                    </div>

                    <div class="card-footer text-right">
                        <button type="submit" class="btn btn-primary">
                            Create User
                        </button>
                    </div>

                </form>

            </div>
        </div>
    </section>
</div>
@endsection
