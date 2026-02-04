<x-app-layout>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Header -->
            <div class="mb-8">
                <h1 class="text-3xl font-bold text-gray-900">Log Aktivitas Sistem</h1>
                <p class="text-gray-500 mt-2">Catatan lengkap semua aktivitas pengguna dalam aplikasi</p>
            </div>

            <!-- Stats Cards -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
                <div class="bg-white rounded-lg shadow-sm p-6 border-l-4 border-blue-500">
                    <p class="text-gray-600 text-sm font-medium uppercase">Total Log</p>
                    <p class="text-3xl font-bold text-gray-900 mt-2">{{ \App\Models\AktifitasLog::count() }}</p>
                </div>
                <div class="bg-white rounded-lg shadow-sm p-6 border-l-4 border-green-500">
                    <p class="text-gray-600 text-sm font-medium uppercase">CREATE</p>
                    <p class="text-3xl font-bold text-gray-900 mt-2">{{ \App\Models\AktifitasLog::where('aksi', 'CREATE')->count() }}</p>
                </div>
                <div class="bg-white rounded-lg shadow-sm p-6 border-l-4 border-yellow-500">
                    <p class="text-gray-600 text-sm font-medium uppercase">UPDATE</p>
                    <p class="text-3xl font-bold text-gray-900 mt-2">{{ \App\Models\AktifitasLog::where('aksi', 'UPDATE')->count() }}</p>
                </div>
                <div class="bg-white rounded-lg shadow-sm p-6 border-l-4 border-red-500">
                    <p class="text-gray-600 text-sm font-medium uppercase">DELETE</p>
                    <p class="text-3xl font-bold text-gray-900 mt-2">{{ \App\Models\AktifitasLog::where('aksi', 'DELETE')->count() }}</p>
                </div>
            </div>

            <!-- Filter & Search -->
            <div class="bg-white rounded-lg shadow-sm p-6 mb-6">
                <form action="{{ route('reports.aktifitas') }}" method="GET" class="flex gap-3 flex-wrap">
                    <input type="text" name="search" placeholder="Cari berdasarkan user, modul, atau deskripsi..." 
                        value="{{ request('search') }}"
                        class="flex-1 min-w-64 px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <select name="aksi" class="px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="">-- Semua Aksi --</option>
                        <option value="CREATE" {{ request('aksi') == 'CREATE' ? 'selected' : '' }}>CREATE</option>
                        <option value="UPDATE" {{ request('aksi') == 'UPDATE' ? 'selected' : '' }}>UPDATE</option>
                        <option value="DELETE" {{ request('aksi') == 'DELETE' ? 'selected' : '' }}>DELETE</option>
                    </select>
                    <button type="submit" class="px-6 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg transition font-medium">
                        Filter
                    </button>
                    @if(request('search') || request('aksi'))
                    <a href="{{ route('reports.aktifitas') }}" class="px-6 py-2 bg-gray-200 hover:bg-gray-300 text-gray-800 rounded-lg transition font-medium">
                        Reset
                    </a>
                    @endif
                </form>
            </div>

            <!-- Activity Log Table -->
            <div class="bg-white rounded-lg shadow-sm overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-gray-50 border-b border-gray-200">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Waktu</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">User</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Aksi</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Modul</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Deskripsi</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">IP Address</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @forelse($logs as $log)
                            <tr class="hover:bg-gray-50 transition">
                                <td class="px-6 py-4 text-sm text-gray-600 whitespace-nowrap">
                                    <div>
                                        <p class="font-medium text-gray-900">{{ $log->created_at->format('d M Y') }}</p>
                                        <p class="text-xs text-gray-500">{{ $log->created_at->format('H:i:s') }}</p>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <p class="font-medium text-gray-900">{{ $log->user?->name ?? 'System' }}</p>
                                    <p class="text-xs text-gray-500">{{ $log->user?->email }}</p>
                                </td>
                                <td class="px-6 py-4">
                                    @if($log->aksi === 'CREATE')
                                        <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-xs font-bold bg-green-100 text-green-700">
                                            <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-11a1 1 0 10-2 0v3.5H7a1 1 0 100 2h3.5V15a1 1 0 102 0v-3.5H15a1 1 0 100-2h-3.5V7z" clip-rule="evenodd"></path>
                                            </svg>
                                            CREATE
                                        </span>
                                    @elseif($log->aksi === 'UPDATE')
                                        <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-xs font-bold bg-yellow-100 text-yellow-700">
                                            <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
                                                <path d="M13.586 3.586a2 2 0 112.828 2.828l-.793.793-2.828-2.828.793-.793zM11.379 5.793L3 14.172V17h2.828l8.38-8.379-2.83-2.828z"></path>
                                            </svg>
                                            UPDATE
                                        </span>
                                    @elseif($log->aksi === 'DELETE')
                                        <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-xs font-bold bg-red-100 text-red-700">
                                            <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm5-1a1 1 0 00-1 1v6a1 1 0 102 0V8a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                                            </svg>
                                            DELETE
                                        </span>
                                    @else
                                        <span class="inline-block px-3 py-1 rounded-full text-xs font-bold bg-blue-100 text-blue-700">{{ $log->aksi }}</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-sm">
                                    <span class="px-2 py-1 rounded bg-gray-100 text-gray-800 font-medium text-xs">{{ $log->modul }}</span>
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-600 max-w-xs">
                                    <span title="{{ $log->deskripsi }}">{{ Str::limit($log->deskripsi ?? '-', 50) }}</span>
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-600 text-xs">{{ $log->ip_address ?? '-' }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="px-6 py-12 text-center">
                                    <svg class="w-12 h-12 text-gray-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z\"></path>
                                    </svg>
                                    <p class="text-gray-600 font-medium">Belum ada aktivitas</p>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                @if($logs->hasPages())
                <div class="px-6 py-4 border-t border-gray-200 bg-gray-50">
                    {{ $logs->links() }}
                </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
