<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Data Koperasi') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <form action="{{ route('koperasi.update', $koperasi->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <h4 class="text-lg font-semibold mb-3 border-b pb-2">A. Identitas Koperasi</h4>
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                            <div><label for="nama_koperasi" class="block font-medium text-sm text-gray-700">Nama Koperasi</label><input type="text" id="nama_koperasi" name="nama_koperasi" value="{{ old('nama_koperasi', $koperasi->nama_koperasi) }}" class="block mt-1 w-full rounded-md border-gray-300 shadow-sm"></div>
                            <div><label for="no_badan_hukum" class="block font-medium text-sm text-gray-700">Nomor Badan Hukum</label><input type="text" id="no_badan_hukum" name="no_badan_hukum" value="{{ old('no_badan_hukum', $koperasi->no_badan_hukum) }}" class="block mt-1 w-full rounded-md border-gray-300 shadow-sm"></div>
                            <div><label for="tahun_berdiri" class="block font-medium text-sm text-gray-700">Tahun Berdiri</label><input type="number" id="tahun_berdiri" name="tahun_berdiri" value="{{ old('tahun_berdiri', $koperasi->tahun_berdiri) }}" class="block mt-1 w-full rounded-md border-gray-300 shadow-sm"></div>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-4">
                            <div>
                                <label class="block font-medium text-sm text-gray-700">Jenis Koperasi</label>
                                @php $jenis_koperasi_array = old('jenis_koperasi', $koperasi->jenis_koperasi ?? []); @endphp
                                <div class="mt-2 space-y-2">
                                    <div class="flex items-center"><input type="checkbox" name="jenis_koperasi[]" value="Simpan Pinjam" @if(in_array('Simpan Pinjam', $jenis_koperasi_array)) checked @endif class="rounded border-gray-300"><span class="ms-2 text-sm text-gray-600">Simpan Pinjam</span></div>
                                    <div class="flex items-center"><input type="checkbox" name="jenis_koperasi[]" value="Konsumsi" @if(in_array('Konsumsi', $jenis_koperasi_array)) checked @endif class="rounded border-gray-300"><span class="ms-2 text-sm text-gray-600">Konsumsi</span></div>
                                    <div class="flex items-center"><input type="checkbox" name="jenis_koperasi[]" value="Produksi" @if(in_array('Produksi', $jenis_koperasi_array)) checked @endif class="rounded border-gray-300"><span class="ms-2 text-sm text-gray-600">Produksi</span></div>
                                    <div class="flex items-center"><input type="checkbox" name="jenis_koperasi[]" value="Serba Usaha" @if(in_array('Serba Usaha', $jenis_koperasi_array)) checked @endif class="rounded border-gray-300"><span class="ms-2 text-sm text-gray-600">Serba Usaha</span></div>
                                    <div class="flex items-center"><input type="checkbox" name="jenis_koperasi[]" value="Lainnya" @if(in_array('Lainnya', $jenis_koperasi_array)) checked @endif class="rounded border-gray-300"><span class="ms-2 text-sm text-gray-600">Lainnya</span></div>
                                </div>
                            </div>
                            <div>
                                <label class="block font-medium text-sm text-gray-700">Status Koperasi</label>
                                <div class="mt-2 space-y-2">
                                    <div class="flex items-center"><input type="radio" name="status" value="Aktif" @if(old('status', $koperasi->status) == 'Aktif') checked @endif class="border-gray-300"><span class="ms-2 text-sm text-gray-600">Aktif</span></div>
                                    <div class="flex items-center"><input type="radio" name="status" value="Tidak Aktif" @if(old('status', $koperasi->status) == 'Tidak Aktif') checked @endif class="border-gray-300"><span class="ms-2 text-sm text-gray-600">Tidak Aktif</span></div>
                                    <div class="flex items-center"><input type="radio" name="status" value="Dalam Pembinaan" @if(old('status', $koperasi->status) == 'Dalam Pembinaan') checked @endif class="border-gray-300"><span class="ms-2 text-sm text-gray-600">Dalam Pembinaan</span></div>
                                </div>
                            </div>
                        </div>
                        <div class="mt-4"><label for="alamat" class="block font-medium text-sm text-gray-700">Alamat Lengkap</label><textarea id="alamat" name="alamat" rows="3" class="block mt-1 w-full rounded-md border-gray-300 shadow-sm">{{ old('alamat', $koperasi->alamat) }}</textarea></div>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-4">
                            <div><label for="latitude" class="block font-medium text-sm text-gray-700">Latitude</label><input type="text" id="latitude" name="latitude" value="{{ old('latitude', $koperasi->latitude) }}" class="block mt-1 w-full rounded-md border-gray-300 shadow-sm"></div>
                            <div><label for="longitude" class="block font-medium text-sm text-gray-700">Longitude</label><input type="text" id="longitude" name="longitude" value="{{ old('longitude', $koperasi->longitude) }}" class="block mt-1 w-full rounded-md border-gray-300 shadow-sm"></div>
                        </div>
                        <div class="mt-2">
                            <button type="button" class="text-sm text-blue-600 hover:underline" onclick="getLocation()">Ambil Lokasi Otomatis</button>
                            <button type="button" class="text-sm text-blue-600 hover:underline ms-4" onclick="openInMaps()">Buka di Google Maps</button>
                        </div>
                        <div class="mt-4"><label for="kontak" class="block font-medium text-sm text-gray-700">Nomor Telepon / Email</label><input type="text" id="kontak" name="kontak" value="{{ old('kontak', $koperasi->kontak) }}" class="block mt-1 w-full rounded-md border-gray-300 shadow-sm"></div>

                        <h4 class="text-lg font-semibold mt-6 mb-3 border-b pb-2">B. Data Keanggotaan</h4>
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                            <div><label for="anggota_l" class="block font-medium text-sm text-gray-700">Anggota Laki-laki</label><input type="number" id="anggota_l" name="anggota_l" oninput="updateTotal()" value="{{ old('anggota_l', $koperasi->anggota_l) }}" class="block mt-1 w-full rounded-md border-gray-300 shadow-sm"></div>
                            <div><label for="anggota_p" class="block font-medium text-sm text-gray-700">Anggota Perempuan</label><input type="number" id="anggota_p" name="anggota_p" oninput="updateTotal()" value="{{ old('anggota_p', $koperasi->anggota_p) }}" class="block mt-1 w-full rounded-md border-gray-300 shadow-sm"></div>
                            <div><label for="total_anggota" class="block font-medium text-sm text-gray-700">Total Anggota</label><input type="number" id="total_anggota" name="total_anggota" readonly value="{{ old('total_anggota', $koperasi->total_anggota) }}" class="block mt-1 w-full rounded-md border-gray-300 shadow-sm bg-gray-100"></div>
                        </div>
                        <div class="mt-4"><label for="pertumbuhan_anggota" class="block font-medium text-sm text-gray-700">Pertumbuhan Anggota Tahun Ini</label><input type="text" id="pertumbuhan_anggota" name="pertumbuhan_anggota" value="{{ old('pertumbuhan_anggota', $koperasi->pertumbuhan_anggota) }}" class="block mt-1 w-full rounded-md border-gray-300 shadow-sm"></div>
                        <div class="mt-4"><label for="struktur_kepengurusan" class="block font-medium text-sm text-gray-700">Struktur Kepengurusan</label><textarea id="struktur_kepengurusan" name="struktur_kepengurusan" rows="3" class="block mt-1 w-full rounded-md border-gray-300 shadow-sm">{{ old('struktur_kepengurusan', $koperasi->struktur_kepengurusan) }}</textarea></div>

                        <h4 class="text-lg font-semibold mt-6 mb-3 border-b pb-2">C. Data Usaha & Keuangan</h4>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div><label for="usaha_utama" class="block font-medium text-sm text-gray-700">Jenis Usaha Utama</label><input type="text" id="usaha_utama" name="usaha_utama" value="{{ old('usaha_utama', $koperasi->usaha_utama) }}" class="block mt-1 w-full rounded-md border-gray-300 shadow-sm"></div>
                            <div><label for="usaha_tambahan" class="block font-medium text-sm text-gray-700">Jenis Usaha Tambahan</label><input type="text" id="usaha_tambahan" name="usaha_tambahan" value="{{ old('usaha_tambahan', $koperasi->usaha_tambahan) }}" class="block mt-1 w-full rounded-md border-gray-300 shadow-sm"></div>
                            <div><label for="modal_sendiri" class="block font-medium text-sm text-gray-700">Modal Sendiri</label><input type="text" id="modal_sendiri" name="modal_sendiri" value="{{ old('modal_sendiri', $koperasi->modal_sendiri) }}" class="block mt-1 w-full rounded-md border-gray-300 shadow-sm"></div>
                            <div><label for="modal_pinjaman" class="block font-medium text-sm text-gray-700">Modal Pinjaman</label><input type="text" id="modal_pinjaman" name="modal_pinjaman" value="{{ old('modal_pinjaman', $koperasi->modal_pinjaman) }}" class="block mt-1 w-full rounded-md border-gray-300 shadow-sm"></div>
                            <div><label for="aset" class="block font-medium text-sm text-gray-700">Total Aset</label><input type="text" id="aset" name="aset" value="{{ old('aset', $koperasi->aset) }}" class="block mt-1 w-full rounded-md border-gray-300 shadow-sm"></div>
                            <div><label for="shu_terakhir" class="block font-medium text-sm text-gray-700">SHU Terakhir</label><input type="text" id="shu_terakhir" name="shu_terakhir" value="{{ old('shu_terakhir', $koperasi->shu_terakhir) }}" class="block mt-1 w-full rounded-md border-gray-300 shadow-sm"></div>
                            <div><label for="simpanan_wajib" class="block font-medium text-sm text-gray-700">Simpanan Wajib Anggota</label><input type="text" id="simpanan_wajib" name="simpanan_wajib" value="{{ old('simpanan_wajib', $koperasi->simpanan_wajib) }}" class="block mt-1 w-full rounded-md border-gray-300 shadow-sm"></div>
                            <div><label for="pinjaman_anggota" class="block font-medium text-sm text-gray-700">Pinjaman ke Anggota</label><input type="text" id="pinjaman_anggota" name="pinjaman_anggota" value="{{ old('pinjaman_anggota', $koperasi->pinjaman_anggota) }}" class="block mt-1 w-full rounded-md border-gray-300 shadow-sm"></div>
                        </div>

                        <h4 class="text-lg font-semibold mt-6 mb-3 border-b pb-2">D. Data Kelembagaan</h4>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-4">
                            <div>
                                <label class="block font-medium text-sm text-gray-700">Rapat Anggota Tahunan (RAT)</label>
                                <div class="mt-2 space-y-2">
                                    <div class="flex items-center"><input type="radio" name="rat" value="Dilaksanakan" @if(old('rat', $koperasi->rat) == 'Dilaksanakan') checked @endif class="border-gray-300"><span class="ms-2 text-sm text-gray-600">Dilaksanakan</span></div>
                                    <div class="flex items-center"><input type="radio" name="rat" value="Tidak Dilaksanakan" @if(old('rat', $koperasi->rat) == 'Tidak Dilaksanakan') checked @endif class="border-gray-300"><span class="ms-2 text-sm text-gray-600">Tidak Dilaksanakan</span></div>
                                </div>
                            </div>
                            <div>
                                <label class="block font-medium text-sm text-gray-700">Pendidikan/Pelatihan Anggota</label>
                                <div class="mt-2 space-y-2">
                                    <div class="flex items-center"><input type="radio" name="pelatihan_anggota" value="Ada" @if(old('pelatihan_anggota', $koperasi->pelatihan_anggota) == 'Ada') checked @endif class="border-gray-300"><span class="ms-2 text-sm text-gray-600">Ada</span></div>
                                    <div class="flex items-center"><input type="radio" name="pelatihan_anggota" value="Tidak Ada" @if(old('pelatihan_anggota', $koperasi->pelatihan_anggota) == 'Tidak Ada') checked @endif class="border-gray-300"><span class="ms-2 text-sm text-gray-600">Tidak Ada</span></div>
                                </div>
                            </div>
                        </div>
                        <div class="mt-4"><label for="kerjasama" class="block font-medium text-sm text-gray-700">Kerjasama dengan Lembaga Lain</label><textarea id="kerjasama" name="kerjasama" rows="3" class="block mt-1 w-full rounded-md border-gray-300 shadow-sm">{{ old('kerjasama', $koperasi->kerjasama) }}</textarea></div>

                        <h4 class="text-lg font-semibold mt-6 mb-3 border-b pb-2">E. Data Tenaga Kerja</h4>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div><label for="pegawai_tetap" class="block font-medium text-sm text-gray-700">Pegawai Tetap</label><input type="number" id="pegawai_tetap" name="pegawai_tetap" value="{{ old('pegawai_tetap', $koperasi->pegawai_tetap) }}" class="block mt-1 w-full rounded-md border-gray-300 shadow-sm"></div>
                            <div><label for="pegawai_tidak_tetap" class="block font-medium text-sm text-gray-700">Pegawai Tidak Tetap</label><input type="number" id="pegawai_tidak_tetap" name="pegawai_tidak_tetap" value="{{ old('pegawai_tidak_tetap', $koperasi->pegawai_tidak_tetap) }}" class="block mt-1 w-full rounded-md border-gray-300 shadow-sm"></div>
                        </div>
                        <div class="mt-4"><label for="pendidikan_pegawai" class="block font-medium text-sm text-gray-700">Tingkat Pendidikan Pegawai</label><textarea id="pendidikan_pegawai" name="pendidikan_pegawai" rows="3" class="block mt-1 w-full rounded-md border-gray-300 shadow-sm">{{ old('pendidikan_pegawai', $koperasi->pendidikan_pegawai) }}</textarea></div>

                        <h4 class="text-lg font-semibold mt-6 mb-3 border-b pb-2">F. Catatan Tambahan</h4>
                        <div class="mt-4"><label for="catatan" class="block font-medium text-sm text-gray-700">Catatan</label><textarea id="catatan" name="catatan" rows="4" class="block mt-1 w-full rounded-md border-gray-300 shadow-sm">{{ old('catatan', $koperasi->catatan) }}</textarea></div>

                        <div class="flex items-center justify-end mt-6 pt-4 border-t">
                            <a href="{{ route('koperasi.index') }}" class="text-sm text-gray-600 hover:text-gray-900 me-4">Batal</a>
                            <button type="submit" class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700">
                                Simpan Perubahan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <script>
        function updateTotal(){const l=parseInt(document.getElementById('anggota_l').value)||0;const p=parseInt(document.getElementById('anggota_p').value)||0;document.getElementById('total_anggota').value=l+p}
        function openInMaps(){const t=document.getElementById("latitude").value,e=document.getElementById("longitude").value;t&&e?window.open(`https://maps.google.com/?q=${t},${e}`,"_blank"):alert("Masukkan atau ambil koordinat terlebih dahulu!")}
        function getLocation(){navigator.geolocation?navigator.geolocation.getCurrentPosition(function(t){document.getElementById("latitude").value=t.coords.latitude,document.getElementById("longitude").value=t.coords.longitude},function(t){alert("Gagal mengambil lokasi: "+t.message)}):alert("Browser tidak mendukung Geolocation.")}
    </script>
</x-app-layout>