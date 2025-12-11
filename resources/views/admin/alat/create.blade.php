@extends('layouts.app')

@section('content')
<x-app-layout>
    <div class="max-w-3xl mx-auto px-6 py-8">
        <h2 class="text-2xl font-bold mb-6 text-white">➕ Tambah Alat Olahraga</h2>

        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6">
            <form action="{{ route('alat.store') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
                @csrf

                <!-- Nama Barang -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Nama Barang</label>
                    <input type="text" name="nama_barang" 
                           class="w-full border-gray-300 dark:border-gray-600 dark:bg-gray-700 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 text-gray-900 dark:text-gray-100" 
                           required>
                </div>

                <!-- Status Barang -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Status Barang</label>
                    <select name="status_barang" 
                            class="w-full border-gray-300 dark:border-gray-600 dark:bg-gray-700 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 text-gray-900 dark:text-gray-100" 
                            required>
                        <option value="Tersedia">Tersedia</option>
                        <option value="Dipinjam">Dipinjam</option>
                    </select>
                </div>

                <!-- Jumlah Barang -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Jumlah Barang</label>
                    <input type="number" name="jumlah_barang" 
                           class="w-full border-gray-300 dark:border-gray-600 dark:bg-gray-700 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 text-gray-900 dark:text-gray-100" 
                           required>
                </div>

                <!-- Gambar Barang -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Gambar Barang</label>
                    <input type="file" name="gambar_barang" 
                           class="w-full border-gray-300 dark:border-gray-600 dark:bg-gray-700 rounded-lg shadow-sm text-gray-900 dark:text-gray-100">
                </div>

                <!-- Tombol -->
                <div class="flex items-center space-x-3">
                    <button type="submit" 
                            class="px-5 py-2 bg-green-600 hover:bg-green-700 text-white font-semibold rounded-lg shadow transition">
                        Simpan
                    </button>
                    <a href="{{ route('alat.index') }}" 
                       class="px-5 py-2 bg-gray-500 hover:bg-gray-600 text-white font-semibold rounded-lg shadow transition">
                        Kembali
                    </a>
                </div>
            </form>
        </div>
    </div>
    @endsection
</x-app-layout>

