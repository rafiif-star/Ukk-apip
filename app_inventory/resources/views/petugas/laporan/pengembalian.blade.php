<x-app-layout>
    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="mb-4 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
                <div>
                    <h1 class="text-2xl font-semibold text-gray-900">Laporan Pengembalian</h1>
                    <p class="text-sm text-gray-500 mt-0.5">Lihat riwayat dan filter data pengembalian alat.</p>
                </div>
                <a href="{{ route('petugas.dashboard') }}" class="text-blue-600 hover:text-blue-800 text-sm">← Kembali</a>
            </div>

            <div class="bg-white shadow sm:rounded-lg p-3">
                <!-- Filter Form -->
                <div class="grid grid-cols-1 md:grid-cols-4 gap-2 mb-3">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Kondisi</label>
                        <select name="kondisi" form="filter-form" class="w-full px-2 py-1 border border-gray-300 rounded-md text-sm">
                            <option value="">Semua</option>
                            <option value="baik" {{ request('kondisi') == 'baik' ? 'selected' : '' }}>Baik</option>
                            <option value="rusak_ringan" {{ request('kondisi') == 'rusak_ringan' ? 'selected' : '' }}>Rusak Ringan</option>
                            <option value="rusak_berat" {{ request('kondisi') == 'rusak_berat' ? 'selected' : '' }}>Rusak Berat</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Dari Tanggal</label>
                        <input type="date" name="dari_tanggal" form="filter-form" value="{{ request('dari_tanggal') }}" class="w-full px-2 py-1 border border-gray-300 rounded-md text-sm">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Sampai Tanggal</label>
                        <input type="date" name="sampai_tanggal" form="filter-form" value="{{ request('sampai_tanggal') }}" class="w-full px-2 py-1 border border-gray-300 rounded-md text-sm">
                    </div>
                    <div class="flex items-end">
                        <form id="filter-form" method="GET" class="w-full">
                            <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md text-sm">Filter</button>
                        </form>
                    </div>
                </div>

                <!-- Summary -->
                @if($total_denda > 0)
                <div class="mb-3 bg-red-50 border border-red-200 rounded-lg p-3">
                    <p class="text-sm text-red-700 font-medium">Total Denda: Rp{{ number_format($total_denda, 0, ',', '.') }}</p>
                </div>
                @endif

                <!-- Desktop Table -->
                <div class="hidden md:block overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-3 py-2 text-left text-xs font-semibold text-gray-600 uppercase">Peminjam</th>
                                <th class="px-3 py-2 text-left text-xs font-semibold text-gray-600 uppercase">Alat</th>
                                <th class="px-3 py-2 text-left text-xs font-semibold text-gray-600 uppercase">Tgl Kembali</th>
                                <th class="px-3 py-2 text-left text-xs font-semibold text-gray-600 uppercase">Kondisi</th>
                                <th class="px-3 py-2 text-left text-xs font-semibold text-gray-600 uppercase">Denda</th>
                                <th class="px-3 py-2 text-left text-xs font-semibold text-gray-600 uppercase">Diterima Oleh</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse($pengembalians as $pengembalian)
                            <tr class="hover:bg-gray-50">
                                <td class="px-3 py-2 text-sm font-medium text-gray-900">{{ $pengembalian->peminjaman->user->name }}</td>
                                <td class="px-3 py-2 text-sm text-gray-700">{{ $pengembalian->peminjaman->alat->nama_alat }}</td>
                                <td class="px-3 py-2 text-sm text-gray-700">{{ \Carbon\Carbon::parse($pengembalian->tgl_pengembalian)->format('d M Y') }}</td>
                                <td class="px-3 py-2 text-sm">
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-semibold
                                        {{ $pengembalian->kondisi_alat === 'baik' ? 'bg-green-100 text-green-800' : 
                                           ($pengembalian->kondisi_alat === 'rusak_ringan' ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800') }}">
                                        {{ str_replace('_', ' ', ucfirst($pengembalian->kondisi_alat)) }}
                                    </span>
                                </td>
                                <td class="px-3 py-2 text-sm text-gray-700">
                                    @if($pengembalian->denda > 0)
                                        Rp{{ number_format($pengembalian->denda, 0, ',', '.') }}
                                    @else
                                        -
                                    @endif
                                </td>
                                <td class="px-3 py-2 text-sm text-gray-700">{{ $pengembalian->penerima->name ?? '-' }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="px-3 py-4 text-center text-gray-600 text-sm">Tidak ada data</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Mobile Cards -->
                <div class="md:hidden space-y-2">
                    @forelse($pengembalians as $pengembalian)
                    <div class="border rounded-lg p-2 bg-white shadow-sm">
                        <div class="flex items-start justify-between gap-2">
                            <div>
                                <div class="text-sm font-medium text-gray-900">{{ $pengembalian->peminjaman->user->name }}</div>
                                <div class="text-sm text-gray-700">{{ $pengembalian->peminjaman->alat->nama_alat }}</div>
                                <div class="text-xs text-gray-500 mt-0.5">{{ \Carbon\Carbon::parse($pengembalian->tgl_pengembalian)->format('d M Y') }}</div>
                                @if($pengembalian->denda > 0)
                                <div class="text-xs text-red-600 mt-1"><strong>Denda:</strong> Rp{{ number_format($pengembalian->denda, 0, ',', '.') }}</div>
                                @endif
                            </div>
                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-semibold
                                {{ $pengembalian->kondisi_alat === 'baik' ? 'bg-green-100 text-green-800' : 
                                   ($pengembalian->kondisi_alat === 'rusak_ringan' ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800') }}">
                                {{ str_replace('_', ' ', ucfirst($pengembalian->kondisi_alat)) }}
                            </span>
                        </div>
                    </div>
                    @empty
                    <div class="py-6 text-center text-gray-600 text-sm">Tidak ada data</div>
                    @endforelse
                </div>

                <div class="mt-4">{{ $pengembalians->links() }}</div>
            </div>
        </div>
    </div>
</x-app-layout>
