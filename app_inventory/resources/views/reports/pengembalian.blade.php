<x-app-layout>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    <div class="flex justify-between items-center mb-6">
                        <h1 class="text-3xl font-bold text-gray-900">Laporan Pengembalian</h1>
                        <form method="POST" action="{{ route('reports.pengembalian.print') }}" class="flex gap-2">
                            @csrf
                            <button type="submit" class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg transition">
                                📄 Cetak PDF
                            </button>
                        </form>
                    </div>

                    <!-- Filter Form -->
                    <div class="bg-gray-50 p-4 rounded-lg mb-6">
                        <form method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Kondisi</label>
                                <select name="kondisi" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm">
                                    <option value="">Semua</option>
                                    <option value="baik">Baik</option>
                                    <option value="rusak_ringan">Rusak Ringan</option>
                                    <option value="rusak_berat">Rusak Berat</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Dari Tanggal</label>
                                <input type="date" name="dari_tanggal" value="{{ request('dari_tanggal') }}" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Sampai Tanggal</label>
                                <input type="date" name="sampai_tanggal" value="{{ request('sampai_tanggal') }}" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm">
                            </div>
                            <div class="flex items-end">
                                <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg transition">
                                    Filter
                                </button>
                            </div>
                        </form>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="min-w-full">
                            <thead class="bg-gray-100">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase">User</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase">Alat</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase">Tgl Pengembalian</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase">Kondisi</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase">Denda</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                @forelse($pengembalians as $pengembalian)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-6 py-4 font-medium text-gray-900">{{ $pengembalian->peminjaman->user->name }}</td>
                                    <td class="px-6 py-4 text-gray-600">{{ $pengembalian->peminjaman->alat->nama_alat }}</td>
                                    <td class="px-6 py-4 text-gray-600">{{ \Carbon\Carbon::parse($pengembalian->tgl_pengembalian)->format('d M Y') }}</td>
                                    <td class="px-6 py-4">
                                        <span class="px-3 py-1 rounded-full text-sm font-medium {{ $pengembalian->kondisi_alat === 'baik' ? 'bg-green-100 text-green-800' : ($pengembalian->kondisi_alat === 'rusak_ringan' ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800') }}">
                                            {{ ucfirst(str_replace('_', ' ', $pengembalian->kondisi_alat)) }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 font-semibold {{ $pengembalian->denda > 0 ? 'text-red-600' : 'text-gray-600' }}">
                                        Rp {{ number_format($pengembalian->denda, 0, ',', '.') }}
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-4 text-center text-gray-600">Belum ada data</td>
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
