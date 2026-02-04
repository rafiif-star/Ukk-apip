<x-app-layout>
    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="mb-4 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
                <div>
                    <h1 class="text-2xl font-semibold text-gray-900">Pemantauan Pengembalian</h1>
                    <p class="text-sm text-gray-500 mt-0.5">Catat dan terima pengembalian alat dari peminjam.</p>
                </div>
                <a href="{{ route('petugas.dashboard') }}" class="text-blue-600 hover:text-blue-800 text-sm">← Kembali</a>
            </div>

            @if(session('success'))
            <div class="mb-4 bg-green-50 border border-green-200 rounded-lg p-3 text-green-700 text-sm">
                {{ session('success') }}
            </div>
            @endif

            <div class="bg-white shadow sm:rounded-lg p-3">
                <!-- Filter Tabs -->
                <div class="flex items-center gap-2 flex-wrap mb-3">
                    <a href="{{ route('petugas.pengembalian.index', ['filter' => 'pending']) }}" class="px-3 py-1 rounded-md text-sm font-medium {{ ($filter === 'pending') ? 'bg-blue-100 text-blue-800' : 'bg-blue-50 text-blue-700' }}">Menunggu Diterima</a>
                    <a href="{{ route('petugas.pengembalian.index', ['filter' => 'completed']) }}" class="px-3 py-1 rounded-md text-sm font-medium {{ ($filter === 'completed') ? 'bg-green-100 text-green-800' : 'bg-green-50 text-green-700' }}">Sudah Diterima</a>
                </div>

                <!-- Desktop Table -->
                <div class="hidden md:block overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-3 py-2 text-left text-xs font-semibold text-gray-600 uppercase">Peminjam</th>
                                <th class="px-3 py-2 text-left text-xs font-semibold text-gray-600 uppercase">Alat</th>
                                <th class="px-3 py-2 text-left text-xs font-semibold text-gray-600 uppercase">Tgl Pengembalian</th>
                                <th class="px-3 py-2 text-left text-xs font-semibold text-gray-600 uppercase">Kondisi</th>
                                <th class="px-3 py-2 text-left text-xs font-semibold text-gray-600 uppercase">Denda</th>
                                <th class="px-3 py-2 text-right text-xs font-semibold text-gray-600 uppercase">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse($pengembalians as $pengembalian)
                            <tr class="hover:bg-gray-50">
                                <td class="px-3 py-2 text-sm font-medium text-gray-900">{{ $pengembalian->peminjaman->user->name }}</td>
                                <td class="px-3 py-2 text-sm text-gray-700">{{ $pengembalian->peminjaman->alat->nama_alat }}</td>
                                <td class="px-3 py-2 text-sm text-gray-700">{{ \Carbon\Carbon::parse($pengembalian->tgl_pengembalian)->format('d M Y') ?? 'Belum diserahkan' }}</td>
                                <td class="px-3 py-2 text-sm">
                                    @if($pengembalian->kondisi_alat)
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-semibold
                                            {{ $pengembalian->kondisi_alat === 'baik' ? 'bg-green-100 text-green-800' : 
                                               ($pengembalian->kondisi_alat === 'rusak_ringan' ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800') }}">
                                            {{ str_replace('_', ' ', ucfirst($pengembalian->kondisi_alat)) }}
                                        </span>
                                    @else
                                        <span class="text-gray-500">-</span>
                                    @endif
                                </td>
                                <td class="px-3 py-2 text-sm text-gray-700">
                                    @if($pengembalian->denda)
                                        Rp{{ number_format($pengembalian->denda, 0, ',', '.') }}
                                    @else
                                        -
                                    @endif
                                </td>
                                <td class="px-3 py-2 text-right text-sm">
                                    <a href="{{ route('petugas.pengembalian.show', $pengembalian) }}" class="text-blue-600 hover:text-blue-800">{{ is_null($pengembalian->diterima_oleh) ? 'Terima' : 'Lihat' }}</a>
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
                    @forelse($pengembalians as $pengembalian)
                    <div class="border rounded-lg p-2 bg-white shadow-sm">
                        <div class="flex items-start justify-between gap-2 mb-1">
                            <div>
                                <div class="text-sm font-medium text-gray-900">{{ $pengembalian->peminjaman->user->name }}</div>
                                <div class="text-sm text-gray-700">{{ $pengembalian->peminjaman->alat->nama_alat }}</div>
                                <div class="text-xs text-gray-500 mt-0.5">{{ \Carbon\Carbon::parse($pengembalian->tgl_pengembalian)->format('d M Y') ?? 'Belum diserahkan' }}</div>
                            </div>
                            @if($pengembalian->kondisi_alat)
                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-semibold
                                {{ $pengembalian->kondisi_alat === 'baik' ? 'bg-green-100 text-green-800' : 
                                   ($pengembalian->kondisi_alat === 'rusak_ringan' ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800') }}">
                                {{ str_replace('_', ' ', ucfirst($pengembalian->kondisi_alat)) }}
                            </span>
                            @endif
                        </div>
                        <a href="{{ route('petugas.pengembalian.show', $pengembalian) }}" class="text-blue-600 hover:text-blue-800 text-xs mt-2 inline-block">{{ is_null($pengembalian->diterima_oleh) ? 'Terima Sekarang →' : 'Lihat Detail →' }}</a>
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
