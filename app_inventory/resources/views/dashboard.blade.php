<x-app-layout>
    <div class="py-10 bg-gray-50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <header class="mb-8">
                <div class="flex items-center justify-between">
                    <div>
                        <h1 class="text-3xl font-bold text-gray-900">Halo, {{ auth()->user()->name }}</h1>
                        <p class="text-sm text-gray-600 mt-1">Ringkasan aktivitas & quick actions untuk mengelola inventaris.</p>
                    </div>
                    <div class="flex items-center gap-3">
                        <a href="{{ route('peminjaman.create') }}" class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md shadow-sm">Ajukan Peminjaman</a>
                        <a href="{{ route('alat.index') }}" class="inline-flex items-center gap-2 bg-white border border-gray-200 text-gray-700 px-4 py-2 rounded-md shadow-sm">Lihat Alat</a>
                    </div>
                </div>
            </header>

            <section class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
                <div class="bg-white p-5 rounded-lg shadow-sm border border-gray-100">
                    <p class="text-gray-500 text-sm font-medium">Total Alat</p>
                    <p class="text-2xl font-bold text-blue-600 mt-2">{{ $totalAlat }}</p>
                </div>
                <div class="bg-white p-5 rounded-lg shadow-sm border border-gray-100">
                    <p class="text-gray-500 text-sm font-medium">Total Kategori</p>
                    <p class="text-2xl font-bold text-green-600 mt-2">{{ $kategoriCount }}</p>
                </div>
                <div class="bg-white p-5 rounded-lg shadow-sm border border-gray-100">
                    <p class="text-gray-500 text-sm font-medium">Peminjaman Menunggu</p>
                    <p class="text-2xl font-bold text-yellow-600 mt-2">{{ \App\Models\Peminjaman::where('status', 'menunggu')->count() }}</p>
                </div>
                <div class="bg-white p-5 rounded-lg shadow-sm border border-gray-100">
                    <p class="text-gray-500 text-sm font-medium">Peminjaman Aktif</p>
                    <p class="text-2xl font-bold text-purple-600 mt-2">{{ \App\Models\Peminjaman::where('status', 'disetujui')->count() }}</p>
                </div>
            </section>

            <section class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">
                <div class="lg:col-span-2 bg-white rounded-lg shadow-sm border border-gray-100 p-4">
                    <div class="flex items-center justify-between mb-4">
                        <h2 class="font-semibold text-gray-900">Daftar Alat Terbaru</h2>
                        <a href="{{ route('alat.index') }}" class="text-blue-600 hover:text-blue-800 text-sm font-medium">Lihat Semua →</a>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead class="bg-gray-50 border-b border-gray-100">
                                <tr>
                                    <th class="px-5 py-3 text-xs font-semibold text-gray-600">Nama Alat</th>
                                    <th class="px-5 py-3 text-xs font-semibold text-gray-600">Kategori</th>
                                    <th class="px-5 py-3 text-xs font-semibold text-gray-600">Stok</th>
                                    <th class="px-5 py-3 text-xs font-semibold text-gray-600">Kondisi</th>
                                    <th class="px-5 py-3 text-xs font-semibold text-gray-600 text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @forelse($alats as $alat)
                                <tr class="hover:bg-gray-50 transition-colors">
                                    <td class="px-5 py-3 text-sm font-medium text-gray-900">{{ $alat->nama_alat }}</td>
                                    <td class="px-5 py-3 text-sm"><span class="px-2 py-1 text-xs font-medium bg-indigo-100 text-indigo-700 rounded">{{ $alat->kategori->nama_kategori }}</span></td>
                                    <td class="px-5 py-3 text-sm"><span class="px-2 py-1 text-xs font-medium rounded {{ $alat->stok > 0 ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">{{ $alat->stok }}</span></td>
                                    <td class="px-5 py-3 text-sm"><span class="px-2 py-1 text-xs font-medium rounded {{ $alat->kondisi === 'baik' ? 'bg-green-100 text-green-700' : ($alat->kondisi === 'rusak' ? 'bg-yellow-100 text-yellow-700' : 'bg-red-100 text-red-700') }}">{{ ucfirst($alat->kondisi) }}</span></td>
                                    <td class="px-5 py-3 text-sm text-center"><a href="{{ route('alat.show', $alat) }}" class="text-blue-600 hover:text-blue-800 font-medium">Detail</a></td>
                                </tr>
                                @empty
                                <tr><td colspan="5" class="px-5 py-4 text-center text-gray-600 text-sm">Belum ada alat</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <div class="px-5 py-3 border-t border-gray-100">{{ $alats->links() }}</div>
                </div>

                <aside class="bg-white rounded-lg shadow-sm border border-gray-100 p-4">
                    <h3 class="font-semibold text-gray-900 mb-3">Aksi Cepat</h3>
                    <div class="space-y-2">
                        <a href="{{ route('peminjaman.create') }}" class="block w-full text-left px-4 py-2 bg-blue-50 hover:bg-blue-100 text-blue-700 rounded-md">Ajukan Peminjaman</a>
                        <a href="{{ route('peminjaman.index') }}" class="block w-full text-left px-4 py-2 bg-gray-50 hover:bg-gray-100 rounded-md">Riwayat Peminjaman</a>
                        <a href="{{ route('reports.my-loans') }}" class="block w-full text-left px-4 py-2 bg-gray-50 hover:bg-gray-100 rounded-md">Peminjaman Saya</a>
                    </div>
                </aside>
            </section>
        </div>
    </div>
</x-app-layout>