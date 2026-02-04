<x-app-layout>
    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
                <div>
                    <h1 class="text-2xl font-semibold text-gray-900">Laporan Statistik Harian</h1>
                    <p class="text-sm text-gray-500 mt-0.5">Ringkasan aktivitas peminjaman dan pengembalian hari ini.</p>
                </div>
                <a href="{{ route('petugas.dashboard') }}" class="text-blue-600 hover:text-blue-800 text-sm">← Kembali</a>
            </div>

            <!-- Stats Cards -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
                <!-- Total Peminjaman -->
                <div class="bg-white rounded-lg shadow p-4 border-l-4 border-blue-500">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-500 text-sm font-medium">Peminjaman Hari Ini</p>
                            <p class="text-3xl font-bold text-blue-600 mt-1">{{ $peminjaman_hari_ini }}</p>
                        </div>
                        <div class="text-4xl text-blue-200">📋</div>
                    </div>
                </div>

                <!-- Disetujui -->
                <div class="bg-white rounded-lg shadow p-4 border-l-4 border-green-500">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-500 text-sm font-medium">Disetujui Hari Ini</p>
                            <p class="text-3xl font-bold text-green-600 mt-1">{{ $disetujui_hari_ini }}</p>
                        </div>
                        <div class="text-4xl text-green-200">✓</div>
                    </div>
                </div>

                <!-- Ditolak -->
                <div class="bg-white rounded-lg shadow p-4 border-l-4 border-red-500">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-500 text-sm font-medium">Ditolak Hari Ini</p>
                            <p class="text-3xl font-bold text-red-600 mt-1">{{ $ditolak_hari_ini }}</p>
                        </div>
                        <div class="text-4xl text-red-200">✗</div>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <!-- Pengembalian -->
                <div class="bg-white rounded-lg shadow p-4 border-l-4 border-purple-500">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-500 text-sm font-medium">Pengembalian Hari Ini</p>
                            <p class="text-3xl font-bold text-purple-600 mt-1">{{ $pengembalian_hari_ini }}</p>
                        </div>
                        <div class="text-4xl text-purple-200">↩️</div>
                    </div>
                </div>

                <!-- Denda -->
                <div class="bg-white rounded-lg shadow p-4 border-l-4 border-red-500">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-500 text-sm font-medium">Total Denda Hari Ini</p>
                            <p class="text-3xl font-bold text-red-600 mt-1">Rp{{ number_format($denda_hari_ini, 0, ',', '.') }}</p>
                        </div>
                        <div class="text-4xl text-red-200">⚠️</div>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <!-- Grafik Peminjaman Bulanan -->
                <div class="bg-white rounded-lg shadow p-4">
                    <h2 class="text-lg font-semibold text-gray-900 mb-4">Peminjaman Per Hari (Bulan Ini)</h2>
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm">
                            <thead class="bg-gray-50 border-b">
                                <tr>
                                    <th class="px-3 py-2 text-left">Tanggal</th>
                                    <th class="px-3 py-2 text-right">Jumlah</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y">
                                @forelse($peminjaman_bulanan as $tanggal => $jumlah)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-3 py-2">{{ $tanggal }} {{ now()->format('M Y') }}</td>
                                    <td class="px-3 py-2 text-right font-medium">{{ $jumlah }}</td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="2" class="px-3 py-4 text-center text-gray-600">Tidak ada data</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Kondisi Pengembalian -->
                <div class="bg-white rounded-lg shadow p-4">
                    <h2 class="text-lg font-semibold text-gray-900 mb-4">Kondisi Pengembalian (Bulan Ini)</h2>
                    <div class="space-y-3">
                        @forelse($pengembalian_kondisi as $item)
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-2">
                                <div class="w-3 h-3 rounded-full
                                    {{ $item->kondisi_alat === 'baik' ? 'bg-green-500' : 
                                       ($item->kondisi_alat === 'rusak_ringan' ? 'bg-yellow-500' : 'bg-red-500') }}">
                                </div>
                                <span class="text-gray-700">{{ str_replace('_', ' ', ucfirst($item->kondisi_alat)) }}</span>
                            </div>
                            <span class="font-semibold text-gray-900">{{ $item->count }}</span>
                        </div>
                        @empty
                        <p class="text-gray-600 text-center py-4">Tidak ada data pengembalian bulan ini</p>
                        @endforelse
                    </div>
                </div>
            </div>

            <!-- Info Card -->
            <div class="mt-6 bg-blue-50 border border-blue-200 rounded-lg p-4">
                <p class="text-sm text-blue-700">
                    <strong>Catatan:</strong> Data ini menampilkan statistik untuk hari <strong>{{ now()->format('d M Y') }}</strong>. 
                    Grafik peminjaman dan kondisi pengembalian menampilkan data bulan <strong>{{ now()->format('M Y') }}</strong>.
                </p>
            </div>
        </div>
    </div>
</x-app-layout>
