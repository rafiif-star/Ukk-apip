<x-app-layout>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="mb-12 flex justify-between items-center">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900">Manajemen Kategori</h1>
                    <p class="text-gray-500 text-sm">Kelola kategori peralatan dan lihat jumlah alat di setiap kategori.</p>
                </div>
                @if(auth()->user()->isAdmin() || auth()->user()->isPetugas())
                <a href="{{ route('kategori.create') }}" class="inline-flex items-center gap-2 px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg transition font-medium text-sm">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    Tambah Kategori
                </a>
                @endif
            </div>

            @if(session('success'))
            <div class="mb-4 bg-green-50 border border-green-200 rounded-lg p-4 text-green-700">
                {{ session('success') }}
            </div>
            @endif

            <div class="bg-white rounded-lg shadow-sm overflow-hidden mt-6">
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-gray-50 border-b border-gray-200">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Nama Kategori</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Jumlah Alat</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Deskripsi</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @forelse($kategoris as $kategori)
                            <tr class="hover:bg-gray-50 transition">
                                <td class="px-6 py-4">
                                    <p class="font-semibold text-gray-900">{{ $kategori->nama_kategori }}</p>
                                    <p class="text-xs text-gray-500 mt-1">ID: {{ $kategori->id }}</p>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-blue-50 text-blue-700 text-sm font-semibold">
                                        <span class="font-bold">{{ $kategori->alats->count() }}</span>
                                        <span class="text-xs text-blue-600">alat</span>
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-gray-600 max-w-md truncate">{{ $kategori->deskripsi ?? '-' }}</td>
                                <td class="px-6 py-4 text-sm">
                                    <div class="flex items-center gap-3">
                                        <a href="{{ route('kategori.show', $kategori) }}" class="text-blue-600 hover:text-blue-800 font-medium">Detail</a>
                                        @if(auth()->user()->isAdmin() || auth()->user()->isPetugas())
                                        <a href="{{ route('kategori.edit', $kategori) }}" class="text-amber-600 hover:text-amber-800 font-medium">Edit</a>
                                        <form action="{{ route('kategori.destroy', $kategori) }}" method="POST" style="display:inline;">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:text-red-800 font-medium" onclick="return confirm('Yakin hapus kategori ini?')">Hapus</button>
                                        </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="px-6 py-12 text-center">
                                    <svg class="w-12 h-12 text-gray-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path>
                                    </svg>
                                    <p class="text-gray-600 font-medium">Belum ada kategori</p>
                                    @if(auth()->user()->isAdmin() || auth()->user()->isPetugas())
                                    <a href="{{ route('kategori.create') }}" class="text-blue-600 hover:text-blue-800 mt-2 inline-block">Tambah kategori baru</a>
                                    @endif
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if($kategoris->hasPages())
                <div class="px-6 py-4 border-t border-gray-200 bg-gray-50">
                    {{ $kategoris->links() }}
                </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
