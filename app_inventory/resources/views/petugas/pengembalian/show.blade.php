<x-app-layout>
    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <a href="{{ route('petugas.pengembalian.index') }}" class="text-blue-600 hover:text-blue-800 text-sm mb-4 inline-block">← Kembali ke Daftar</a>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-4">
                <!-- Main Detail -->
                <div class="lg:col-span-2">
                    <div class="bg-white rounded-lg shadow overflow-hidden">
                        <div class="bg-gradient-to-r from-blue-600 to-blue-700 px-6 py-4">
                            <h1 class="text-2xl font-bold text-white">Detail Pengembalian</h1>
                            <p class="text-blue-100 text-sm mt-1">ID: {{ $pengembalian->id_pengembalian }}</p>
                        </div>

                        <div class="p-6">
                            <!-- Informasi Peminjam -->
                            <div class="mb-6">
                                <h2 class="text-lg font-semibold text-gray-900 mb-3">Informasi Peminjam</h2>
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    <div>
                                        <label class="text-sm text-gray-600">Nama</label>
                                        <p class="font-medium text-gray-900">{{ $pengembalian->peminjaman->user->name }}</p>
                                    </div>
                                    <div>
                                        <label class="text-sm text-gray-600">Email</label>
                                        <p class="font-medium text-gray-900">{{ $pengembalian->peminjaman->user->email }}</p>
                                    </div>
                                </div>
                            </div>

                            <hr class="my-6">

                            <!-- Informasi Alat -->
                            <div class="mb-6">
                                <h2 class="text-lg font-semibold text-gray-900 mb-3">Informasi Alat</h2>
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    <div>
                                        <label class="text-sm text-gray-600">Nama Alat</label>
                                        <p class="font-medium text-gray-900">{{ $pengembalian->peminjaman->alat->nama_alat }}</p>
                                    </div>
                                    <div>
                                        <label class="text-sm text-gray-600">Jumlah Dipinjam</label>
                                        <p class="font-medium text-gray-900">{{ $pengembalian->peminjaman->jumlah }}</p>
                                    </div>
                                </div>
                            </div>

                            <hr class="my-6">

                            <!-- Informasi Peminjaman -->
                            <div class="mb-6">
                                <h2 class="text-lg font-semibold text-gray-900 mb-3">Periode Peminjaman</h2>
                                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                    <div>
                                        <label class="text-sm text-gray-600">Tgl Peminjaman</label>
                                        <p class="font-medium text-gray-900">{{ \Carbon\Carbon::parse($pengembalian->peminjaman->tgl_peminjaman)->format('d M Y') }}</p>
                                    </div>
                                    <div>
                                        <label class="text-sm text-gray-600">Tgl Rencana Kembali</label>
                                        <p class="font-medium text-gray-900">{{ \Carbon\Carbon::parse($pengembalian->peminjaman->tgl_rencana_kembali)->format('d M Y') }}</p>
                                    </div>
                                    <div>
                                        <label class="text-sm text-gray-600">Tgl Pengembalian Aktual</label>
                                        <p class="font-medium text-gray-900">{{ $pengembalian->tgl_pengembalian ? \Carbon\Carbon::parse($pengembalian->tgl_pengembalian)->format('d M Y') : '-' }}</p>
                                    </div>
                                </div>
                            </div>

                            @if($pengembalian->catatan)
                            <hr class="my-6">
                            <div>
                                <h2 class="text-lg font-semibold text-gray-900 mb-3">Catatan</h2>
                                <p class="text-gray-700">{{ $pengembalian->catatan }}</p>
                            </div>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Action Panel -->
                <div>
                    <div class="bg-white rounded-lg shadow p-4 sticky top-6">
                        @if(is_null($pengembalian->diterima_oleh))
                            <h3 class="text-lg font-semibold text-gray-900 mb-3">Terima Pengembalian</h3>
                            
                            <form action="{{ route('petugas.pengembalian.terima', $pengembalian) }}" method="POST">
                                @csrf

                                <div class="mb-3">
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Jumlah Dikembalikan</label>
                                    <input type="number" name="jumlah_dikembalikan" value="{{ $pengembalian->peminjaman->jumlah }}" required class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm">
                                    @error('jumlah_dikembalikan')
                                    <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Kondisi Alat</label>
                                    <select name="kondisi_alat" required class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm">
                                        <option value="">-- Pilih Kondisi --</option>
                                        <option value="baik">Baik</option>
                                        <option value="rusak_ringan">Rusak Ringan</option>
                                        <option value="rusak_berat">Rusak Berat</option>
                                    </select>
                                    @error('kondisi_alat')
                                    <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Denda (Rp)</label>
                                    <input type="number" name="denda" value="0" min="0" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm">
                                    @error('denda')
                                    <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div class="mb-4">
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Catatan (opsional)</label>
                                    <textarea name="catatan" rows="3" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm" placeholder="Catatan pengembalian..."></textarea>
                                    @error('catatan')
                                    <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                                    @enderror
                                </div>

                                <button type="submit" class="w-full bg-green-600 hover:bg-green-700 text-white font-medium py-2 px-4 rounded-lg transition">
                                    ✓ Terima Pengembalian
                                </button>
                            </form>
                        @else
                            <div class="bg-green-50 border border-green-200 rounded-lg p-3">
                                <p class="text-sm text-green-700 font-medium">✓ Pengembalian Sudah Diterima</p>
                                <p class="text-xs text-green-600 mt-2">
                                    <strong>Diterima oleh:</strong><br>
                                    {{ $pengembalian->penerima->name ?? 'System' }}<br>
                                    {{ \Carbon\Carbon::parse($pengembalian->updated_at)->format('d M Y H:i') }}
                                </p>
                                <div class="mt-3 pt-3 border-t border-green-200">
                                    <p class="text-xs text-gray-700"><strong>Kondisi:</strong> {{ str_replace('_', ' ', ucfirst($pengembalian->kondisi_alat)) }}</p>
                                    @if($pengembalian->denda > 0)
                                    <p class="text-xs text-gray-700 mt-1"><strong>Denda:</strong> Rp{{ number_format($pengembalian->denda, 0, ',', '.') }}</p>
                                    @endif
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
