<x-app-layout>
    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Welcome Banner -->
            <div class="mb-6 bg-gradient-to-r from-blue-600 to-blue-800 rounded-lg p-6 text-white">
                <h1 class="text-3xl font-bold mb-1">Selamat Datang, Admin</h1>
                <p class="text-blue-100 text-sm">{{ now()->format('l, d F Y') }}</p>
            </div>

            <!-- Stats Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
                <div class="bg-white rounded-lg shadow-sm p-5 border-l-4 border-blue-500">
                    <p class="text-gray-600 text-sm font-medium">Total User</p>
                    <p class="text-2xl font-bold text-gray-900 mt-2">{{ \App\Models\User::count() }}</p>
                </div>
                <div class="bg-white rounded-lg shadow-sm p-5 border-l-4 border-green-500">
                    <p class="text-gray-600 text-sm font-medium">Total Alat</p>
                    <p class="text-2xl font-bold text-gray-900 mt-2">{{ \App\Models\Alat::count() }}</p>
                </div>
                <div class="bg-white rounded-lg shadow-sm p-5 border-l-4 border-purple-500">
                    <p class="text-gray-600 text-sm font-medium">Kategori</p>
                    <p class="text-2xl font-bold text-gray-900 mt-2">{{ \App\Models\Kategori::count() }}</p>
                </div>
                <div class="bg-white rounded-lg shadow-sm p-5 border-l-4 border-yellow-500">
                    <p class="text-gray-600 text-sm font-medium">Peminjaman Menunggu</p>
                    <p class="text-2xl font-bold text-gray-900 mt-2">{{ \App\Models\Peminjaman::where('status', 'menunggu')->count() }}</p>
                </div>
            </div>

            <!-- Management Sections -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
                <div class="bg-white rounded-lg shadow-sm p-5">
                    <h2 class="font-semibold text-gray-900 mb-3">Manajemen Data</h2>
                    <div class="space-y-1">
                        <a href="{{ route('users.index') }}" class="flex items-center justify-between p-3 hover:bg-blue-50 rounded-lg transition group">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center group-hover:bg-blue-200 transition">
                                    <svg class="w-5 h-5 text-blue-600" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M13 6a3 3 0 11-6 0 3 3 0 016 0zM18 8a2 2 0 11-4 0 2 2 0 014 0zM14 15a4 4 0 00-8 0v4h8v-4zM6 8a2 2 0 11-4 0 2 2 0 014 0zM16 18v-3a5.972 5.972 0 00-.75-2.906A3.005 3.005 0 0119 15v3h-3zM4.75 12.094A5.973 5.973 0 004 15v3H1v-3a3 3 0 013.75-2.906z"></path>
                                    </svg>
                                </div>
                                <div>
                                    <p class="font-medium text-gray-900">User Management</p>
                                    <p class="text-xs text-gray-500">{{ \App\Models\User::count() }} user</p>
                                </div>
                            </div>
                            <svg class="w-4 h-4 text-gray-400 group-hover:text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                            </svg>
                        </a>

                        <a href="{{ route('alat.index') }}" class="flex items-center justify-between p-3 hover:bg-green-50 rounded-lg transition group">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center group-hover:bg-green-200 transition">
                                    <svg class="w-5 h-5 text-green-600" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M4 4a2 2 0 00-2 2v4a2 2 0 002 2V6h10a2 2 0 00-2-2H4zm2 6a2 2 0 012-2h8a2 2 0 012 2v4a2 2 0 01-2 2H8a2 2 0 01-2-2v-4zm6 4a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd"></path>
                                    </svg>
                                </div>
                                <div>
                                    <p class="font-medium text-gray-900">Alat / Equipment</p>
                                    <p class="text-xs text-gray-500">{{ \App\Models\Alat::count() }} alat</p>
                                </div>
                            </div>
                            <svg class="w-4 h-4 text-gray-400 group-hover:text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                            </svg>
                        </a>

                        <a href="{{ route('kategori.index') }}" class="flex items-center justify-between p-3 hover:bg-purple-50 rounded-lg transition group">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 bg-purple-100 rounded-lg flex items-center justify-center group-hover:bg-purple-200 transition">
                                    <svg class="w-5 h-5 text-purple-600" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M7 3a1 1 0 000 2h6a1 1 0 000-2H7zM4 7a1 1 0 011-1h10a1 1 0 011 1v3a2 2 0 01-2 2H6a2 2 0 01-2-2V7zM2 15a1 1 0 011-1h14a1 1 0 011 1v2a1 1 0 01-1 1H3a1 1 0 01-1-1v-2z"></path>
                                    </svg>
                                </div>
                                <div>
                                    <p class="font-medium text-gray-900">Kategori</p>
                                    <p class="text-xs text-gray-500">{{ \App\Models\Kategori::count() }} kategori</p>
                                </div>
                            </div>
                            <svg class="w-4 h-4 text-gray-400 group-hover:text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                            </svg>
                        </a>

                        <a href="{{ route('peminjaman.index') }}" class="flex items-center justify-between p-3 hover:bg-blue-50 rounded-lg transition group">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center group-hover:bg-blue-200 transition">
                                    <svg class="w-5 h-5 text-blue-600" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M4 4a2 2 0 012-2h4.586A2 2 0 0114 2.586L15.414 4A2 2 0 0116 5.414V10a2 2 0 01-2 2H6a2 2 0 01-2-2V4zm2 6a1 1 0 011-1h6a1 1 0 011 1v3a1 1 0 11-2 0v-1a1 1 0 10-2 0v1a1 1 0 11-2 0V10z" clip-rule="evenodd"></path>
                                    </svg>
                                </div>
                                <div>
                                    <p class="font-medium text-gray-900">Peminjaman</p>
                                    <p class="text-xs text-gray-500">{{ \App\Models\Peminjaman::count() }} transaksi</p>
                                </div>
                            </div>
                            <svg class="w-4 h-4 text-gray-400 group-hover:text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                            </svg>
                        </a>

                        <a href="{{ route('pengembalian.index') }}" class="flex items-center justify-between p-3 hover:bg-green-50 rounded-lg transition group">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center group-hover:bg-green-200 transition">
                                    <svg class="w-5 h-5 text-green-600" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M5 2a1 1 0 011 1v1h1V3a1 1 0 011-1h5a1 1 0 011 1v1h1V3a1 1 0 011 1v2h2a2 2 0 012 2v2a1 1 0 11-2 0V7H3v10a2 2 0 002 2h10a2 2 0 002-2v-2a1 1 0 11 2 0v2a4 4 0 01-4 4H5a4 4 0 01-4-4V5a2 2 0 012-2h2V3a1 1 0 011-1zm1 5a1 1 0 000 2h1a1 1 0 000-2H6zm4 0a1 1 0 000 2h1a1 1 0 100-2h-1z" clip-rule="evenodd"></path>
                                    </svg>
                                </div>
                                <div>
                                    <p class="font-medium text-gray-900">Pengembalian</p>
                                    <p class="text-xs text-gray-500">{{ \App\Models\Pengembalian::count() }} transaksi</p>
                                </div>
                            </div>
                            <svg class="w-4 h-4 text-gray-400 group-hover:text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                            </svg>
                        </a>
                    </div>
                </div>

                <div class="bg-white rounded-lg shadow-sm p-5">
                    <h2 class="font-semibold text-gray-900 mb-3">Laporan & Log</h2>
                    <div class="space-y-1">
                        <a href="{{ route('reports.aktifitas') }}" class="flex items-center justify-between p-3 hover:bg-red-50 rounded-lg transition group">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 bg-red-100 rounded-lg flex items-center justify-center group-hover:bg-red-200 transition">
                                    <svg class="w-5 h-5 text-red-600" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M3 4a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm0 4a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm0 4a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm0 4a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1z" clip-rule="evenodd"></path>
                                    </svg>
                                </div>
                                <div>
                                    <p class="font-medium text-gray-900">Log Aktivitas</p>
                                    <p class="text-xs text-gray-500">Riwayat semua aktivitas</p>
                                </div>
                            </div>
                            <svg class="w-4 h-4 text-gray-400 group-hover:text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                            </svg>
                        </a>

                        <a href="{{ route('reports.peminjaman') }}" class="flex items-center justify-between p-3 hover:bg-orange-50 rounded-lg transition group">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 bg-orange-100 rounded-lg flex items-center justify-center group-hover:bg-orange-200 transition">
                                    <svg class="w-5 h-5 text-orange-600" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M9 2a1 1 0 000 2h2a1 1 0 100-2H9z"></path>
                                        <path fill-rule="evenodd" d="M4 5a2 2 0 012-2 1 1 0 000-2H3a1 1 0 00-1 1v14a1 1 0 001 1h14a1 1 0 001-1V4a1 1 0 00-1-1h-2a1 1 0 000 2 2 2 0 012 2v6h1a1 1 0 100-2V7a4 4 0 00-4-4h-1V3a2 2 0 00-2-2zM8 11a1 1 0 11-2 0 1 1 0 012 0z" clip-rule="evenodd"></path>
                                    </svg>
                                </div>
                                <div>
                                    <p class="font-medium text-gray-900">Laporan Peminjaman</p>
                                    <p class="text-xs text-gray-500">Data & analisis peminjaman</p>
                                </div>
                            </div>
                            <svg class="w-4 h-4 text-gray-400 group-hover:text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                            </svg>
                        </a>

                        <a href="{{ route('reports.pengembalian') }}" class="flex items-center justify-between p-3 hover:bg-cyan-50 rounded-lg transition group">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 bg-cyan-100 rounded-lg flex items-center justify-center group-hover:bg-cyan-200 transition">
                                    <svg class="w-5 h-5 text-cyan-600" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M3 6a3 3 0 013-3h10a1 1 0 100-2H6a5 5 0 000 10h2.382l-1.447 1.447a1 1 0 101.414 1.414l3-3a1 1 0 000-1.414l-3-3a1 1 0 00-1.414 1.414L8.764 9H6a3 3 0 01-3-3z" clip-rule="evenodd"></path>
                                    </svg>
                                </div>
                                <div>
                                    <p class="font-medium text-gray-900">Laporan Pengembalian</p>
                                    <p class="text-xs text-gray-500">Data & analisis pengembalian</p>
                                </div>
                            </div>
                            <svg class="w-4 h-4 text-gray-400 group-hover:text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                            </svg>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Recent Activity -->
            <div class="bg-white rounded-lg shadow-sm p-5">
                <div class="flex items-center justify-between mb-3">
                    <h2 class="font-semibold text-gray-900">Aktivitas Terbaru</h2>
                    <a href="{{ route('reports.aktifitas') }}" class="text-blue-600 hover:text-blue-800 text-sm font-medium">Lihat semua</a>
                </div>
                <div class="space-y-2">
                    @forelse(\App\Models\AktifitasLog::with('user')->latest()->limit(5)->get() as $log)
                    <div class="flex items-start gap-3 pb-2 border-b border-gray-100 last:border-b-0">
                        <div class="w-2 h-2 bg-blue-500 rounded-full mt-1.5 flex-shrink-0"></div>
                        <div class="flex-1 min-w-0">
                            <p class="text-sm text-gray-900"><span class="font-medium">{{ $log->user->name ?? 'System' }}</span> {{ strtolower($log->deskripsi) }}</p>
                            <p class="text-xs text-gray-500 mt-0.5">{{ $log->created_at->diffForHumans() }}</p>
                        </div>
                    </div>
                    @empty
                    <p class="text-center text-gray-500 py-6 text-sm">Belum ada aktivitas</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
