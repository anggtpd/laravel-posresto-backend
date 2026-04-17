@extends('layouts.app')

@section('title', 'Users')

@section('main')
<div class="main-content">

    {{-- ALERT --}}
    @if (session('success'))
        <div id="success-alert" class="alert alert-success fade show">
            {{ session('success') }}
        </div>
    @endif

    <section class="section">
        <div class="section-header">
            <h1>Users</h1>

            <div class="section-header-button">
                <a href="{{ route('user.create') }}" class="btn btn-primary">
                    Add New
                </a>
            </div>
        </div>

        <div class="section-body">
            <h2 class="section-title">All Users</h2>
            <p class="section-lead">
                Manage your users (edit, delete, etc).
            </p>

            <div class="card">
                <div class="card-header">
                    <h4>User List</h4>
                </div>

                <div class="card-body">

                    {{-- SEARCH --}}
                    <div class="d-flex justify-content-between mb-3">
                        <form method="GET" action="{{ route('user.index') }}" class="w-25">
                            <div class="input-group">
                                <input type="text"
                                    name="search"
                                    class="form-control"
                                    placeholder="Search..."
                                    value="{{ request('search') }}">

                                <div class="input-group-append">
                                    <button class="btn btn-primary">
                                        <i class="fas fa-search"></i>
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>

                    {{-- TABLE --}}
                    <div class="table-responsive">
                        <table class="table table-striped">

                            <thead>
                                <tr>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Phone</th>
                                    <th>Role</th>
                                    <th>Created</th>
                                    <th class="text-center">Action</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse ($users as $user)
                                    <tr>
                                        <td>{{ $user->name }}</td>

                                        <td>{{ $user->email }}</td>

                                        <td>{{ $user->phone ?? '-' }}</td>

                                        <td>
                                            <span class="badge badge-info">
                                                {{ $user->roles }}
                                            </span>
                                        </td>

                                        <td>
                                            {{ \Carbon\Carbon::parse($user->created_at)->format('d M Y') }}
                                        </td>

                                        <td>
                                            <div class="d-flex justify-content-center">

                                                {{-- EDIT --}}
                                                <a href="{{ route('user.edit', $user) }}"
                                                    class="btn btn-sm btn-info mr-2">
                                                    Edit
                                                </a>

                                                {{-- DELETE --}}
                                                <form action="{{ route('user.destroy', $user) }}"
                                                    method="POST">
                                                    @csrf
                                                    @method('DELETE')

                                                    <button type="button"
                                                        class="btn btn-sm btn-danger confirm-delete">
                                                        Delete
                                                    </button>
                                                </form>

                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center">
                                            No users found.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>

                        </table>
                    </div>

                    {{-- PAGINATION --}}
                    <div class="d-flex justify-content-end">
                        {{ $users->withQueryString()->links() }}
                    </div>

                </div>
            </div>

        </div>
    </section>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    // auto hide alert
    setTimeout(() => {
        let alert = document.getElementById('success-alert');
        if (alert) {
            alert.classList.remove('show');
            setTimeout(() => alert.remove(), 500);
        }
    }, 3000);

    // delete confirmation (no jQuery needed)
    document.querySelectorAll('.confirm-delete').forEach(button => {
        button.addEventListener('click', function () {
            let form = this.closest('form');

            Swal.fire({
                title: 'Are you sure?',
                text: "This user will be permanently deleted!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#6777ef',
                cancelButtonColor: '#fc544b',
                confirmButtonText: 'Yes, delete it!',
                cancelButtonText: 'Cancel'
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        });
    });
</script>
@endpush
