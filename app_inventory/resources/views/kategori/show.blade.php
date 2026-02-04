<x-app-layout>
    <div class="py-12">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">
            <div class="mb-8 flex items-center justify-between">
                <div>
                    <nav class="text-xs text-gray-500 mb-2">
                        <a href="{{ route('kategori.index') }}" class="hover:underline">Daftar Kategori</a>
                        <span class="mx-2">/</span>
                        <span class="text-gray-700">Detail</span>
                    </nav>
                    <h1 class="text-2xl font-bold text-gray-900">{{ $kategori->nama_kategori }}</h1>
                    <p class="text-sm text-gray-500 mt-1">Kelola kategori dan lihat ringkasan alat di dalamnya.</p>
                </div>
                <div class="flex items-center gap-3">
                    <a href="{{ route('kategori.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-lg transition text-sm">
                        ← Kembali
                    </a>
                    @if(auth()->user()->isAdmin() || auth()->user()->isPetugas())
                    <a href="{{ route('kategori.edit', $kategori) }}" class="inline-flex items-center px-4 py-2 bg-amber-600 hover:bg-amber-700 text-white rounded-lg transition text-sm">Edit</a>
                    @endif
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Main -->
                <div class="lg:col-span-2">
                    <div class="bg-white rounded-lg shadow-sm overflow-hidden">
                        <div class="p-6">
                            @if($kategori->deskripsi)
                            <div class="mb-6">
                                <p class="text-sm text-gray-700 leading-relaxed">{{ $kategori->deskripsi }}</p>
                            </div>
                            @endif

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-6">
                                <div class="space-y-1">
                                    <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Jumlah Alat</p>
                                    <div class="inline-flex items-center gap-2">
                                        <span class="inline-flex items-center px-3 py-1 rounded-full bg-blue-50 text-blue-700 font-semibold">{{ $kategori->alats->count() }}</span>
                                        <span class="text-xs text-gray-600">alat</span>
                                    </div>
                                </div>
                                <div class="space-y-1">
                                    <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Dibuat pada</p>
                                    <p class="text-sm text-gray-700">{{ $kategori->created_at->format('d M Y H:i') }}</p>
                                </div>
                            </div>

                            <div class="border-t pt-4">
                                <h3 class="text-lg font-semibold text-gray-900 mb-4">Contoh Alat (preview)</h3>
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                    @forelse($kategori->alats->take(6) as $alat)
                                    <a href="{{ route('alat.show', $alat) }}" class="block p-4 bg-gray-50 rounded hover:bg-gray-100 transition">
                                        <div class="flex items-center justify-between">
                                            <div>
                                                <p class="font-medium text-gray-900">{{ $alat->nama_alat }}</p>
                                                <p class="text-xs text-gray-500 mt-1">No. Seri: {{ $alat->no_seri ?? '-' }}</p>
                                            </div>
                                            <div class="text-right">
                                                <p class="text-sm font-semibold {{ $alat->stok > 0 ? 'text-green-700' : 'text-red-700' }}">{{ $alat->stok }} unit</p>
                                                <p class="text-xs text-gray-500">{{ ucfirst(str_replace('_', ' ', $alat->kondisi)) }}</p>
                                            </div>
                                        </div>
                                    </a>
                                    @empty
                                    <p class="text-gray-600">Belum ada alat dalam kategori ini</p>
                                    @endforelse
                                </div>
                                @if($kategori->alats->count() > 6)
                                <div class="mt-4">
                                    <a href="{{ route('alat.index', ['kategori' => $kategori->id]) }}" class="text-sm text-blue-600 hover:underline">Lihat semua alat di kategori ini</a>
                                </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Sidebar -->
                <aside class="space-y-4">
                    <div class="bg-white rounded-lg shadow-sm p-6">
                        <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-3">Ringkasan</p>
                        <div class="space-y-3">
                            <div class="flex items-center justify-between">
                                <p class="text-sm text-gray-600">Total Alat</p>
                                <p class="font-semibold text-gray-900">{{ $kategori->alats->count() }}</p>
                            </div>
                            <div class="flex items-center justify-between">
                                <p class="text-sm text-gray-600">Kategori ID</p>
                                <p class="text-sm text-gray-700">{{ $kategori->id }}</p>
                            </div>
                        </div>
                    </div>

                    @if(auth()->user()->isAdmin() || auth()->user()->isPetugas())
                    <div class="bg-white rounded-lg shadow-sm p-4 space-y-2">
                        <a href="{{ route('kategori.edit', $kategori) }}" class="w-full inline-flex items-center justify-center gap-2 px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg text-sm">Edit Kategori</a>
                        <form action="{{ route('kategori.destroy', $kategori) }}" method="POST" onsubmit="return confirm('Yakin hapus kategori ini?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="w-full inline-flex items-center justify-center gap-2 px-4 py-2 bg-red-600 hover:bg-red-700 text-white rounded-lg text-sm">Hapus Kategori</button>
                        </form>
                    </div>
                    @endif
                </aside>
            </div>
        </div>
    </div>
</x-app-layout>
