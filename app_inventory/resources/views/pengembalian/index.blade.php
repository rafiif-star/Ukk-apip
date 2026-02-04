<x-app-layout>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    <div class="flex justify-between items-center mb-6">
                        <h1 class="text-3xl font-bold text-gray-900">Daftar Pengembalian</h1>
                        <a href="{{ route('pengembalian.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg transition">
                            + Terima Pengembalian
                        </a>
                    </div>

                    @if(session('success'))
                    <div class="mb-4 bg-green-50 border border-green-200 rounded-lg p-4 text-green-700">
                        {{ session('success') }}
                    </div>
                    @endif

                    <div class="overflow-x-auto">
                        <table class="min-w-full">
                            <thead class="bg-gray-100">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase">User</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase">Alat</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase">Jumlah Dikembalikan</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase">Tgl Pengembalian</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase">Kondisi</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase">Denda</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                @forelse($pengembalians as $pengembalian)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-6 py-4 font-medium text-gray-900">{{ $pengembalian->peminjaman->user->name }}</td>
                                    <td class="px-6 py-4 text-gray-600">{{ $pengembalian->peminjaman->alat->nama_alat }}</td>
                                    <td class="px-6 py-4 text-gray-600">{{ $pengembalian->jumlah_dikembalikan }}</td>
                                    <td class="px-6 py-4 text-gray-600">{{ \Carbon\Carbon::parse($pengembalian->tgl_pengembalian)->format('d M Y') }}</td>
                                    <td class="px-6 py-4">
                                        <span class="px-3 py-1 rounded-full text-sm font-medium {{ $pengembalian->kondisi_alat === 'baik' ? 'bg-green-100 text-green-800' : ($pengembalian->kondisi_alat === 'rusak_ringan' ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800') }}">
                                            {{ ucfirst(str_replace('_', ' ', $pengembalian->kondisi_alat)) }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 font-semibold {{ $pengembalian->denda > 0 ? 'text-red-600' : 'text-gray-600' }}">
                                        Rp {{ number_format($pengembalian->denda, 0, ',', '.') }}
                                    </td>
                                    <td class="px-6 py-4 text-sm space-x-2">
                                        <a href="{{ route('pengembalian.show', $pengembalian) }}" class="text-blue-600 hover:text-blue-800">Detail</a>
                                        <a href="{{ route('pengembalian.edit', $pengembalian) }}" class="text-amber-600 hover:text-amber-800">Edit</a>
                                        <form action="{{ route('pengembalian.destroy', $pengembalian) }}" method="POST" style="display:inline;">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:text-red-800" onclick="return confirm('Yakin hapus?')">Hapus</button>
                                        </form>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="7" class="px-6 py-4 text-center text-gray-600">Belum ada pengembalian</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-6">
                        {{ $pengembalians->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
