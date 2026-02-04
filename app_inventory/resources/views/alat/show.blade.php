<x-app-layout>
    <div class="py-12">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">
            <!-- Header -->
            <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-4 mb-6">
                <div>
                    <nav class="text-xs text-gray-500 mb-2">
                        <a href="{{ route('alat.index') }}" class="hover:underline">Daftar Alat</a>
                        <span class="mx-2">/</span>
                        <span class="text-gray-700">Detail</span>
                    </nav>
                    <h1 class="text-3xl font-bold text-gray-900">{{ $alat->nama_alat }}</h1>
                    <div class="flex items-center gap-2 mt-2">
                        <span class="inline-block px-3 py-1 rounded-full text-xs font-semibold bg-blue-50 text-blue-700">{{ $alat->kategori->nama_kategori }}</span>
                        <p class="text-sm text-gray-500">ID: <span class="text-gray-700 font-medium">{{ $alat->id_alat }}</span></p>
                    </div>
                </div>
                <div class="flex items-center gap-3">
                    <a href="{{ route('alat.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-lg transition text-sm">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                        </svg>
                        Kembali
                    </a>
                    @if(auth()->user()->isAdmin() || auth()->user()->isPetugas())
                    <a href="{{ route('alat.edit', $alat) }}" class="inline-flex items-center px-4 py-2 bg-amber-600 hover:bg-amber-700 text-white rounded-lg transition text-sm">
                        Edit
                    </a>
                    @endif
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Main -->
                <div class="lg:col-span-2">
                    <div class="bg-white rounded-lg shadow-sm overflow-hidden">
                        <div class="p-6">
                            @if($alat->deskripsi)
                            <p class="text-sm text-gray-700 leading-relaxed mb-6">{{ $alat->deskripsi }}</p>
                            @endif

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                                <div class="space-y-2">
                                    <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider">No. Seri</p>
                                    <p class="text-gray-900 font-medium">{{ $alat->no_seri ?? '-' }}</p>
                                </div>
                                <div class="space-y-2">
                                    <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Lokasi</p>
                                    <p class="text-gray-900 font-medium">{{ $alat->lokasi ?? '-' }}</p>
                                </div>
                                <div class="space-y-2">
                                    <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Dibuat</p>
                                    <p class="text-gray-900">{{ $alat->created_at->format('d M Y H:i') }}</p>
                                </div>
                                <div class="space-y-2">
                                    <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Diubah</p>
                                    <p class="text-gray-900">{{ $alat->updated_at->format('d M Y H:i') }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Sidebar -->
                <aside class="space-y-4">
                    <div class="bg-white rounded-lg shadow-sm p-6">
                        <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-4">Status & Stok</p>
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-3">
                                <div class="w-12 h-12 rounded-lg flex items-center justify-center {{ $alat->stok > 0 ? 'bg-green-50' : 'bg-red-50' }}">
                                    @if($alat->stok > 0)
                                    <svg class="w-5 h-5 text-green-600" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                                    @else
                                    <svg class="w-5 h-5 text-red-600" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/></svg>
                                    @endif
                                </div>
                                <div>
                                    <p class="text-sm font-bold {{ $alat->stok > 0 ? 'text-green-700' : 'text-red-700' }}">{{ $alat->stok }} unit</p>
                                    <p class="text-xs text-gray-600">{{ $alat->stok > 0 ? 'Tersedia' : 'Habis' }}</p>
                                </div>
                            </div>
                            <div>
                                <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-xs font-bold {{ $alat->kondisi === 'baik' ? 'bg-green-100 text-green-700' : ($alat->kondisi === 'rusak_ringan' ? 'bg-yellow-100 text-yellow-700' : 'bg-red-100 text-red-700') }}">
                                    {{ ucfirst(str_replace('_', ' ', $alat->kondisi)) }}
                                </span>
                            </div>
                        </div>
                    </div>

                    @if(auth()->user()->isAdmin() || auth()->user()->isPetugas())
                    <div class="bg-white rounded-lg shadow-sm p-4 space-y-2">
                        <a href="{{ route('alat.edit', $alat) }}" class="w-full inline-flex items-center justify-center gap-2 px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg text-sm">Edit</a>
                        <form action="{{ route('alat.destroy', $alat) }}" method="POST" onsubmit="return confirm('Yakin hapus alat ini?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="w-full inline-flex items-center justify-center gap-2 px-4 py-2 bg-red-600 hover:bg-red-700 text-white rounded-lg text-sm">Hapus</button>
                        </form>
                    </div>
                    @endif
                </aside>
            </div>
        </div>
    </div>
</x-app-layout>
