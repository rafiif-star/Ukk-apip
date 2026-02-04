<x-app-layout>
    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="mb-4 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
                <div>
                    <h1 class="text-2xl font-semibold text-gray-900">Persetujuan Peminjaman</h1>
                    <p class="text-sm text-gray-500 mt-0.5">Tinjau dan setujui/tolak permintaan peminjaman alat.</p>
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
                    <a href="{{ route('petugas.persetujuan.index', ['filter' => 'menunggu']) }}" class="px-3 py-1 rounded-md text-sm font-medium {{ ($filter === 'menunggu') ? 'bg-yellow-100 text-yellow-800' : 'bg-yellow-50 text-yellow-700' }}">Menunggu</a>
                    <a href="{{ route('petugas.persetujuan.index', ['filter' => 'disetujui']) }}" class="px-3 py-1 rounded-md text-sm font-medium {{ ($filter === 'disetujui') ? 'bg-green-100 text-green-800' : 'bg-green-50 text-green-700' }}">Disetujui</a>
                    <a href="{{ route('petugas.persetujuan.index', ['filter' => 'ditolak']) }}" class="px-3 py-1 rounded-md text-sm font-medium {{ ($filter === 'ditolak') ? 'bg-red-100 text-red-800' : 'bg-red-50 text-red-700' }}">Ditolak</a>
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
                                <th class="px-3 py-2 text-left text-xs font-semibold text-gray-600 uppercase">Status</th>
                                <th class="px-3 py-2 text-right text-xs font-semibold text-gray-600 uppercase">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse($peminjamans as $peminjaman)
                            <tr class="hover:bg-gray-50">
                                <td class="px-3 py-2 text-sm font-medium text-gray-900">{{ $peminjaman->user->name }}</td>
                                <td class="px-3 py-2 text-sm text-gray-700">{{ $peminjaman->alat->nama_alat }}</td>
                                <td class="px-3 py-2 text-sm text-gray-700">{{ $peminjaman->jumlah }}</td>
                                <td class="px-3 py-2 text-sm text-gray-700">{{ \Carbon\Carbon::parse($peminjaman->tgl_peminjaman)->format('d M Y') }}</td>
                                <td class="px-3 py-2">
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-semibold
                                        {{ $peminjaman->status === 'menunggu' ? 'bg-yellow-100 text-yellow-800' : 
                                           ($peminjaman->status === 'disetujui' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800') }}">
                                        {{ ucfirst($peminjaman->status) }}
                                    </span>
                                </td>
                                <td class="px-3 py-2 text-right text-sm">
                                    @if($peminjaman->status === 'menunggu')
                                    <div class="flex items-center justify-end gap-3">
                                        <a href="{{ route('petugas.persetujuan.show', $peminjaman) }}" class="text-blue-600 hover:text-blue-800">Detail</a>
                                        <form action="{{ route('petugas.persetujuan.approve', $peminjaman) }}" method="POST" style="display:inline;">
                                            @csrf
                                            <button type="submit" class="text-green-600 hover:text-green-800 text-sm" onclick="return confirm('Setujui peminjaman ini?')">Setuju</button>
                                        </form>
                                        <form action="{{ route('petugas.persetujuan.reject', $peminjaman) }}" method="POST" style="display:inline;">
                                            @csrf
                                            <button type="submit" class="text-red-600 hover:text-red-800 text-sm" onclick="return confirm('Tolak peminjaman ini?')">Tolak</button>
                                        </form>
                                    </div>
                                    @else
                                    <a href="{{ route('petugas.persetujuan.show', $peminjaman) }}" class="text-blue-600 hover:text-blue-800">Detail</a>
                                    @endif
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
                        <div class="flex items-start justify-between gap-2 mb-1">
                            <div>
                                <div class="text-sm font-medium text-gray-900">{{ $peminjaman->user->name }}</div>
                                <div class="text-sm text-gray-700">{{ $peminjaman->alat->nama_alat }} ({{ $peminjaman->jumlah }})</div>
                                <div class="text-xs text-gray-500 mt-0.5">{{ \Carbon\Carbon::parse($peminjaman->tgl_peminjaman)->format('d M Y') }}</div>
                            </div>
                            <div class="text-right">
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-semibold
                                    {{ $peminjaman->status === 'menunggu' ? 'bg-yellow-100 text-yellow-800' : 
                                       ($peminjaman->status === 'disetujui' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800') }}">
                                    {{ ucfirst($peminjaman->status) }}
                                </span>
                            </div>
                        </div>
                        <a href="{{ route('petugas.persetujuan.show', $peminjaman) }}" class="text-blue-600 hover:text-blue-800 text-xs mt-2 inline-block">Lihat Detail →</a>
                        @if($peminjaman->status === 'menunggu')
                        <div class="mt-2 flex items-center gap-2">
                            <form action="{{ route('petugas.persetujuan.approve', $peminjaman) }}" method="POST">
                                @csrf
                                <button type="submit" class="px-2 py-1 bg-green-600 text-white rounded-md text-xs" onclick="return confirm('Setujui peminjaman ini?')">Setuju</button>
                            </form>
                            <form action="{{ route('petugas.persetujuan.reject', $peminjaman) }}" method="POST">
                                @csrf
                                <button type="submit" class="px-2 py-1 bg-red-600 text-white rounded-md text-xs" onclick="return confirm('Tolak peminjaman ini?')">Tolak</button>
                            </form>
                        </div>
                        @endif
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
