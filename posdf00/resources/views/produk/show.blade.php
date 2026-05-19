@extends('layouts.app')

@section('content')
<div class="container">
    <div class="card">
        <div class="card-header bg-primary text-white">
            Detail Produk
        </div>

        <div class="card-body">
            <div class="row">
                <div class="col-md-4 text-center">
                    <img src="{{ asset('storage/'.$produk->foto) }}" 
                         class="img-fluid rounded"
                         width="200">
                </div>

                <div class="col-md-8">
                    <h4>{{ $produk->nama }}</h4>
                    <hr>

                    <p><strong>Harga Beli:</strong> {{ $produk->harga_beli }}</p>
                    <p><strong>Harga Jual:</strong> {{ $produk->harga_jual }}</p>
                    <p><strong>Stok:</strong> {{ $produk->stok }}</p>
                </div>
            </div>
        </div>

        <div class="card-footer">
            <a href="{{ route('produk.index') }}" 
               class="btn btn-secondary">
               Kembali
            </a>
        </div>
    </div>
</div>
@endsection