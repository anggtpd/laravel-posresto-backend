@extends('layouts.app')

@section('title', 'Edit User')

@section('main')
<div class="main-content">
    <section class="section">

        <div class="section-header">
            <h1>Edit User</h1>
        </div>

        <div class="section-body">
            <div class="card">

                <form action="{{ route('user.update', $user) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="card-body">

                        {{-- NAME --}}
                        <div class="form-group">
                            <label>Name</label>
                            <input type="text"
                                name="name"
                                class="form-control @error('name') is-invalid @enderror"
                                value="{{ old('name', $user->name) }}">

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
                                value="{{ old('email', $user->email) }}">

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

                            <small class="text-muted">
                                Leave blank if you don’t want to change password
                            </small>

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
                                value="{{ old('phone', $user->phone) }}">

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
                                            {{ old('roles', strtolower($user->roles)) == $value ? 'checked' : '' }}>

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
                            Update User
                        </button>
                    </div>

                </form>

            </div>
        </div>
    </section>
</div>
@endsection
