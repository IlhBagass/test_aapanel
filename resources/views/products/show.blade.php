@extends('layouts.app')

@section('content')
    <div class="max-w-2xl mx-auto bg-white shadow-sm rounded-lg border border-gray-200 p-6">
        <h1 class="text-2xl font-bold text-gray-900 mb-6">Detail Produk</h1>

        <dl class="divide-y divide-gray-200 text-sm">
            <div class="py-3 grid grid-cols-1 sm:grid-cols-3 gap-2">
                <dt class="font-medium text-gray-500">Nama</dt>
                <dd class="sm:col-span-2 text-gray-900 font-semibold">{{ $product->name }}</dd>
            </div>
            <div class="py-3 grid grid-cols-1 sm:grid-cols-3 gap-2">
                <dt class="font-medium text-gray-500">Deskripsi</dt>
                <dd class="sm:col-span-2 text-gray-700">{{ $product->description ?: '-' }}</dd>
            </div>
            <div class="py-3 grid grid-cols-1 sm:grid-cols-3 gap-2">
                <dt class="font-medium text-gray-500">Harga</dt>
                <dd class="sm:col-span-2 text-gray-900">Rp {{ number_format($product->price, 0, ',', '.') }}</dd>
            </div>
            <div class="py-3 grid grid-cols-1 sm:grid-cols-3 gap-2">
                <dt class="font-medium text-gray-500">Stok</dt>
                <dd class="sm:col-span-2 text-gray-900">{{ $product->stock }}</dd>
            </div>
            <div class="py-3 grid grid-cols-1 sm:grid-cols-3 gap-2">
                <dt class="font-medium text-gray-500">Tanggal Dibuat</dt>
                <dd class="sm:col-span-2 text-gray-700">{{ $product->created_at->format('d M Y, H:i') }}</dd>
            </div>
        </dl>

        <div class="flex items-center gap-3 mt-6 pt-4 border-t border-gray-200">
            <a href="{{ route('products.edit', $product->id) }}"
               class="px-4 py-2 bg-amber-500 hover:bg-amber-600 text-white text-sm font-medium rounded-lg shadow-sm transition">
                Edit
            </a>
            <a href="{{ route('products.index') }}"
               class="px-4 py-2 bg-gray-200 hover:bg-gray-300 text-gray-800 text-sm font-medium rounded-lg transition">
                Kembali ke Daftar
            </a>
        </div>
    </div>
@endsection
