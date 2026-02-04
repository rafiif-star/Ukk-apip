<x-app-layout>
    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="mb-4 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
                <div>
                    <h1 class="text-xl font-semibold text-gray-900">Laporan Peminjaman</h1>
                    <p class="text-sm text-gray-500 mt-0.5">Ringkasan dan daftar peminjaman — gunakan filter atau pencarian untuk mempersempit hasil.</p>
                </div>
                <div class="flex items-center gap-3">
                    <a href="{{ route('peminjaman.create') }}" class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md text-sm">+ Ajukan Peminjaman</a>
                </div>
            </div>

            @if(session('success'))
            <div class="mb-4 bg-green-50 border border-green-200 rounded-lg p-4 text-green-700">
                {{ session('success') }}
            </div>
            @endif

            <div class="bg-white shadow sm:rounded-lg p-3">
                <div class="flex flex-col md:flex-row md:items-center gap-2 mb-3">
                    <div class="flex items-center gap-2 flex-wrap">
                        @if(auth()->user()->isAdmin() || auth()->user()->isPetugas())
                        <a href="{{ route('peminjaman.index', ['filter' => 'menunggu']) }}" class="px-3 py-1 rounded-md text-sm font-medium {{ (isset($filter) && $filter === 'menunggu') ? 'bg-yellow-100 text-yellow-800' : 'bg-yellow-50 text-yellow-700' }}">Menunggu</a>
                        <a href="{{ route('peminjaman.index', ['filter' => 'disetujui']) }}" class="px-3 py-1 rounded-md text-sm font-medium {{ (isset($filter) && $filter === 'disetujui') ? 'bg-green-100 text-green-800' : 'bg-green-50 text-green-700' }}">Disetujui</a>
                        <a href="{{ route('peminjaman.index') }}" class="px-3 py-1 rounded-md text-sm font-medium {{ empty($filter) ? 'bg-gray-100 text-gray-900' : 'bg-gray-50 text-gray-700' }}">Semua</a>
                        @endif
                    </div>

                    <div class="ml-auto w-full md:w-auto">
                        <form action="{{ route('peminjaman.index') }}" method="GET" class="flex items-center gap-2">
                            <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari user, alat..." class="flex-1 md:w-56 px-2 py-1 border rounded-md text-sm focus:ring-1 focus:ring-blue-300" />
                            <button class="px-2 py-1 bg-blue-600 text-white rounded-md text-sm">Cari</button>
                        </form>
                    </div>
                </div>

                <!-- Desktop table -->
                <div class="hidden md:block overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-3 py-2 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">User</th>
                                <th class="px-3 py-2 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Alat</th>
                                <th class="px-3 py-2 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Jumlah</th>
                                <th class="px-3 py-2 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Tgl Pinjam</th>
                                <th class="px-3 py-2 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Tgl Kembali</th>
                                <th class="px-3 py-2 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Status</th>
                                <th class="px-3 py-2 text-right text-xs font-semibold text-gray-600 uppercase tracking-wider">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-100">
                            @forelse($peminjamans as $peminjaman)
                            <tr class="hover:bg-gray-50">
                                <td class="px-3 py-2 text-sm font-medium text-gray-900">{{ $peminjaman->user->name }}</td>
                                <td class="px-3 py-2 text-sm text-gray-700">{{ $peminjaman->alat->nama_alat }}</td>
                                <td class="px-3 py-2 text-sm text-gray-700">{{ $peminjaman->jumlah }}</td>
                                <td class="px-3 py-2 text-sm text-gray-700">{{ \Carbon\Carbon::parse($peminjaman->tgl_peminjaman)->format('d M Y') }}</td>
                                <td class="px-3 py-2 text-sm text-gray-700">{{ \Carbon\Carbon::parse($peminjaman->tgl_rencana_kembali)->format('d M Y') }}</td>
                                <td class="px-3 py-2">
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold
                                        {{ $peminjaman->status === 'menunggu' ? 'bg-yellow-100 text-yellow-800' : 
                                           ($peminjaman->status === 'disetujui' ? 'bg-green-100 text-green-800' :
                                           ($peminjaman->status === 'ditolak' ? 'bg-red-100 text-red-800' : 'bg-blue-100 text-blue-800')) }}">
                                        {{ ucfirst($peminjaman->status) }}
                                    </span>
                                </td>
                                <td class="px-3 py-2 text-right text-sm">
                                    <div class="flex items-center justify-end gap-2">
                                        <a href="{{ route('peminjaman.show', $peminjaman) }}" class="text-blue-600 hover:text-blue-800">Detail</a>
                                        @if($peminjaman->status === 'disetujui' && $peminjaman->user_id === auth()->id() && !$peminjaman->pengembalian)
                                        <a href="{{ route('my.pengembalian.create', ['peminjaman' => $peminjaman->id_peminjaman]) }}" class="text-indigo-600 hover:text-indigo-800">Ajukan Pengembalian</a>
                                        @endif
                                        @if($peminjaman->status === 'menunggu' && $peminjaman->user_id === auth()->id())
                                        <a href="{{ route('peminjaman.edit', $peminjaman) }}" class="text-amber-600 hover:text-amber-800">Edit</a>
                                        <form action="{{ route('peminjaman.destroy', $peminjaman) }}" method="POST" style="display:inline;">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:text-red-800 text-sm" onclick="return confirm('Yakin hapus?')">Hapus</button>
                                        </form>
                                        @endif
                                        @if((auth()->user()->isAdmin() || auth()->user()->isPetugas()) && $peminjaman->status === 'menunggu')
                                        <form action="{{ route('peminjaman.approve', $peminjaman) }}" method="POST" style="display:inline;">
                                            @csrf
                                            <button type="submit" class="text-green-600 hover:text-green-800 text-sm" onclick="return confirm('Setujui peminjaman ini?')">Setuju</button>
                                        </form>
                                        <form action="{{ route('peminjaman.reject', $peminjaman) }}" method="POST" style="display:inline;">
                                            @csrf
                                            <button type="submit" class="text-red-600 hover:text-red-800 text-sm" onclick="return confirm('Tolak peminjaman ini?')">Tolak</button>
                                        </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="7" class="px-4 py-8 text-center text-gray-600">Belum ada peminjaman</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Mobile cards -->
                <div class="md:hidden space-y-2">
                    @forelse($peminjamans as $peminjaman)
                    <div class="border rounded-lg p-2 bg-white shadow-sm">
                        <div class="flex items-start justify-between gap-2">
                            <div>
                                <div class="text-sm font-medium text-gray-900">{{ $peminjaman->user->name }}</div>
                                <div class="text-sm text-gray-700">{{ $peminjaman->alat->nama_alat }} • Jumlah: {{ $peminjaman->jumlah }}</div>
                                <div class="text-xs text-gray-500 mt-0.5">{{ \Carbon\Carbon::parse($peminjaman->tgl_peminjaman)->format('d M Y') }} — {{ \Carbon\Carbon::parse($peminjaman->tgl_rencana_kembali)->format('d M Y') }}</div>
                            </div>
                            <div class="text-right">
                                <div>
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-semibold
                                        {{ $peminjaman->status === 'menunggu' ? 'bg-yellow-100 text-yellow-800' : 
                                           ($peminjaman->status === 'disetujui' ? 'bg-green-100 text-green-800' :
                                           ($peminjaman->status === 'ditolak' ? 'bg-red-100 text-red-800' : 'bg-blue-100 text-blue-800')) }}">{{ ucfirst($peminjaman->status) }}</span>
                                </div>
                                <div class="mt-1 flex flex-col items-end gap-1 text-xs">
                                    <a href="{{ route('peminjaman.show', $peminjaman) }}" class="text-blue-600">Detail</a>
                                    @if($peminjaman->status === 'disetujui' && $peminjaman->user_id === auth()->id() && !$peminjaman->pengembalian)
                                    <a href="{{ route('my.pengembalian.create', ['peminjaman' => $peminjaman->id_peminjaman]) }}" class="text-indigo-600">Ajukan Pengembalian</a>
                                    @endif
                                    @if($peminjaman->status === 'menunggu' && $peminjaman->user_id === auth()->id())
                                    <a href="{{ route('peminjaman.edit', $peminjaman) }}" class="text-amber-600">Edit</a>
                                    <form action="{{ route('peminjaman.destroy', $peminjaman) }}" method="POST" style="display:inline;">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="text-red-600 text-sm" onclick="return confirm('Yakin hapus?')">Hapus</button>
                                    </form>
                                    @endif
                                </div>
                            </div>
                        </div>
                        @if((auth()->user()->isAdmin() || auth()->user()->isPetugas()) && $peminjaman->status === 'menunggu')
                        <div class="mt-2 flex items-center gap-2">
                            <form action="{{ route('peminjaman.approve', $peminjaman) }}" method="POST">
                                @csrf
                                <button type="submit" class="px-2 py-1 bg-green-600 text-white rounded-md text-xs" onclick="return confirm('Setujui peminjaman ini?')">Setuju</button>
                            </form>
                            <form action="{{ route('peminjaman.reject', $peminjaman) }}" method="POST">
                                @csrf
                                <button type="submit" class="px-2 py-1 bg-red-600 text-white rounded-md text-xs" onclick="return confirm('Tolak peminjaman ini?')">Tolak</button>
                            </form>
                        </div>
                        @endif
                    </div>
                    @empty
                    <div class="py-8 text-center text-gray-600">Belum ada peminjaman</div>
                    @endforelse
                </div>

                <div class="mt-4">{{ $peminjamans->withQueryString()->links() }}</div>
            </div>
        </div>
    </div>
</x-app-layout>
