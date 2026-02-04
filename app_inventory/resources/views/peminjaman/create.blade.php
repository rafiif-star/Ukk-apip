<x-app-layout>
    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    <h1 class="text-2xl font-bold text-gray-900 mb-6">Ajukan Peminjaman Alat</h1>

                    @if($errors->any())
                    <div class="mb-4 bg-red-50 border border-red-200 rounded-lg p-4">
                        <ul class="list-disc list-inside text-red-700">
                            @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                    @endif

                    <form action="{{ route('peminjaman.store') }}" method="POST" class="space-y-6">
                        @csrf

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Pilih Alat *</label>
                            <select name="id_alat" id="alat_select" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                                <option value="">Pilih Alat</option>
                                @foreach($alats as $alat)
                                <option value="{{ $alat->id_alat }}" data-stok="{{ $alat->stok }}">
                                    {{ $alat->nama_alat }} ({{ $alat->kategori->nama_kategori }}) - Stok: {{ $alat->stok }}
                                </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Jumlah yang Dipinjam *</label>
                            <input type="number" name="jumlah" id="jumlah" value="{{ old('jumlah') }}" min="1" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <p class="mt-1 text-xs text-gray-500">Stok tersedia: <span id="stok_tersedia">-</span></p>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Tanggal Peminjaman *</label>
                            <input type="date" name="tgl_peminjaman" value="{{ old('tgl_peminjaman', date('Y-m-d')) }}" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Tanggal Rencana Kembali *</label>
                            <input type="date" name="tgl_rencana_kembali" value="{{ old('tgl_rencana_kembali') }}" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Keterangan</label>
                            <textarea name="keterangan" rows="4" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">{{ old('keterangan') }}</textarea>
                        </div>

                        <div class="mt-4">
                            <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg font-medium">Ajukan Peminjaman</button>
                        </div>

                        <div class="flex gap-4">
                            <button id="confirm_btn" type="button" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg transition">
                                Konfirmasi
                            </button>

                            <button id="submit_btn" type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg transition">
                                Ajukan Peminjaman
                            </button>

                            <a href="{{ route('peminjaman.index') }}" class="bg-gray-400 hover:bg-gray-500 text-white px-6 py-2 rounded-lg transition">
                                Batal
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.getElementById('alat_select').addEventListener('change', function() {
            const option = this.options[this.selectedIndex];
            const stok = option.getAttribute('data-stok');
            document.getElementById('stok_tersedia').textContent = stok || '-';
        });

        // Initialize stok display
        if(document.getElementById('alat_select').value) {
            const option = document.getElementById('alat_select').options[document.getElementById('alat_select').selectedIndex];
            document.getElementById('stok_tersedia').textContent = option.getAttribute('data-stok');
        }

        // Konfirmasi sebelum submit: tombol Konfirmasi akan membuka dialog, jika oke maka submit
        (function(){
            const confirmBtn = document.getElementById('confirm_btn');
            const form = confirmBtn.closest('form');
            if(confirmBtn && form) {
                confirmBtn.addEventListener('click', function(){
                    if(confirm('Konfirmasi pengajuan peminjaman? Pastikan data sudah benar.')) {
                        form.querySelector('#submit_btn').click();
                    }
                });
            }
        })();
    </script>
<!-- Floating submit bar to ensure visible submit action on all screens -->
<style>
    .floating-submit { position: fixed; left: 0; right: 0; bottom: 0; z-index: 60; }
    .floating-submit .inner { max-width: 980px; margin: 0 auto; padding: 0.5rem; }
</style>
<div class="floating-submit hidden md:block">
    <div class="inner px-4">
        <div class="bg-white border-t border-gray-200 rounded-t-lg shadow-lg p-3 flex justify-end">
            <button id="floating_submit_btn" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg font-medium">Ajukan Peminjaman</button>
        </div>
    </div>
 </div>

<!-- Mobile full-width fixed button -->
<div class="md:hidden fixed inset-x-0 bottom-0 z-60 p-3 bg-white border-t border-gray-200">
    <button id="floating_submit_btn_mobile" class="w-full bg-blue-600 hover:bg-blue-700 text-white px-4 py-3 rounded-lg font-medium">Ajukan Peminjaman</button>
</div>

<script>
    (function(){
        const form = document.querySelector('form[action="{{ route('peminjaman.store') }}"]');
        const floatBtn = document.getElementById('floating_submit_btn');
        const floatBtnMobile = document.getElementById('floating_submit_btn_mobile');
        if(form) {
            if(floatBtn) floatBtn.addEventListener('click', function(){ form.submit(); });
            if(floatBtnMobile) floatBtnMobile.addEventListener('click', function(){ form.submit(); });
        }
    })();
</script>

</x-app-layout>
