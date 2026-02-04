<x-app-layout>
    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    <div class="flex justify-between items-center mb-6">
                        <h1 class="text-2xl font-bold text-gray-900">Detail Pengembalian</h1>
                        <a href="{{ route('pengembalian.index') }}" class="text-blue-600 hover:text-blue-800">← Kembali</a>
                    </div>

                    <div class="space-y-6">
                        <div class="border-b pb-4">
                            <h3 class="text-lg font-semibold text-gray-900 mb-3">Info Peminjaman</h3>
                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">User</label>
                                    <p class="mt-1 text-gray-900">{{ $pengembalian->peminjaman->user->name }}</p>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Alat</label>
                                    <p class="mt-1 text-gray-900">{{ $pengembalian->peminjaman->alat->nama_alat }}</p>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Jumlah Dipinjam</label>
                                    <p class="mt-1 text-gray-900">{{ $pengembalian->peminjaman->jumlah }}</p>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Tgl Peminjaman</label>
                                    <p class="mt-1 text-gray-900">{{ \Carbon\Carbon::parse($pengembalian->peminjaman->tgl_peminjaman)->format('d M Y') }}</p>
                                </div>
                            </div>
                        </div>

                        <div class="border-b pb-4">
                            <h3 class="text-lg font-semibold text-gray-900 mb-3">Info Pengembalian</h3>
                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Tgl Pengembalian</label>
                                    <p class="mt-1 text-gray-900">{{ \Carbon\Carbon::parse($pengembalian->tgl_pengembalian)->format('d M Y') }}</p>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Jumlah Dikembalikan</label>
                                    <p class="mt-1 text-gray-900">{{ $pengembalian->jumlah_dikembalikan }}</p>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Kondisi Alat</label>
                                    <p class="mt-1">
                                        <span class="px-3 py-1 rounded-full text-sm font-medium {{ $pengembalian->kondisi_alat === 'baik' ? 'bg-green-100 text-green-800' : ($pengembalian->kondisi_alat === 'rusak_ringan' ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800') }}">
                                            {{ ucfirst(str_replace('_', ' ', $pengembalian->kondisi_alat)) }}
                                        </span>
                                    </p>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Diterima Oleh</label>
                                    <p class="mt-1 text-gray-900">{{ $pengembalian->penerima->name }}</p>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Denda</label>
                                    <p class="mt-1 text-lg font-semibold {{ $pengembalian->denda > 0 ? 'text-red-600' : 'text-gray-900' }}">
                                        Rp {{ number_format($pengembalian->denda, 0, ',', '.') }}
                                    </p>
                                </div>
                            </div>
                        </div>

                        @if($pengembalian->catatan)
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Catatan</label>
                            <p class="mt-1 text-gray-600">{{ $pengembalian->catatan }}</p>
                        </div>
                        @endif

                        @if($pengembalian->keterangan_denda)
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Keterangan Denda</label>
                            <p class="mt-1 text-gray-600">{{ $pengembalian->keterangan_denda }}</p>
                        </div>
                        @endif
                    </div>

                    <div class="mt-6 flex gap-4">
                        <a href="{{ route('pengembalian.edit', $pengembalian) }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg transition">
                            Edit
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
