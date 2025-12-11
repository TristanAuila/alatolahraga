@extends('layouts.app')

@section('content')
<x-app-layout>
    <div class="max-w-7xl mx-auto px-6 py-8">
        <h2 class="text-2xl font-bold mb-6 text-white">⚙️ Manajemen Alat Olahraga</h2>

        <!-- Tombol Tambah -->
        <a href="{{ route('alat.create') }}" 
           class="inline-block mb-6 bg-yellow-400 hover:bg-yellow-500 text-black font-semibold px-4 py-2 rounded-lg shadow transition">
            + Tambah Barang
        </a>

        <!-- Tabel -->
        <div class="overflow-x-auto bg-white dark:bg-gray-800 rounded-xl shadow-lg">
            <table class="min-w-full text-sm text-left text-gray-600 dark:text-gray-300">
                <thead class="bg-gray-100 dark:bg-gray-700 text-gray-800 dark:text-gray-100 text-sm uppercase">
                    <tr>
                        <th class="px-6 py-3">No</th>
                        <th class="px-6 py-3">Nama</th>
                        <th class="px-6 py-3">Status</th>
                        <th class="px-6 py-3">Jumlah</th>
                        <th class="px-6 py-3">Gambar</th>

                    </tr>
                </thead>
                <tbody>
                    @foreach($alat as $i => $a)
                    <tr class="border-b border-gray-200 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600 transition">
                        <td class="px-6 py-4">{{ $i+1 }}</td>
                        <td class="px-6 py-4 font-semibold">{{ $a->nama_barang }}</td>

                        <td class="px-6 py-4">{{ $a->jumlah_barang }}</td>
                        <td class="px-6 py-4">
                            @if($a->gambar_barang)
                                <img src="{{ asset('storage/'.$a->gambar_barang) }}" 
                                     class="w-16 h-16 object-cover rounded-lg border shadow">
                            @else
                                <span class="text-gray-400">-</span>
                            @endif
                        </td>
<td class="px-6 py-4 text-center space-x-2">
<!-- Approve -->
<form action="{{ route('alat.approve', $a->id) }}" method="POST" class="inline-block">
    @csrf
    @method('PUT')
    <button type="submit" 
        class="px-4 py-2 text-sm rounded-lg text-white bg-blue-600 hover:bg-blue-700 shadow">
        Edit
    </button>
</form>

<!-- Decline -->
<form action="{{ route('alat.destroy', $a->id) }}" method="POST" class="inline-block ml-2">
    @csrf
    @method('DELETE')
    <button type="submit" 
        class="px-4 py-2 text-sm rounded-lg text-white bg-red-600 hover:bg-red-700 shadow">
        Decline
    </button>
</form>

</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>@endsection

</x-app-layout>

