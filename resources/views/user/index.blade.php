<x-app-layout>
    <div class="max-w-7xl mx-auto px-6 py-10">
        <h2 class="text-2xl font-bold text-center mb-8 text-gray-900 dark:text-gray-100">
            📋 Daftar Alat Olahraga
        </h2>

        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6">
            @forelse($alat as $a)
            <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg overflow-hidden flex flex-col">
                
                <!-- Gambar -->
                @if($a->gambar_barang)
                    <img src="{{ asset('storage/'.$a->gambar_barang) }}" 
                         alt="{{ $a->nama_barang }}" 
                         class="h-52 w-full object-cover">
                @else
                    <div class="h-52 w-full flex items-center justify-center bg-gray-100 dark:bg-gray-700 text-gray-500">
                        Tidak ada gambar
                    </div>
                @endif

                <!-- Konten -->
                <div class="p-5 flex-1 flex flex-col justify-between text-center">
                    <div>
                        <h5 class="text-lg font-semibold text-blue-600 dark:text-blue-400">
                            {{ $a->nama_barang }}
                        </h5>

                        <p class="mt-2">
                            Status:
                            <span class="px-2 py-1 text-xs font-semibold rounded-full 
                                {{ ($a->status_barang == 'tersedia' || $a->status_barang == 'Tersedia')
                                    ? 'bg-green-100 text-green-600 dark:bg-green-600 dark:text-white'
                                    : 'bg-red-100 text-red-600 dark:bg-red-600 dark:text-white' }}">
                                {{ ucfirst($a->status_barang) }}
                            </span>
                        </p>

                        <p class="mt-1 text-gray-700 dark:text-gray-300">
                            Jumlah: <strong>{{ $a->jumlah_barang }}</strong>
                        </p>
                    </div>

                    <!-- Tombol Pinjam -->
                    <a href="{{ route('pinjam.form', $a->id) }}" 
                       class="mt-4 block w-full text-center bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-4 rounded-lg transition">
                        Pinjam
                    </a>
                </div>
            </div>
            @empty
            <div class="col-span-3 text-center">
                <div class="p-4 bg-yellow-100 text-yellow-700 rounded-lg shadow">
                    ⚠️ Belum ada data alat olahraga.
                </div>
            </div>
            @endforelse
        </div>
    </div>
</x-app-layout>
