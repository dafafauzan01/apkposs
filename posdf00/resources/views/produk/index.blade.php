@extends('layouts.app')

@section('title', 'Produk')

@section('content')

@include('layouts.navbar')

<div class="container">
    <h1 class="mb-3">Halaman Produk</h1>

    {{-- Tombol Create --}}
    @can('create', App\Models\Produk::class)
        <a href="{{ route('produk.create') }}" class="btn btn-primary mb-3">
            Create
        </a>
    @endcan

    {{-- Form Search --}}
    <form action="{{ route('produk.index') }}" method="GET" class="mb-3">
        <div class="input-group">
            <input 
                type="text" 
                name="search" 
                value="{{ request('search') }}" 
                class="form-control" 
                placeholder="Search nama produk"
            >
            <button class="btn btn-outline-secondary" type="submit">
                Search
            </button>
        </div>
    </form>

    {{-- Tabel --}}
    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>#</th>
                <th>User</th>
                <th>Foto</th>
                <th>Nama</th>
                <th>Harga Beli</th>
                <th>Harga Jual</th>
                <th>Stok</th>
                <th width="200">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($products as $product)
                <tr>
                    <td>{{ $products->firstItem() + $loop->index }}</td>
                    <td>{{ $product->user->name ?? '-' }}</td>
                    <td>
                        <img src="{{ asset('storage/'.$product->foto) }}"
                             width="80"
                             class="img-thumbnail">
                    </td>
                    <td>{{ $product->nama }}</td>
                    <td>{{ $product->harga_beli }}</td>
                    <td>{{ $product->harga_jual }}</td>
                    <td>{{ $product->stok }}</td>

                    <td class="d-flex gap-1">

                        {{-- DETAIL --}}
                        @can('view', $product)
                            <a href="{{ route('produk.show', $product) }}" 
                               class="btn btn-info btn-sm">
                                Detail
                            </a>
                        @endcan

                        {{-- EDIT --}}
                        @can('update', $product)
                            <a href="{{ route('produk.edit', $product) }}" 
                               class="btn btn-warning btn-sm">
                                Edit
                            </a>
                        @endcan

                        {{-- DELETE --}}
                        @can('delete', $product)
                            <form action="{{ route('produk.destroy', $product) }}" 
                                  method="POST" 
                                  class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-danger btn-sm"
                                    onclick="return confirm('Apakah anda yakin akan menghapus produk ini?')">
                                    Hapus
                                </button>
                            </form>
                        @endcan

                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="text-center">
                        Data Tidak Tersedia.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{-- Pagination --}}
    {{ $products->links() }}

</div>

@endsection