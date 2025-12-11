<!DOCTYPE html>
@extends('layouts.app')

@section('content')
    <div class="max-w-7xl mx-auto px-6 py-8">
        <h2 class="text-2xl font-bold mb-6 text-white">⚙️ Daftar Alat Olahraga</h2>

        <!-- Grid Cards -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($alat as $a)
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg overflow-hidden hover:shadow-2xl transition">
                @if($a->gambar_barang)
                <img src="{{ asset('storage/'.$a->gambar_barang) }}" alt="{{ $a->nama_barang }}" class="w-full h-48 object-cover">
                @endif
                <div class="p-5">
                    <h5 class="text-lg font-semibold mb-2 text-gray-800 dark:text-gray-100">{{ $a->nama_barang }}</h5>

                    <p class="mb-1">
                        Status: 
                        <span class="px-2 py-1 text-xs font-semibold rounded-full 
                            {{ ($a->status_barang == 'tersedia' || $a->status_barang == 'Tersedia')
                                ? 'bg-green-100 text-green-600 dark:bg-green-600 dark:text-white'
                                : 'bg-red-100 text-red-600 dark:bg-red-600 dark:text-white' }}">
                            {{ ucfirst($a->status_barang) }}
                        </span>
                    </p>
                    <p class="mb-4 text-gray-600 dark:text-gray-300">Jumlah: {{ $a->jumlah_barang }}</p>

                    <a href="{{ route('pinjam.form', $a->id) }}" 
                       class="inline-block w-full text-center bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-4 rounded-lg shadow transition">
                        Pinjam
                    </a>
                </div>
            </div>
            @endforeach
        </div>
    </div>
@endsection
