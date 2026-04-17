@extends('layouts.app')

@section('title', 'Products')

@section('main')
<div class="main-content">

    {{-- ✅ GLOBAL ALERT (better if moved to layout later) --}}
    @if (session('success'))
        <div id="success-alert" class="alert alert-success fade show">
            {{ session('success') }}
        </div>
    @endif

    <section class="section">
        <div class="section-header">
            <h1>Products</h1>

            <div class="section-header-button">
                <a href="{{ route('product.create') }}" class="btn btn-primary">
                    Add New
                </a>
            </div>
        </div>

        <div class="section-body">
            <h2 class="section-title">All Products</h2>
            <p class="section-lead">
                Manage your products (edit, delete, etc).
            </p>

            <div class="card">
                <div class="card-header">
                    <h4>Product List</h4>
                </div>

                <div class="card-body">

                    {{-- SEARCH --}}
                    <div class="d-flex justify-content-between mb-3">

                        <form method="GET" action="{{ route('product.index') }}" class="w-25">
                            <div class="input-group">
                                <input type="text"
                                    class="form-control"
                                    placeholder="Search..."
                                    name="search"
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
                                    <th>Price</th>
                                    <th>Description</th>
                                    <th>Category</th>
                                    <th>Stock</th>
                                    <th class="text-center">Action</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse ($products as $product)
                                    <tr>
                                        <td>{{ $product->name }}</td>

                                        <td>Rp {{ number_format($product->price, 0, ',', '.') }}</td>

                                        <td>{{ $product->description }}</td>

                                        <td>
                                            {{ $product->category->name ?? '-' }}
                                        </td>

                                        <td>{{ $product->stock }}</td>

                                        <td>
                                            <div class="d-flex justify-content-center">

                                                {{-- EDIT --}}
                                                <a href="{{ route('product.edit', $product) }}"
                                                    class="btn btn-sm btn-info mr-2">
                                                    Edit
                                                </a>

                                                {{-- DELETE --}}
                                                <form action="{{ route('product.destroy', $product) }}"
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
                                            No products found.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>

                        </table>
                    </div>

                    {{-- PAGINATION --}}
                    <div class="d-flex justify-content-end">
                        {{ $products->withQueryString()->links() }}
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
    // ✅ auto hide alert
    setTimeout(() => {
        let alert = document.getElementById('success-alert');
        if (alert) {
            alert.classList.remove('show');
            setTimeout(() => alert.remove(), 500);
        }
    }, 3000);

    // ✅ delete confirmation
    document.querySelectorAll('.confirm-delete').forEach(button => {
        button.addEventListener('click', function () {
            let form = this.closest('form');

            Swal.fire({
                title: 'Are you sure?',
                text: "This product will be permanently deleted!",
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
