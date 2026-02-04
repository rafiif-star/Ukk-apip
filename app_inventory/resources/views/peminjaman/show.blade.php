<x-app-layout>
    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <!-- Header -->
            <div class="flex justify-between items-center mb-6">
                <h1 class="text-3xl font-bold text-gray-900">Detail Peminjaman</h1>
                <a href="{{ route('peminjaman.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-lg transition">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                    </svg>
                    Kembali
                </a>
            </div>

            <!-- Main Content -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Info Utama -->
                <div class="lg:col-span-2">
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-6 border-b border-gray-200">
                            <h2 class="text-lg font-semibold text-gray-900 mb-6">Informasi Peminjaman</h2>
                            <div class="space-y-6">
                                <!-- Baris 1: User & Alat -->
                                <div class="grid grid-cols-2 gap-6">
                                    <div>
                                        <p class="text-sm font-medium text-gray-500 uppercase tracking-wide">Peminjam</p>
                                        <p class="mt-2 text-lg font-semibold text-gray-900">{{ $peminjaman->user->name }}</p>
                                    </div>
                                    <div>
                                        <p class="text-sm font-medium text-gray-500 uppercase tracking-wide">Alat</p>
                                        <p class="mt-2 text-lg font-semibold text-gray-900">{{ $peminjaman->alat->nama_alat }}</p>
                                    </div>
                                </div>

                                <!-- Baris 2: Kategori & Jumlah -->
                                <div class="grid grid-cols-2 gap-6">
                                    <div>
                                        <p class="text-sm font-medium text-gray-500 uppercase tracking-wide">Kategori</p>
                                        <p class="mt-2 text-gray-900">{{ $peminjaman->alat->kategori->nama_kategori ?? '-' }}</p>
                                    </div>
                                    <div>
                                        <p class="text-sm font-medium text-gray-500 uppercase tracking-wide">Jumlah Peminjaman</p>
                                        <p class="mt-2 text-gray-900"><span class="text-2xl font-bold text-blue-600">{{ $peminjaman->jumlah }}</span></p>
                                    </div>
                                </div>

                                <!-- Baris 3: Tanggal -->
                                <div class="grid grid-cols-2 gap-6">
                                    <div>
                                        <p class="text-sm font-medium text-gray-500 uppercase tracking-wide">Tanggal Peminjaman</p>
                                        <p class="mt-2 text-gray-900">{{ \Carbon\Carbon::parse($peminjaman->tgl_peminjaman)->format('d M Y') }}</p>
                                    </div>
                                    <div>
                                        <p class="text-sm font-medium text-gray-500 uppercase tracking-wide">Tgl Rencana Kembali</p>
                                        <p class="mt-2 text-gray-900">{{ \Carbon\Carbon::parse($peminjaman->tgl_rencana_kembali)->format('d M Y') }}</p>
                                    </div>
                                </div>

                                <!-- Keterangan -->
                                @if($peminjaman->keterangan)
                                <div>
                                    <p class="text-sm font-medium text-gray-500 uppercase tracking-wide">Keterangan</p>
                                    <p class="mt-2 text-gray-900 bg-gray-50 p-3 rounded">{{ $peminjaman->keterangan }}</p>
                                </div>
                                @endif

                                <!-- Disetujui Oleh -->
                                @if($peminjaman->approver)
                                <div>
                                    <p class="text-sm font-medium text-gray-500 uppercase tracking-wide">Disetujui Oleh</p>
                                    <p class="mt-2 text-gray-900">{{ $peminjaman->approver->name }}</p>
                                </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Status Card -->
                <div class="lg:col-span-1">
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-6">
                            <h3 class="text-lg font-semibold text-gray-900 mb-4">Status</h3>
                            <div class="flex items-center">
                                <span class="px-4 py-3 rounded-lg text-sm font-bold w-full text-center
                                    {{ $peminjaman->status === 'menunggu' ? 'bg-yellow-100 text-yellow-800' : 
                                       ($peminjaman->status === 'disetujui' ? 'bg-green-100 text-green-800' : 
                                       ($peminjaman->status === 'ditolak' ? 'bg-red-100 text-red-800' : 'bg-blue-100 text-blue-800')) }}">
                                    {{ ucfirst($peminjaman->status) }}
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Pengembalian Section -->
            @if($peminjaman->pengembalian)
            <div class="mt-6">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 border-b border-gray-200">
                        <h2 class="text-lg font-semibold text-gray-900 mb-6">Informasi Pengembalian</h2>
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                            <div>
                                <p class="text-sm font-medium text-gray-500 uppercase tracking-wide">Tanggal Pengembalian</p>
                                <p class="mt-2 text-gray-900">{{ \Carbon\Carbon::parse($peminjaman->pengembalian->tgl_pengembalian)->format('d M Y') }}</p>
                            </div>
                            <div>
                                <p class="text-sm font-medium text-gray-500 uppercase tracking-wide">Kondisi Alat</p>
                                <p class="mt-2">
                                    <span class="px-3 py-1 rounded-full text-sm font-medium inline-block {{ $peminjaman->pengembalian->kondisi_alat === 'baik' ? 'bg-green-100 text-green-800' : ($peminjaman->pengembalian->kondisi_alat === 'rusak_ringan' ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800') }}">
                                        {{ ucfirst(str_replace('_', ' ', $peminjaman->pengembalian->kondisi_alat)) }}
                                    </span>
                                </p>
                            </div>
                            <div>
                                <p class="text-sm font-medium text-gray-500 uppercase tracking-wide">Denda</p>
                                <p class="mt-2 text-lg font-bold {{ $peminjaman->pengembalian->denda > 0 ? 'text-red-600' : 'text-green-600' }}">
                                    Rp {{ number_format($peminjaman->pengembalian->denda, 0, ',', '.') }}
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @endif

            <!-- Action Buttons -->
            <div class="mt-6 flex flex-wrap gap-4">
                @if($peminjaman->status === 'menunggu' && $peminjaman->user_id === auth()->id())
                <a href="{{ route('peminjaman.edit', $peminjaman) }}" class="inline-flex items-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg transition font-medium">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                    </svg>
                    Edit
                </a>
                <form action="{{ route('peminjaman.destroy', $peminjaman) }}" method="POST" style="display:inline;">
                    @csrf @method('DELETE')
                    <button type="submit" class="inline-flex items-center px-4 py-2 bg-red-600 hover:bg-red-700 text-white rounded-lg transition font-medium" onclick="return confirm('Yakin hapus peminjaman ini?')">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                        </svg>
                        Hapus
                    </button>
                </form>
                @endif
                
                @if((auth()->user()->isAdmin() || auth()->user()->isPetugas()) && $peminjaman->status === 'menunggu')
                <form action="{{ route('peminjaman.approve', $peminjaman) }}" method="POST" style="display:inline;">
                    @csrf
                    <button type="submit" class="inline-flex items-center px-4 py-2 bg-green-600 hover:bg-green-700 text-white rounded-lg transition font-medium">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        Setujui
                    </button>
                </form>
                @endif
        </div>
    </div>
</x-app-layout>
