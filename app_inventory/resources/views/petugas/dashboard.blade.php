<x-app-layout>
    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Header -->
            <div class="mb-6">
                <h1 class="text-2xl font-bold text-gray-900">Dashboard Petugas</h1>
                <p class="text-gray-600 text-sm mt-1">Selamat datang, {{ auth()->user()->name }}. Pantau peminjaman & pengembalian alat.</p>
            </div>

            <!-- Stats Cards -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
                <div class="bg-white rounded-lg shadow-sm p-4 border-l-4 border-yellow-500">
                    <p class="text-gray-600 text-sm font-medium">Peminjaman Menunggu</p>
                    <p class="text-2xl font-bold text-yellow-600 mt-2">{{ $peminjaman_menunggu }}</p>
                    <a href="{{ route('petugas.persetujuan.index', ['filter' => 'menunggu']) }}" class="text-yellow-600 hover:text-yellow-800 text-xs mt-2 inline-block">Lihat →</a>
                </div>
                <div class="bg-white rounded-lg shadow-sm p-4 border-l-4 border-green-500">
                    <p class="text-gray-600 text-sm font-medium">Peminjaman Disetujui</p>
                    <p class="text-2xl font-bold text-green-600 mt-2">{{ $peminjaman_disetujui }}</p>
                    <a href="{{ route('petugas.persetujuan.index', ['filter' => 'disetujui']) }}" class="text-green-600 hover:text-green-800 text-xs mt-2 inline-block">Lihat →</a>
                </div>
                <div class="bg-white rounded-lg shadow-sm p-4 border-l-4 border-blue-500">
                    <p class="text-gray-600 text-sm font-medium">Pengembalian Menunggu</p>
                    <p class="text-2xl font-bold text-blue-600 mt-2">{{ $pengembalian_pending }}</p>
                    <a href="{{ route('petugas.pengembalian.index', ['filter' => 'pending']) }}" class="text-blue-600 hover:text-blue-800 text-xs mt-2 inline-block">Lihat →</a>
                </div>
                <div class="bg-white rounded-lg shadow-sm p-4 border-l-4 border-red-500">
                    <p class="text-gray-600 text-sm font-medium">Denda Hari Ini</p>
                    <p class="text-2xl font-bold text-red-600 mt-2">Rp{{ number_format($total_denda_hari_ini, 0, ',', '.') }}</p>
                </div>
            </div>

            <!-- Quick Actions Menu -->
            <div class="mb-6">
                <h2 class="font-semibold text-gray-900 mb-3">Menu Cepat</h2>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                    <a href="{{ route('petugas.persetujuan.index') }}" class="bg-blue-50 border border-blue-200 hover:bg-blue-100 text-blue-900 rounded-lg p-4 text-center transition">
                        <div class="text-2xl mb-2">📝</div>
                        <p class="font-semibold">Persetujuan Peminjaman</p>
                        <p class="text-sm text-blue-700 mt-1">Setujui/tolak peminjaman alat</p>
                    </a>
                    <a href="{{ route('petugas.pengembalian.index') }}" class="bg-green-50 border border-green-200 hover:bg-green-100 text-green-900 rounded-lg p-4 text-center transition">
                        <div class="text-2xl mb-2">↩️</div>
                        <p class="font-semibold">Terima Pengembalian</p>
                        <p class="text-sm text-green-700 mt-1">Catat pengembalian alat</p>
                    </a>
                    <a href="{{ route('petugas.laporan.statistik') }}" class="bg-purple-50 border border-purple-200 hover:bg-purple-100 text-purple-900 rounded-lg p-4 text-center transition">
                        <div class="text-2xl mb-2">📊</div>
                        <p class="font-semibold">Laporan Statistik</p>
                        <p class="text-sm text-purple-700 mt-1">Lihat laporan harian</p>
                    </a>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
                <div class="bg-white rounded-lg shadow-sm border border-gray-100 overflow-hidden">
                    <div class="bg-yellow-50 px-5 py-3 border-b border-gray-100">
                        <h2 class="font-semibold text-gray-900">Peminjaman Menunggu</h2>
                        <p class="text-xs text-gray-600 mt-0.5">5 terbaru</p>
                    </div>
                    <div class="divide-y divide-gray-100">
                        @forelse($recent_peminjamans as $peminjaman)
                        <div class="p-3 hover:bg-gray-50">
                            <div class="flex items-start justify-between gap-2 mb-1">
                                <div>
                                    <p class="font-medium text-gray-900 text-sm">{{ $peminjaman->user->name }}</p>
                                    <p class="text-xs text-gray-600">{{ $peminjaman->alat->nama_alat }} ({{ $peminjaman->jumlah }})</p>
                                </div>
                                <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-semibold bg-yellow-100 text-yellow-800">Menunggu</span>
                            </div>
                            <p class="text-xs text-gray-500">{{ \Carbon\Carbon::parse($peminjaman->created_at)->diffForHumans() }}</p>
                            <a href="{{ route('petugas.persetujuan.show', $peminjaman) }}" class="text-blue-600 hover:text-blue-800 text-xs mt-2 inline-block">Detail →</a>
                        </div>
                        @empty
                        <div class="p-4 text-center text-gray-600 text-sm">Tidak ada</div>
                        @endforelse
                    </div>
                </div>

                <!-- Pengembalian Terbaru Menunggu -->
                <div class="bg-white rounded-lg shadow-sm border border-gray-100 overflow-hidden">
                    <div class="bg-blue-50 px-5 py-3 border-b border-gray-100">
                        <h2 class="font-semibold text-gray-900">Pengembalian Menunggu</h2>
                        <p class="text-xs text-gray-600 mt-0.5">5 terbaru</p>
                    </div>
                    <div class="divide-y divide-gray-100">
                        @forelse($recent_pengembalians as $pengembalian)
                        <div class="p-3 hover:bg-gray-50">
                            <div class="flex items-start justify-between gap-2 mb-1">
                                <div>
                                    <p class="font-medium text-gray-900 text-sm">{{ $pengembalian->peminjaman->user->name }}</p>
                                    <p class="text-xs text-gray-600">{{ $pengembalian->peminjaman->alat->nama_alat }}</p>
                                </div>
                                <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-semibold bg-blue-100 text-blue-800">Menunggu</span>
                            </div>
                            <p class="text-xs text-gray-500">{{ \Carbon\Carbon::parse($pengembalian->created_at)->diffForHumans() }}</p>
                            <a href="{{ route('petugas.pengembalian.show', $pengembalian) }}" class="text-blue-600 hover:text-blue-800 text-xs mt-2 inline-block">Terima →</a>
                        </div>
                        @empty
                        <div class="p-4 text-center text-gray-600 text-sm">Tidak ada</div>
                        @endforelse
                    </div>
                </div>
            </div>

            <!-- Laporan Links -->
            <div class="bg-white rounded-lg shadow-sm border border-gray-100 p-5">
                <h2 class="font-semibold text-gray-900 mb-3">Akses Laporan</h2>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                    <a href="{{ route('petugas.laporan.peminjaman') }}" class="border border-gray-200 rounded-lg p-3 hover:border-blue-300 hover:bg-blue-50 transition text-center">
                        <p class="font-medium text-gray-900 text-sm">Laporan Peminjaman</p>
                        <p class="text-xs text-gray-600 mt-1">Riwayat peminjaman</p>
                    </a>
                    <a href="{{ route('petugas.laporan.pengembalian') }}" class="border border-gray-200 rounded-lg p-3 hover:border-green-300 hover:bg-green-50 transition text-center">
                        <p class="font-medium text-gray-900 text-sm">Laporan Pengembalian</p>
                        <p class="text-xs text-gray-600 mt-1">Riwayat pengembalian</p>
                    </a>
                    <a href="{{ route('petugas.laporan.statistik') }}" class="border border-gray-200 rounded-lg p-3 hover:border-purple-300 hover:bg-purple-50 transition text-center">
                        <p class="font-medium text-gray-900 text-sm">Statistik Harian</p>
                        <p class="text-xs text-gray-600 mt-1">Ringkasan hari ini</p>
                    </a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
