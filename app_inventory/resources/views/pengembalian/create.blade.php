<x-app-layout>
    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    <h1 class="text-2xl font-bold text-gray-900 mb-6">Terima Pengembalian Alat</h1>

                    @if($errors->any())
                    <div class="mb-4 bg-red-50 border border-red-200 rounded-lg p-4">
                        <ul class="list-disc list-inside text-red-700">
                            @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                    @endif

                    <form action="{{ route('pengembalian.store') }}" method="POST" class="space-y-6">
                        @csrf

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Peminjaman *</label>
                            <select name="id_peminjaman" id="peminjaman_select" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                                <option value="">Pilih Peminjaman</option>
                                @foreach($peminjamans as $peminjaman)
                                <option value="{{ $peminjaman->id_peminjaman }}" data-jumlah="{{ $peminjaman->jumlah }}" data-tgl-rencana="{{ $peminjaman->tgl_rencana_kembali }}">
                                    {{ $peminjaman->user->name }} - {{ $peminjaman->alat->nama_alat }} ({{ $peminjaman->jumlah }} unit)
                                </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Tanggal Pengembalian *</label>
                            <input type="date" name="tgl_pengembalian" value="{{ old('tgl_pengembalian', date('Y-m-d')) }}" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Jumlah yang Dikembalikan *</label>
                            <input type="number" name="jumlah_dikembalikan" id="jumlah_dikembalikan" value="{{ old('jumlah_dikembalikan') }}" min="1" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <p class="mt-1 text-xs text-gray-500">Jumlah dipinjam: <span id="jumlah_dipinjam">-</span></p>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Kondisi Alat *</label>
                            <select name="kondisi_alat" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                                <option value="">Pilih Kondisi</option>
                                <option value="baik">Baik</option>
                                <option value="rusak_ringan">Rusak Ringan</option>
                                <option value="rusak_berat">Rusak Berat</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Denda (Rp)</label>
                            <input type="number" name="denda" value="{{ old('denda', 0) }}" min="0" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Keterangan Denda</label>
                            <textarea name="keterangan_denda" rows="2" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">{{ old('keterangan_denda') }}</textarea>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Catatan</label>
                            <textarea name="catatan" rows="3" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">{{ old('catatan') }}</textarea>
                        </div>

                        <div class="flex gap-4">
                            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg transition">
                                Terima Pengembalian
                            </button>
                            <a href="{{ route('pengembalian.index') }}" class="bg-gray-400 hover:bg-gray-500 text-white px-6 py-2 rounded-lg transition">
                                Batal
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        (function(){
            const perDayRate = 5000; // Rp per hari per unit

            const pemilihan = document.getElementById('peminjaman_select');
            const jumlahDipinjamEl = document.getElementById('jumlah_dipinjam');
            const jumlahKembaliEl = document.getElementById('jumlah_dikembalikan');
            const tglKembaliEl = document.querySelector('input[name="tgl_pengembalian"]');
            const dendaEl = document.querySelector('input[name="denda"]');
            const ketDendaEl = document.querySelector('textarea[name="keterangan_denda"]');

            function parseDate(s) {
                if (!s) return null;
                const parts = s.split('-');
                return new Date(parts[0], parts[1]-1, parts[2]);
            }

            function daysBetween(a, b) {
                const _MS_PER_DAY = 1000 * 60 * 60 * 24;
                const utc1 = Date.UTC(a.getFullYear(), a.getMonth(), a.getDate());
                const utc2 = Date.UTC(b.getFullYear(), b.getMonth(), b.getDate());
                return Math.floor((utc2 - utc1) / _MS_PER_DAY);
            }

            function computeAndFill() {
                const option = pemilihan.options[pemilihan.selectedIndex];
                const jumlahDipinjam = parseInt(option?.getAttribute('data-jumlah') || 0, 10);
                const tglRencana = option?.getAttribute('data-tgl-rencana');
                const tglKembali = tglKembaliEl.value;
                const jumlahKembali = parseInt(jumlahKembaliEl.value || 0, 10);

                jumlahDipinjamEl.textContent = jumlahDipinjam || '-';

                if (jumlahKembali > jumlahDipinjam) {
                    jumlahKembaliEl.value = jumlahDipinjam;
                }

                if (!tglRencana || !tglKembali || jumlahKembali <= 0) {
                    dendaEl.value = 0;
                    ketDendaEl.value = '';
                    return;
                }

                const dRencana = parseDate(tglRencana);
                const dAktual = parseDate(tglKembali);
                const lateDays = Math.max(0, daysBetween(dRencana, dAktual));

                const denda = lateDays * perDayRate * jumlahKembali;
                dendaEl.value = denda;
                if (lateDays > 0) {
                    ketDendaEl.value = `Telat ${lateDays} hari x Rp ${perDayRate.toLocaleString('id-ID')} x ${jumlahKembali} unit = Rp ${denda.toLocaleString('id-ID')}`;
                } else {
                    ketDendaEl.value = '';
                }
            }

            pemilihan.addEventListener('change', function() {
                const option = this.options[this.selectedIndex];
                const jumlah = option.getAttribute('data-jumlah');
                jumlahDipinjamEl.textContent = jumlah || '-';
                jumlahKembaliEl.value = jumlah || '';
                computeAndFill();
            });

            jumlahKembaliEl.addEventListener('input', computeAndFill);
            tglKembaliEl.addEventListener('change', computeAndFill);

            if (pemilihan.selectedIndex > 0) {
                computeAndFill();
            }
        })();
    </script>
</x-app-layout>
