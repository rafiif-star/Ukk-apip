<x-app-layout>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    <h1 class="text-3xl font-bold text-gray-900 mb-6">Peminjaman Saya</h1>

                    @if(session('success'))
                    <div class="mb-4 bg-green-50 border border-green-200 rounded-lg p-4 text-green-700">
                        {{ session('success') }}
                    </div>
                    @endif

                    <div class="overflow-x-auto">
                        <table class="min-w-full">
                            <thead class="bg-gray-100">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase">Alat</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase">Jumlah</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase">Tgl Peminjaman</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase">Tgl Rencana Kembali</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase">Status</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                @forelse($peminjamans as $peminjaman)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-6 py-4 font-medium text-gray-900">{{ $peminjaman->alat->nama_alat }}</td>
                                    <td class="px-6 py-4 text-gray-600">{{ $peminjaman->jumlah }}</td>
                                    <td class="px-6 py-4 text-gray-600">{{ \Carbon\Carbon::parse($peminjaman->tgl_peminjaman)->format('d M Y') }}</td>
                                    <td class="px-6 py-4 text-gray-600">{{ \Carbon\Carbon::parse($peminjaman->tgl_rencana_kembali)->format('d M Y') }}</td>
                                    <td class="px-6 py-4">
                                        <span class="px-3 py-1 rounded-full text-sm font-medium {{ $peminjaman->status === 'menunggu' ? 'bg-yellow-100 text-yellow-800' : ($peminjaman->status === 'disetujui' ? 'bg-green-100 text-green-800' : ($peminjaman->status === 'ditolak' ? 'bg-red-100 text-red-800' : 'bg-blue-100 text-blue-800')) }}">
                                            {{ ucfirst($peminjaman->status) }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 text-sm">
                                        <a href="{{ route('peminjaman.show', $peminjaman) }}" class="text-blue-600 hover:text-blue-800">Detail</a>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="6" class="px-6 py-4 text-center text-gray-600">Anda belum membuat peminjaman</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-6">
                        {{ $peminjamans->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
