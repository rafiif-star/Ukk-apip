<x-app-layout>
    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="mb-4 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
                <div>
                    <h1 class="text-2xl font-semibold text-gray-900">Laporan Peminjaman</h1>
                    <p class="text-sm text-gray-500 mt-0.5">Lihat riwayat dan filter data peminjaman alat.</p>
                </div>
                <a href="{{ route('petugas.dashboard') }}" class="text-blue-600 hover:text-blue-800 text-sm">← Kembali</a>
            </div>

            <div class="bg-white shadow sm:rounded-lg p-3">
                <!-- Filter Form -->
                <div class="grid grid-cols-1 md:grid-cols-4 gap-2 mb-3">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                        <select name="status" form="filter-form" class="w-full px-2 py-1 border border-gray-300 rounded-md text-sm">
                            <option value="">Semua</option>
                            <option value="menunggu" {{ request('status') == 'menunggu' ? 'selected' : '' }}>Menunggu</option>
                            <option value="disetujui" {{ request('status') == 'disetujui' ? 'selected' : '' }}>Disetujui</option>
                            <option value="ditolak" {{ request('status') == 'ditolak' ? 'selected' : '' }}>Ditolak</option>
                            <option value="dikembalikan" {{ request('status') == 'dikembalikan' ? 'selected' : '' }}>Dikembalikan</option>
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

                <!-- Desktop Table -->
                <div class="hidden md:block overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-3 py-2 text-left text-xs font-semibold text-gray-600 uppercase">User</th>
                                <th class="px-3 py-2 text-left text-xs font-semibold text-gray-600 uppercase">Alat</th>
                                <th class="px-3 py-2 text-left text-xs font-semibold text-gray-600 uppercase">Jumlah</th>
                                <th class="px-3 py-2 text-left text-xs font-semibold text-gray-600 uppercase">Tgl Pinjam</th>
                                <th class="px-3 py-2 text-left text-xs font-semibold text-gray-600 uppercase">Tgl Rencana Kembali</th>
                                <th class="px-3 py-2 text-left text-xs font-semibold text-gray-600 uppercase">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse($peminjamans as $peminjaman)
                            <tr class="hover:bg-gray-50">
                                <td class="px-3 py-2 text-sm font-medium text-gray-900">{{ $peminjaman->user->name }}</td>
                                <td class="px-3 py-2 text-sm text-gray-700">{{ $peminjaman->alat->nama_alat }}</td>
                                <td class="px-3 py-2 text-sm text-gray-700">{{ $peminjaman->jumlah }}</td>
                                <td class="px-3 py-2 text-sm text-gray-700">{{ \Carbon\Carbon::parse($peminjaman->tgl_peminjaman)->format('d M Y') }}</td>
                                <td class="px-3 py-2 text-sm text-gray-700">{{ \Carbon\Carbon::parse($peminjaman->tgl_rencana_kembali)->format('d M Y') }}</td>
                                <td class="px-3 py-2">
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-semibold
                                        {{ $peminjaman->status === 'menunggu' ? 'bg-yellow-100 text-yellow-800' : 
                                           ($peminjaman->status === 'disetujui' ? 'bg-green-100 text-green-800' :
                                           ($peminjaman->status === 'ditolak' ? 'bg-red-100 text-red-800' : 'bg-blue-100 text-blue-800')) }}">
                                        {{ ucfirst($peminjaman->status) }}
                                    </span>
                                </td>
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
                    @forelse($peminjamans as $peminjaman)
                    <div class="border rounded-lg p-2 bg-white shadow-sm">
                        <div class="flex items-start justify-between gap-2">
                            <div>
                                <div class="text-sm font-medium text-gray-900">{{ $peminjaman->user->name }}</div>
                                <div class="text-sm text-gray-700">{{ $peminjaman->alat->nama_alat }} • {{ $peminjaman->jumlah }}</div>
                                <div class="text-xs text-gray-500 mt-0.5">{{ \Carbon\Carbon::parse($peminjaman->tgl_peminjaman)->format('d M Y') }} — {{ \Carbon\Carbon::parse($peminjaman->tgl_rencana_kembali)->format('d M Y') }}</div>
                            </div>
                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-semibold
                                {{ $peminjaman->status === 'menunggu' ? 'bg-yellow-100 text-yellow-800' : 
                                   ($peminjaman->status === 'disetujui' ? 'bg-green-100 text-green-800' :
                                   ($peminjaman->status === 'ditolak' ? 'bg-red-100 text-red-800' : 'bg-blue-100 text-blue-800')) }}">
                                {{ ucfirst($peminjaman->status) }}
                            </span>
                        </div>
                    </div>
                    @empty
                    <div class="py-6 text-center text-gray-600 text-sm">Tidak ada data</div>
                    @endforelse
                </div>

                <div class="mt-4">{{ $peminjamans->links() }}</div>
            </div>
        </div>
    </div>
</x-app-layout>
