<x-app-layout>
    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <a href="{{ route('petugas.persetujuan.index') }}" class="text-blue-600 hover:text-blue-800 text-sm mb-4 inline-block">← Kembali ke Daftar</a>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-4">
                <!-- Main Detail -->
                <div class="lg:col-span-2">
                    <div class="bg-white rounded-lg shadow overflow-hidden">
                        <div class="bg-gradient-to-r from-blue-600 to-blue-700 px-6 py-4">
                            <h1 class="text-2xl font-bold text-white">Detail Peminjaman</h1>
                            <p class="text-blue-100 text-sm mt-1">ID: {{ $peminjaman->id_peminjaman }}</p>
                        </div>

                        <div class="p-6">
                            <!-- Informasi Peminjam -->
                            <div class="mb-6">
                                <h2 class="text-lg font-semibold text-gray-900 mb-3">Informasi Peminjam</h2>
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    <div>
                                        <label class="text-sm text-gray-600">Nama</label>
                                        <p class="font-medium text-gray-900">{{ $peminjaman->user->name }}</p>
                                    </div>
                                    <div>
                                        <label class="text-sm text-gray-600">Email</label>
                                        <p class="font-medium text-gray-900">{{ $peminjaman->user->email }}</p>
                                    </div>
                                    <div>
                                        <label class="text-sm text-gray-600">No. Identitas</label>
                                        <p class="font-medium text-gray-900">{{ $peminjaman->user->no_identitas ?? '-' }}</p>
                                    </div>
                                    <div>
                                        <label class="text-sm text-gray-600">Telepon</label>
                                        <p class="font-medium text-gray-900">{{ $peminjaman->user->telepon ?? '-' }}</p>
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
                                        <p class="font-medium text-gray-900">{{ $peminjaman->alat->nama_alat }}</p>
                                    </div>
                                    <div>
                                        <label class="text-sm text-gray-600">Kategori</label>
                                        <p class="font-medium text-gray-900">{{ $peminjaman->alat->kategori->nama_kategori ?? '-' }}</p>
                                    </div>
                                    <div>
                                        <label class="text-sm text-gray-600">Jumlah Diminta</label>
                                        <p class="font-medium text-gray-900">{{ $peminjaman->jumlah }}</p>
                                    </div>
                                    <div>
                                        <label class="text-sm text-gray-600">Stok Tersedia</label>
                                        <p class="font-medium text-gray-900">{{ $peminjaman->alat->stok }}</p>
                                    </div>
                                </div>
                            </div>

                            <hr class="my-6">

                            <!-- Informasi Peminjaman -->
                            <div class="mb-6">
                                <h2 class="text-lg font-semibold text-gray-900 mb-3">Informasi Peminjaman</h2>
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    <div>
                                        <label class="text-sm text-gray-600">Tanggal Peminjaman</label>
                                        <p class="font-medium text-gray-900">{{ \Carbon\Carbon::parse($peminjaman->tgl_peminjaman)->format('d M Y') }}</p>
                                    </div>
                                    <div>
                                        <label class="text-sm text-gray-600">Tanggal Rencana Kembali</label>
                                        <p class="font-medium text-gray-900">{{ \Carbon\Carbon::parse($peminjaman->tgl_rencana_kembali)->format('d M Y') }}</p>
                                    </div>
                                    <div>
                                        <label class="text-sm text-gray-600">Status</label>
                                        <p class="font-medium">
                                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold
                                                {{ $peminjaman->status === 'menunggu' ? 'bg-yellow-100 text-yellow-800' : 
                                                   ($peminjaman->status === 'disetujui' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800') }}">
                                                {{ ucfirst($peminjaman->status) }}
                                            </span>
                                        </p>
                                    </div>
                                    <div>
                                        <label class="text-sm text-gray-600">Waktu Ajuan</label>
                                        <p class="font-medium text-gray-900">{{ \Carbon\Carbon::parse($peminjaman->created_at)->format('d M Y H:i') }}</p>
                                    </div>
                                </div>
                            </div>

                            @if($peminjaman->keterangan)
                            <hr class="my-6">
                            <div>
                                <h2 class="text-lg font-semibold text-gray-900 mb-3">Keterangan</h2>
                                <p class="text-gray-700">{{ $peminjaman->keterangan }}</p>
                            </div>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Action Panel -->
                <div>
                    <div class="bg-white rounded-lg shadow p-4 sticky top-6">
                        @if($peminjaman->status === 'menunggu')
                            <h3 class="text-lg font-semibold text-gray-900 mb-3">Aksi</h3>
                            
                            <!-- Approve Form -->
                            <form action="{{ route('petugas.persetujuan.approve', $peminjaman) }}" method="POST" class="mb-3">
                                @csrf
                                <button type="submit" class="w-full bg-green-600 hover:bg-green-700 text-white font-medium py-2 px-4 rounded-lg transition">
                                    ✓ Setujui Peminjaman
                                </button>
                            </form>

                            <!-- Reject Form -->
                            <form action="{{ route('petugas.persetujuan.reject', $peminjaman) }}" method="POST" onsubmit="return confirm('Yakin menolak peminjaman ini?');">
                                @csrf
                                <div class="mb-2">
                                    <label class="text-sm text-gray-700 block mb-1">Keterangan Penolakan (opsional)</label>
                                    <textarea name="keterangan" rows="3" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm" placeholder="Alasan penolakan..."></textarea>
                                </div>
                                <button type="submit" class="w-full bg-red-600 hover:bg-red-700 text-white font-medium py-2 px-4 rounded-lg transition">
                                    ✗ Tolak Peminjaman
                                </button>
                            </form>

                            <hr class="my-4">

                            <p class="text-xs text-gray-600 text-center">Pilih salah satu tindakan di atas</p>
                        @elseif($peminjaman->status === 'disetujui')
                            <div class="bg-green-50 border border-green-200 rounded-lg p-3">
                                <p class="text-sm text-green-700 font-medium">✓ Peminjaman Sudah Disetujui</p>
                                <p class="text-xs text-green-600 mt-1">
                                    Disetujui oleh: <br>
                                    {{ $peminjaman->approver->name ?? 'System' }}<br>
                                    {{ \Carbon\Carbon::parse($peminjaman->updated_at)->format('d M Y H:i') }}
                                </p>
                            </div>
                        @else
                            <div class="bg-red-50 border border-red-200 rounded-lg p-3">
                                <p class="text-sm text-red-700 font-medium">✗ Peminjaman Ditolak</p>
                                @if($peminjaman->keterangan)
                                <p class="text-xs text-red-600 mt-2">{{ $peminjaman->keterangan }}</p>
                                @endif
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
