@extends('layouts.app')

@section('content')
<x-app-layout>
    <div class="max-w-3xl mx-auto px-6 py-8">
        <h2 class="text-2xl font-bold mb-6 text-white">📝 Form Pinjam Barang</h2>

        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6">
            <form action="{{ route('pinjam.store') }}" method="POST" class="space-y-4">
                @csrf
                <input type="hidden" name="alat_id" value="{{ $barang->id }}">
                <input type="hidden" name="nama_barang" value="{{ $barang->nama_barang }}">

                <!-- Nama Peminjam -->
                <div>
                    <label class="block text-gray-700 dark:text-gray-300 font-semibold mb-1">Nama Peminjam</label>
                    <input type="text" name="nama_peminjam" required
                           class="w-full px-4 py-2 rounded-lg border border-gray-300 dark:border-gray-600 bg-gray-50 dark:bg-gray-700 text-gray-800 dark:text-gray-100 focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                <!-- Nama Barang -->
                <div>
                    <label class="block text-gray-700 dark:text-gray-300 font-semibold mb-1">Nama Barang</label>
                    <input type="text" value="{{ $barang->nama_barang }}" disabled
                           class="w-full px-4 py-2 rounded-lg border border-gray-300 dark:border-gray-600 bg-gray-100 dark:bg-gray-700 text-gray-800 dark:text-gray-100">
                </div>

                <!-- Jumlah -->
                <div>
                    <label class="block text-gray-700 dark:text-gray-300 font-semibold mb-1">Jumlah</label>
                    <input type="number" name="jumlah_barang" required
                           class="w-full px-4 py-2 rounded-lg border border-gray-300 dark:border-gray-600 bg-gray-50 dark:bg-gray-700 text-gray-800 dark:text-gray-100 focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                <!-- Tanggal Pinjam -->
                <div>
                    <label class="block text-gray-700 dark:text-gray-300 font-semibold mb-1">Tanggal Pinjam</label>
                    <input type="date" name="tanggal_pinjam" required
                           class="w-full px-4 py-2 rounded-lg border border-gray-300 dark:border-gray-600 bg-gray-50 dark:bg-gray-700 text-gray-800 dark:text-gray-100 focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                <!-- Tanggal Kembali -->
                <div>
                    <label class="block text-gray-700 dark:text-gray-300 font-semibold mb-1">Tanggal Kembali</label>
                    <input type="date" name="tanggal_kembali" required
                           class="w-full px-4 py-2 rounded-lg border border-gray-300 dark:border-gray-600 bg-gray-50 dark:bg-gray-700 text-gray-800 dark:text-gray-100 focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                <!-- Buttons -->
                <div class="flex gap-4 mt-4">
                    <button type="submit"
                            class="bg-green-600 hover:bg-green-700 text-white font-semibold px-4 py-2 rounded-lg shadow transition">
                        Ajukan Peminjaman
                    </button>
                    <a href="/" 
                       class="bg-gray-400 hover:bg-gray-500 text-black font-semibold px-4 py-2 rounded-lg shadow transition">
                        Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
@endsection
</x-app-layout>
