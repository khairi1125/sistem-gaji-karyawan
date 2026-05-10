{{-- Menggunakan layout utama dari resources/views/template/app.blade.php --}}
@extends('template.app')

@section('content')

{{-- Judul halaman --}}
<div class="row mb-4">
    <div class="col-12">
        <h4 class="fw-bold">Input Gaji Karyawan</h4>
        <p class="text-muted">Isi form berikut untuk menginput gaji karyawan</p>
    </div>
</div>

{{--
    id="appGaji" adalah titik mount Vue.
    Semua elemen di dalam div ini dikendalikan oleh Vue.
    Di luar div ini, Vue tidak bekerja.
--}}
<div id="appGaji">
    <form action="{{ route('admin.gaji.store') }}" method="POST">
        @csrf

        <div class="row">

            {{-- ===== KOLOM KIRI: Info gaji & ringkasan ===== --}}
            <div class="col-md-6">
                <div class="card p-4 mb-4">
                    <h6 class="fw-bold mb-3">Informasi Gaji</h6>

                    {{-- Pilih karyawan: saat berubah, panggil method Vue fetchGajiPokok() via AJAX --}}
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Karyawan</label>
                        <select name="karyawan_id" class="form-select @error('karyawan_id') is-invalid @enderror"
                            @change="fetchGajiPokok($event.target.value)">
                            <option value="">-- Pilih Karyawan --</option>
                            @foreach($karyawan as $k)
                                <option value="{{ $k->id }}" {{ old('karyawan_id') == $k->id ? 'selected' : '' }}>
                                    {{ $k->nama }} - {{ $k->jabatan }}
                                </option>
                            @endforeach
                        </select>
                        @error('karyawan_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    {{-- Pilih bulan dan tahun --}}
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Bulan</label>
                            <select name="bulan" class="form-select @error('bulan') is-invalid @enderror">
                                <option value="">-- Pilih Bulan --</option>
                                @foreach(['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'] as $i => $bulan)
                                    <option value="{{ $i + 1 }}" {{ old('bulan') == $i + 1 ? 'selected' : '' }}>
                                        {{ $bulan }}
                                    </option>
                                @endforeach
                            </select>
                            @error('bulan') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Tahun</label>
                            <select name="tahun" class="form-select @error('tahun') is-invalid @enderror">
                                @foreach(range(date('Y'), date('Y') - 4) as $tahun)
                                    <option value="{{ $tahun }}" {{ old('tahun', date('Y')) == $tahun ? 'selected' : '' }}>
                                        {{ $tahun }}
                                    </option>
                                @endforeach
                            </select>
                            @error('tahun') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    {{-- Gaji pokok: ditampilkan dari data Vue (gajiPokok) --}}
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Gaji Pokok</label>
                        <div class="input-group">
                            <span class="input-group-text">Rp</span>
                            {{-- :value = binding satu arah dari data Vue ke tampilan --}}
                            <input type="text" class="form-control" readonly
                                :value="formatRupiah(gajiPokok)"
                                placeholder="Otomatis dari data karyawan"
                                style="background-color: #f8f9fa;">
                        </div>
                    </div>
                </div>

                {{--
                    Ringkasan gaji: semua nilai diambil dari computed property Vue.
                    computed = nilai yang dihitung otomatis setiap kali data berubah.
                    Tidak perlu update manual seperti JavaScript biasa.
                --}}
                <div class="card p-4" style="background-color: #1a237e; color: white;">
                    <h6 class="fw-bold mb-3">Ringkasan Gaji</h6>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Gaji Pokok</span>
                        {{-- {{ }} di Vue = tampilkan nilai variabel --}}
                        <span>Rp @{{ formatRupiah(gajiPokok) }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2 text-success">
                        <span>+ Total Tunjangan</span>
                        {{-- totalTunjangan adalah computed property, dihitung otomatis --}}
                        <span>Rp @{{ formatRupiah(totalTunjangan) }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-3 text-danger">
                        <span>- Total Potongan</span>
                        <span>Rp @{{ formatRupiah(totalPotongan) }}</span>
                    </div>
                    <hr style="border-color: rgba(255,255,255,0.3);">
                    <div class="d-flex justify-content-between fw-bold fs-5">
                        <span>Gaji Bersih</span>
                        <span>Rp @{{ formatRupiah(gajiBersih) }}</span>
                    </div>
                </div>
            </div>

            {{-- ===== KOLOM KANAN: Tunjangan & Potongan (dikelola Vue) ===== --}}
            <div class="col-md-6">

                {{-- Section Tunjangan --}}
                <div class="card p-4 mb-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h6 class="fw-bold mb-0">Tunjangan</h6>
                        {{-- @click = event listener Vue, panggil method tambahTunjangan() --}}
                        <button type="button" class="btn btn-sm btn-success" @click="tambahTunjangan">
                            <i class="fas fa-plus me-1"></i> Tambah
                        </button>
                    </div>

                    {{--
                        v-for = loop array tunjangan dari data Vue.
                        Setiap elemen array dirender sebagai satu baris.
                        :key = identifier unik tiap baris (wajib di Vue)
                    --}}
                    <div v-for="(item, index) in tunjangan" :key="index" class="row mb-2">
                        <div class="col-6">
                            {{-- v-model = binding dua arah: input ↔ data Vue --}}
                            <input type="text" :name="'nama_tunjangan[' + index + ']'"
                                v-model="item.nama"
                                class="form-control" placeholder="Nama tunjangan">
                        </div>
                        <div class="col-5">
                            {{--
                                v-model.number = binding dua arah + konversi ke angka otomatis.
                                Saat nilai berubah, totalTunjangan computed langsung hitung ulang.
                            --}}
                            <input type="number" :name="'nominal_tunjangan[' + index + ']'"
                                v-model.number="item.nominal"
                                class="form-control" placeholder="Nominal" min="0">
                        </div>
                        <div class="col-1 d-flex align-items-center">
                            {{-- @click dengan parameter index untuk hapus baris yang tepat --}}
                            <button type="button" class="btn btn-sm btn-outline-danger"
                                @click="hapusTunjangan(index)">
                                <i class="fas fa-times"></i>
                            </button>
                        </div>
                    </div>
                </div>

                {{-- Section Potongan --}}
                <div class="card p-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h6 class="fw-bold mb-0">Potongan</h6>
                        <button type="button" class="btn btn-sm btn-danger" @click="tambahPotongan">
                            <i class="fas fa-plus me-1"></i> Tambah
                        </button>
                    </div>

                    <div v-for="(item, index) in potongan" :key="index" class="row mb-2">
                        <div class="col-6">
                            <input type="text" :name="'nama_potongan[' + index + ']'"
                                v-model="item.nama"
                                class="form-control" placeholder="Nama potongan">
                        </div>
                        <div class="col-5">
                            <input type="number" :name="'nominal_potongan[' + index + ']'"
                                v-model.number="item.nominal"
                                class="form-control" placeholder="Nominal" min="0">
                        </div>
                        <div class="col-1 d-flex align-items-center">
                            <button type="button" class="btn btn-sm btn-outline-danger"
                                @click="hapusPotongan(index)">
                                <i class="fas fa-times"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Tombol simpan dan kembali --}}
        <div class="d-flex gap-2 mt-4">
            <button type="submit" class="btn btn-primary px-4">
                <i class="fas fa-save me-1"></i> Simpan Gaji
            </button>
            <a href="{{ route('admin.gaji.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left me-1"></i> Kembali
            </a>
        </div>
    </form>
</div>
@endsection

@section('scripts')
{{-- Load Vue 3 dari CDN --}}
<script src="https://cdn.jsdelivr.net/npm/vue@3/dist/vue.global.js"></script>

<script>
    // Buat aplikasi Vue
    const { createApp } = Vue;

    createApp({
        // ===== DATA =====
        // Semua variabel yang bisa berubah dan mempengaruhi tampilan
        data() {
            return {
                gajiPokok: 0,       // Gaji pokok karyawan yang dipilih (diisi via AJAX)

                // Array tunjangan: setiap elemen = satu baris input
                // Dimulai dengan satu baris kosong
                tunjangan: [
                    { nama: '', nominal: 0 }
                ],

                // Array potongan: sama seperti tunjangan
                potongan: [
                    { nama: '', nominal: 0 }
                ],
            };
        },

        // ===== COMPUTED =====
        // Nilai yang dihitung otomatis setiap kali data berubah
        // Tidak perlu dipanggil manual, Vue yang urus
        computed: {
            // Jumlahkan semua nominal tunjangan
            totalTunjangan() {
                return this.tunjangan.reduce((total, item) => total + (item.nominal || 0), 0);
            },

            // Jumlahkan semua nominal potongan
            totalPotongan() {
                return this.potongan.reduce((total, item) => total + (item.nominal || 0), 0);
            },

            // Hitung gaji bersih: gaji pokok + tunjangan - potongan
            gajiBersih() {
                return Math.round(this.gajiPokok + this.totalTunjangan - this.totalPotongan);
            },
        },

        // ===== METHODS =====
        // Fungsi-fungsi yang bisa dipanggil dari template HTML
        methods: {
            // AJAX: ambil data karyawan dari server saat dropdown berubah
            fetchGajiPokok(karyawanId) {
                if (!karyawanId) {
                    this.gajiPokok = 0;
                    return;
                }

                // Kirim request ke endpoint AJAX yang sudah dibuat di KaryawanController
                fetch(`/admin/karyawan/${karyawanId}/data`)
                    .then(res => res.json())
                    .then(data => {
                        // Update data Vue → tampilan otomatis ikut berubah
                        this.gajiPokok = data.gaji_pokok;
                    })
                    .catch(err => {
                        console.error('AJAX error:', err);
                        alert('Gagal mengambil data karyawan.');
                    });
            },

            // Tambah baris tunjangan baru ke array
            tambahTunjangan() {
                this.tunjangan.push({ nama: '', nominal: 0 });
            },

            // Hapus baris tunjangan berdasarkan index
            hapusTunjangan(index) {
                this.tunjangan.splice(index, 1);
            },

            // Tambah baris potongan baru ke array
            tambahPotongan() {
                this.potongan.push({ nama: '', nominal: 0 });
            },

            // Hapus baris potongan berdasarkan index
            hapusPotongan(index) {
                this.potongan.splice(index, 1);
            },

            // Format angka ke format rupiah Indonesia
            formatRupiah(angka) {
                return Math.round(parseFloat(angka || 0)).toLocaleString('id-ID');
            },
        },

    // Mount Vue ke elemen dengan id="appGaji"
    }).mount('#appGaji');
</script>
@endsection
