<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Daftar Atlet Baru - Jethree Academy</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo_j3.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Montserrat:wght@700;800;900&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #0b132b;
            background-image: url('{{ asset('images/ibl.jpg') }}');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
        }
        .overlay-navy {
            position: fixed;
            inset: 0;
            background: rgba(11, 19, 43, 0.86);
            z-index: 0;
        }
        .font-montserrat { font-family: 'Montserrat', sans-serif; }
        .pass-pill-ok { background-color: #dcfce7; color: #15803d; border-color: #86efac; }
        .pass-pill-wait { background-color: #f8fafc; color: #64748b; border-color: #e2e8f0; }
    </style>
</head>
<body class="min-h-screen py-4 px-3 sm:px-6 flex items-start sm:items-center justify-center text-slate-800 antialiased">
    <div class="overlay-navy"></div>

    <div class="w-full max-w-4xl bg-white rounded-2xl shadow-2xl border border-slate-100 overflow-hidden relative z-10">
        {{-- HEADER RINGKAS --}}
        <div class="px-5 py-3.5 bg-slate-50 border-b border-slate-200 flex flex-wrap items-center justify-between gap-3">
            <div class="flex items-center gap-3">
                <img src="{{ asset('images/logo_j3.png') }}" alt="Logo Jethree" class="w-9 h-9 object-contain shrink-0">
                <div>
                    <h1 class="font-montserrat text-base sm:text-lg font-extrabold text-[#0b132b] leading-tight">
                        Daftar Atlet Baru <span class="text-[#2a5d40]">Jethree Academy</span>
                    </h1>
                    <p class="text-[11px] text-slate-500">Isi data wali &amp; atlet sekali untuk langsung terhubung ke portal &amp; aplikasi.</p>
                </div>
            </div>
            <div class="flex items-center gap-3 text-xs font-semibold">
                <a href="{{ url('/') }}" class="px-2.5 py-1.5 rounded-lg text-slate-600 hover:text-slate-900 hover:bg-slate-200/70 transition">&larr; Beranda</a>
                <a href="{{ route('login') }}" class="px-3 py-1.5 rounded-lg bg-[#2a5d40] text-white hover:bg-[#204a32] transition shadow-sm">Masuk &rarr;</a>
            </div>
        </div>

        <div class="p-4 sm:p-6">
            {{-- ERROR SERVER --}}
            @if ($errors->any())
                <div class="mb-4 bg-red-50 border-l-4 border-red-500 px-3.5 py-2.5 rounded-r-lg text-xs text-red-700">
                    <p class="font-bold text-red-800 mb-1">Periksa kembali isian berikut:</p>
                    <ul class="list-disc list-inside space-y-0.5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- INFO WALI TERDETEKSI (AJAX checkWa) --}}
            <div id="waCheckNotice" class="hidden mb-4 bg-green-50 border border-green-200 text-green-800 px-3.5 py-2.5 rounded-xl text-xs flex items-center justify-between gap-2">
                <span id="waCheckText" class="font-medium"></span>
                <button type="button" onclick="this.parentElement.classList.add('hidden')" class="font-bold text-green-700 hover:text-green-900 px-1">&times;</button>
            </div>

            <form method="POST" action="{{ route('register') }}" enctype="multipart/form-data" class="space-y-4" id="regForm">
                @csrf

                {{-- 1. AKUN LOGIN & WALI (RINGKAS 1 BLOK) --}}
                <div class="rounded-xl border border-slate-200 bg-slate-50/60 p-3.5 sm:p-4">
                    <div class="flex items-center gap-2 mb-3">
                        <span class="w-5 h-5 rounded-full bg-[#0b132b] text-white text-[11px] font-bold flex items-center justify-center">1</span>
                        <h2 class="text-xs font-bold uppercase tracking-wider text-slate-800">Akun Login &amp; Data Wali</h2>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3">
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Email Aktif <span class="text-red-500">*</span></label>
                            <input type="email" name="email" value="{{ old('email') }}" required placeholder="contoh: wali@gmail.com"
                                class="w-full h-9 rounded-lg border-slate-300 bg-white px-3 text-sm focus:border-[#2a5d40] focus:ring-[#2a5d40]">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">No. HP / WA Orang Tua <span class="text-red-500">*</span></label>
                            <input type="number" name="no_hp_ortu" id="no_hp_ortu" value="{{ old('no_hp_ortu') }}" required placeholder="08xxxxxxxxxx"
                                class="w-full h-9 rounded-lg border-slate-300 bg-white px-3 text-sm focus:border-[#2a5d40] focus:ring-[#2a5d40]">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Nama Orang Tua / Wali <span class="text-red-500">*</span></label>
                            <input type="text" name="nama_ortu" id="nama_ortu" value="{{ old('nama_ortu') }}" required placeholder="Nama Lengkap Wali"
                                class="w-full h-9 rounded-lg border-slate-300 bg-white px-3 text-sm focus:border-[#2a5d40] focus:ring-[#2a5d40]">
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Password <span class="text-red-500">*</span></label>
                            <div class="relative">
                                <input type="password" name="password" id="password" required placeholder="Min. 8 karakter"
                                    class="w-full h-9 rounded-lg border-slate-300 bg-white px-3 pr-9 text-sm focus:border-[#2a5d40] focus:ring-[#2a5d40]">
                                <button type="button" onclick="togglePass('password')" class="absolute inset-y-0 right-0 px-2.5 flex items-center text-slate-400 hover:text-slate-600" aria-label="Lihat password">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" /></svg>
                                </button>
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Ulangi Password <span class="text-red-500">*</span></label>
                            <div class="relative">
                                <input type="password" name="password_confirmation" id="password_confirmation" required placeholder="Ketik ulang password"
                                    class="w-full h-9 rounded-lg border-slate-300 bg-white px-3 pr-9 text-sm focus:border-[#2a5d40] focus:ring-[#2a5d40]">
                                <button type="button" onclick="togglePass('password_confirmation')" class="absolute inset-y-0 right-0 px-2.5 flex items-center text-slate-400 hover:text-slate-600" aria-label="Lihat konfirmasi password">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" /></svg>
                                </button>
                            </div>
                        </div>

                        <div class="flex flex-col justify-end">
                            <div class="flex flex-wrap gap-1.5 text-[10px] font-semibold">
                                <span id="rule_length" class="pass-pill-wait px-2 py-1 rounded border">8+ Huruf</span>
                                <span id="rule_upper" class="pass-pill-wait px-2 py-1 rounded border">Kapital</span>
                                <span id="rule_number" class="pass-pill-wait px-2 py-1 rounded border">Angka</span>
                                <span id="rule_symbol" class="pass-pill-wait px-2 py-1 rounded border">Simbol</span>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- 2. BIODATA & SEKOLAH ATLET --}}
                <div class="rounded-xl border border-slate-200 bg-white p-3.5 sm:p-4">
                    <div class="flex flex-wrap items-center justify-between gap-2 mb-3">
                        <div class="flex items-center gap-2">
                            <span class="w-5 h-5 rounded-full bg-[#2a5d40] text-white text-[11px] font-bold flex items-center justify-center">2</span>
                            <h2 class="text-xs font-bold uppercase tracking-wider text-slate-800">Biodata &amp; Sekolah Atlet</h2>
                        </div>
                        <div class="flex items-center gap-2 text-xs">
                            <span id="age_feedback" class="hidden px-2 py-0.5 rounded-full bg-blue-50 text-blue-700 font-semibold border border-blue-200">
                                Umur: <span id="age_val">0</span> Thn
                            </span>
                            <span id="school_rec" class="hidden px-2 py-0.5 rounded-full bg-amber-50 text-amber-800 font-semibold border border-amber-200">
                                Rekomendasi: <span id="rec_val">-</span>
                            </span>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3">
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Nama Lengkap Atlet <span class="text-red-500">*</span></label>
                            <input type="text" name="name" value="{{ old('name') }}" required placeholder="Sesuai Akta Kelahiran"
                                class="w-full h-9 rounded-lg border-slate-300 px-3 text-sm focus:border-[#2a5d40] focus:ring-[#2a5d40]">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Nama Panggilan</label>
                            <input type="text" name="nama_panggilan" value="{{ old('nama_panggilan') }}" placeholder="Nama panggilan"
                                class="w-full h-9 rounded-lg border-slate-300 px-3 text-sm focus:border-[#2a5d40] focus:ring-[#2a5d40]">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Jenis Kelamin <span class="text-red-500">*</span></label>
                            <select name="jenis_kelamin" required class="w-full h-9 rounded-lg border-slate-300 px-3 text-sm bg-white focus:border-[#2a5d40] focus:ring-[#2a5d40]">
                                <option value="">-- Pilih --</option>
                                <option value="Laki-laki" {{ old('jenis_kelamin') == 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                                <option value="Perempuan" {{ old('jenis_kelamin') == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Tempat Lahir <span class="text-red-500">*</span></label>
                            <input type="text" name="tempat_lahir" value="{{ old('tempat_lahir') }}" required placeholder="Kota kelahiran"
                                class="w-full h-9 rounded-lg border-slate-300 px-3 text-sm focus:border-[#2a5d40] focus:ring-[#2a5d40]">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Tanggal Lahir <span class="text-red-500">*</span></label>
                            <input type="date" name="tgl_lahir" id="tgl_lahir" value="{{ old('tgl_lahir') }}" required
                                class="w-full h-9 rounded-lg border-slate-300 px-3 text-sm focus:border-[#2a5d40] focus:ring-[#2a5d40]">
                            <p id="tgl_error" class="text-[11px] text-red-600 font-semibold mt-0.5 hidden">Tanggal tidak valid!</p>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Kategori (Otomatis)</label>
                            <input type="text" id="kategori_display" readonly placeholder="Otomatis dari Tgl Lahir"
                                class="w-full h-9 rounded-lg border-slate-200 bg-slate-100 px-3 text-sm font-bold text-[#2a5d40] cursor-not-allowed">
                            <input type="hidden" name="kategori" id="kategori_input">
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Jenjang Sekolah <span class="text-red-500">*</span></label>
                            <select name="jenjang_sekolah" required class="w-full h-9 rounded-lg border-slate-300 px-3 text-sm bg-white focus:border-[#2a5d40] focus:ring-[#2a5d40]">
                                <option value="">-- Pilih --</option>
                                <option value="SD" {{ old('jenjang_sekolah') == 'SD' ? 'selected' : '' }}>SD / MI</option>
                                <option value="SMP" {{ old('jenjang_sekolah') == 'SMP' ? 'selected' : '' }}>SMP / MTs</option>
                                <option value="SMA" {{ old('jenjang_sekolah') == 'SMA' ? 'selected' : '' }}>SMA / SMK</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Nama Sekolah <span class="text-red-500">*</span></label>
                            <input type="text" name="nama_sekolah" value="{{ old('nama_sekolah') }}" required placeholder="Contoh: SMAN 2 Kediri"
                                class="w-full h-9 rounded-lg border-slate-300 px-3 text-sm focus:border-[#2a5d40] focus:ring-[#2a5d40]">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">No. WhatsApp Atlet <span class="text-red-500">*</span></label>
                            <input type="number" name="no_hp" value="{{ old('no_hp') }}" required placeholder="08xxxxxxxxxx"
                                class="w-full h-9 rounded-lg border-slate-300 px-3 text-sm focus:border-[#2a5d40] focus:ring-[#2a5d40]">
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Posisi (Opsional)</label>
                            <select name="posisi" class="w-full h-9 rounded-lg border-slate-300 px-3 text-sm bg-white focus:border-[#2a5d40] focus:ring-[#2a5d40]">
                                <option value="">-- Belum Tahu --</option>
                                <option value="Point Guard">Point Guard</option>
                                <option value="Shooting Guard">Shooting Guard</option>
                                <option value="Center">Center</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Alamat Domisili</label>
                            <input type="text" name="alamat" value="{{ old('alamat') }}" placeholder="Alamat singkat domisili"
                                class="w-full h-9 rounded-lg border-slate-300 px-3 text-sm focus:border-[#2a5d40] focus:ring-[#2a5d40]">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Foto Profil (Opsional)</label>
                            <input type="file" name="foto_profil" accept="image/*"
                                class="block w-full h-9 text-xs text-slate-500 file:mr-2.5 file:h-full file:px-3 file:border-0 file:text-xs file:font-semibold file:bg-green-50 file:text-[#2a5d40] hover:file:bg-green-100 border border-slate-300 rounded-lg bg-white overflow-hidden">
                        </div>
                    </div>
                </div>

                {{-- 3. DAFTAR MULTI-ANAK (OPSIONAL, RINGKAS) --}}
                <div class="rounded-xl border border-green-200 bg-green-50/70 px-3.5 py-3">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <div>
                            <p class="text-xs font-bold text-slate-800">Daftarkan lebih dari 1 anak dalam 1 akun wali? <span class="font-normal text-slate-600">(Opsional)</span></p>
                        </div>
                        <button type="button" id="tambahAnak"
                            class="px-3 py-1.5 rounded-lg bg-white border border-[#2a5d40] text-[#2a5d40] hover:bg-[#2a5d40] hover:text-white font-bold text-xs transition">
                            + Tambah Anak
                        </button>
                    </div>
                    <div id="anakTambahan" class="space-y-3 mt-3 empty:mt-0"></div>
                    <p id="registrasiApiError" class="hidden text-xs font-semibold text-red-700 mt-2"></p>
                </div>

                {{-- TOMBOL SUBMIT --}}
                <div class="flex flex-col sm:flex-row items-center justify-between gap-3 pt-1">
                    <p class="text-[11px] text-slate-500">Dengan mendaftar, akun wali &amp; atlet siap dipakai di Web &amp; Aplikasi Android.</p>
                    <button type="submit" id="submitBtn"
                        class="w-full sm:w-auto px-7 py-2.5 rounded-xl shadow-md text-sm font-bold text-white bg-slate-400 cursor-not-allowed transition"
                        disabled>
                        Lengkapi Password Dulu
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function togglePass(id) {
            const input = document.getElementById(id);
            if (input) input.type = input.type === 'password' ? 'text' : 'password';
        }

        document.addEventListener('DOMContentLoaded', function () {
            const tglInput = document.getElementById('tgl_lahir');
            const ageFeedback = document.getElementById('age_feedback');
            const ageVal = document.getElementById('age_val');
            const schoolRec = document.getElementById('school_rec');
            const recVal = document.getElementById('rec_val');
            const katDisplay = document.getElementById('kategori_display');
            const katInput = document.getElementById('kategori_input');
            const tglError = document.getElementById('tgl_error');
            const genderSelect = document.querySelector('select[name="jenis_kelamin"]');
            const passInput = document.getElementById('password');
            const submitBtn = document.getElementById('submitBtn');

            function hitungKategoriOtomatis() {
                if (!tglInput.value) return;
                const birthDate = new Date(tglInput.value);
                const today = new Date();
                if (birthDate >= today) {
                    tglError.classList.remove('hidden');
                    tglInput.value = '';
                    ageFeedback.classList.add('hidden');
                    schoolRec.classList.add('hidden');
                    katDisplay.value = 'Tanggal Invalid';
                    return;
                }
                tglError.classList.add('hidden');

                let age = today.getFullYear() - birthDate.getFullYear();
                const m = today.getMonth() - birthDate.getMonth();
                if (m < 0 || (m === 0 && today.getDate() < birthDate.getDate())) age--;

                ageFeedback.classList.remove('hidden');
                ageVal.innerText = age;

                let baseKategori = 'Senior';
                if (age <= 10) baseKategori = 'KU-10';
                else if (age <= 12) baseKategori = 'KU-12';
                else if (age <= 14) baseKategori = 'KU-14';
                else if (age <= 16) baseKategori = 'KU-16';
                else if (age <= 18) baseKategori = 'KU-18';

                const genderSuffix = (baseKategori !== 'Senior' && genderSelect.value !== '')
                    ? (genderSelect.value === 'Laki-laki' ? ' Putra' : ' Putri')
                    : '';

                const kategoriFinal = baseKategori + genderSuffix;
                katDisplay.value = kategoriFinal;
                katInput.value = kategoriFinal;

                let jenjang = '-';
                if (age >= 5 && age <= 10) jenjang = 'SD / MI';
                else if (age >= 11 && age <= 14) jenjang = 'SMP / MTs';
                else if (age >= 15 && age <= 18) jenjang = 'SMA / SMK';
                else if (age > 18) jenjang = 'Kuliah';

                schoolRec.classList.remove('hidden');
                recVal.innerText = jenjang;
            }

            tglInput.addEventListener('change', hitungKategoriOtomatis);
            genderSelect.addEventListener('change', hitungKategoriOtomatis);
            if (tglInput.value) hitungKategoriOtomatis();

            function updateRule(id, valid) {
                const el = document.getElementById(id);
                if (!el) return;
                el.classList.toggle('pass-pill-ok', valid);
                el.classList.toggle('pass-pill-wait', !valid);
            }

            function validatePass() {
                const val = passInput.value;
                const rules = {
                    length: val.length >= 8,
                    upper: /[A-Z]/.test(val),
                    number: /[0-9]/.test(val),
                    symbol: /[!@#$%^&*(),.?":{}|<>]/.test(val)
                };
                updateRule('rule_length', rules.length);
                updateRule('rule_upper', rules.upper);
                updateRule('rule_number', rules.number);
                updateRule('rule_symbol', rules.symbol);

                const isValid = Object.values(rules).every(Boolean);
                submitBtn.disabled = !isValid;
                if (isValid) {
                    submitBtn.classList.remove('bg-slate-400', 'cursor-not-allowed');
                    submitBtn.classList.add('bg-[#2a5d40]', 'hover:bg-[#204a32]');
                    submitBtn.textContent = 'Daftar Sekarang';
                } else {
                    submitBtn.classList.add('bg-slate-400', 'cursor-not-allowed');
                    submitBtn.classList.remove('bg-[#2a5d40]', 'hover:bg-[#204a32]');
                    submitBtn.textContent = 'Lengkapi Password Dulu';
                }
            }
            passInput.addEventListener('input', validatePass);

            // Cek WA Ortu via fetch ringan (tanpa jQuery)
            const hpOrtu = document.getElementById('no_hp_ortu');
            const namaOrtu = document.getElementById('nama_ortu');
            const waNotice = document.getElementById('waCheckNotice');
            const waText = document.getElementById('waCheckText');

            hpOrtu?.addEventListener('blur', async function () {
                const wa = this.value.trim();
                if (wa.length <= 8) return;
                try {
                    const res = await fetch(@json(route('public.checkWa')), {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': @json(csrf_token()),
                        },
                        body: JSON.stringify({ no_hp: wa })
                    });
                    const data = await res.json();
                    if (data.status === 'ditemukan' && data.nama_orang_tua) {
                        namaOrtu.value = data.nama_orang_tua;
                        namaOrtu.readOnly = true;
                        namaOrtu.classList.add('bg-slate-100', 'cursor-not-allowed');
                        waText.textContent = `Nomor WA terdeteksi sebagai wali terdaftar (${data.nama_orang_tua}). Nama otomatis diisi.`;
                        waNotice.classList.remove('hidden');
                    } else {
                        namaOrtu.readOnly = false;
                        namaOrtu.classList.remove('bg-slate-100', 'cursor-not-allowed');
                        waNotice.classList.add('hidden');
                    }
                } catch (_) {}
            });

            // Kompresi foto otomatis <= 200 KB
            const MAX_BYTES = 200 * 1024;
            const compress = (file) => new Promise((resolve) => {
                if (!file || !file.type.startsWith('image/') || file.size <= MAX_BYTES) return resolve(file);
                const r = new FileReader();
                r.onerror = () => resolve(file);
                r.onload = (ev) => {
                    const img = new Image();
                    img.onerror = () => resolve(file);
                    img.onload = async () => {
                        let w = img.naturalWidth || img.width, h = img.naturalHeight || img.height;
                        if (w > 900 || h > 900) {
                            const ratio = Math.min(900 / w, 900 / h);
                            w = Math.max(1, Math.round(w * ratio));
                            h = Math.max(1, Math.round(h * ratio));
                        }
                        const canvas = document.createElement('canvas');
                        const ctx = canvas.getContext('2d');
                        if (!ctx) return resolve(file);
                        const toBlob = (q) => new Promise((res) => {
                            canvas.width = w; canvas.height = h;
                            ctx.fillStyle = '#fff'; ctx.fillRect(0, 0, w, h);
                            ctx.drawImage(img, 0, 0, w, h);
                            canvas.toBlob((b) => res(b), 'image/jpeg', q);
                        });
                        let blob = null;
                        for (const q of [0.85, 0.72, 0.58, 0.45, 0.34]) {
                            blob = await toBlob(q);
                            if (blob && blob.size <= MAX_BYTES) break;
                        }
                        if (!blob || blob.size >= file.size) return resolve(file);
                        resolve(new File([blob], file.name.replace(/\.[^/.]+$/, '') + '.jpg', { type: 'image/jpeg', lastModified: Date.now() }));
                    };
                    img.src = ev.target.result;
                };
                r.readAsDataURL(file);
            });

            document.addEventListener('change', async (e) => {
                const input = e.target;
                if (!input || input.tagName !== 'INPUT' || input.type !== 'file') return;
                if (input.dataset.j3Compressed === '1') { input.dataset.j3Compressed = ''; return; }
                const file = input.files && input.files[0];
                if (!file || !file.type.startsWith('image/')) return;
                const origKb = Math.round(file.size / 1024);
                const compressed = await compress(file);
                if (compressed !== file && typeof DataTransfer !== 'undefined') {
                    const dt = new DataTransfer();
                    dt.items.add(compressed);
                    input.files = dt.files;
                    input.dataset.j3Compressed = '1';
                    input.dispatchEvent(new Event('change', { bubbles: true }));
                }
                let badge = input.parentElement?.querySelector('.j3-compress-info');
                if (!badge) {
                    badge = document.createElement('p');
                    input.insertAdjacentElement('afterend', badge);
                }
                const finalKb = Math.max(1, Math.round(compressed.size / 1024));
                badge.className = 'j3-compress-info text-[11px] font-semibold text-green-700 mt-1';
                badge.textContent = compressed.size < file.size
                    ? `Dikompres otomatis: ${origKb} KB → ${finalKb} KB`
                    : `Ukuran siap: ${finalKb} KB`;
            }, true);

            // Multi-anak via /api/register
            const form = document.getElementById('regForm');
            const list = document.getElementById('anakTambahan');
            const addButton = document.getElementById('tambahAnak');
            const errorBox = document.getElementById('registrasiApiError');
            if (form && list && addButton) {
                const card = (index) => {
                    const wrapper = document.createElement('div');
                    wrapper.className = 'rounded-lg border border-green-200 bg-white p-3';
                    wrapper.innerHTML = `
                        <div class="flex items-center justify-between mb-2">
                            <strong class="text-xs font-bold text-slate-800">Anak ${index + 2}</strong>
                            <button type="button" class="text-red-600 hover:underline text-xs font-semibold remove-child">Hapus</button>
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-2.5">
                            <input class="child-name h-9 rounded-lg border-slate-300 px-3 text-sm" required placeholder="Nama lengkap atlet">
                            <input class="child-dob h-9 rounded-lg border-slate-300 px-3 text-sm" required type="date" max="${new Date().toISOString().slice(0,10)}" aria-label="Tanggal lahir">
                            <select class="child-gender h-9 rounded-lg border-slate-300 px-3 text-sm bg-white"><option value="Laki-laki">Laki-laki</option><option value="Perempuan">Perempuan</option></select>
                            <select class="child-level h-9 rounded-lg border-slate-300 px-3 text-sm bg-white"><option value="SD">SD / MI</option><option value="SMP">SMP / MTs</option><option value="SMA">SMA / SMK</option></select>
                            <input class="child-school h-9 rounded-lg border-slate-300 px-3 text-sm" required placeholder="Nama sekolah">
                            <input class="child-phone h-9 rounded-lg border-slate-300 px-3 text-sm" type="tel" placeholder="Nomor atlet (opsional)">
                        </div>`;
                    wrapper.querySelector('.remove-child').addEventListener('click', () => { wrapper.remove(); updateLabels(); });
                    return wrapper;
                };
                const updateLabels = () => {
                    [...list.children].forEach((node, i) => node.querySelector('strong').textContent = `Anak ${i + 2}`);
                    addButton.disabled = list.children.length >= 7;
                    addButton.classList.toggle('opacity-50', addButton.disabled);
                };
                addButton.addEventListener('click', () => {
                    if (list.children.length < 7) list.appendChild(card(list.children.length));
                    updateLabels();
                });

                form.addEventListener('submit', async (event) => {
                    if (!list.children.length) return;
                    event.preventDefault();
                    errorBox.classList.add('hidden');
                    const value = (selector) => form.querySelector(selector)?.value?.trim() || '';
                    const children = [{
                        name: value('[name="name"]'), date_of_birth: value('[name="tgl_lahir"]'),
                        gender: value('[name="jenis_kelamin"]'), school_level: value('[name="jenjang_sekolah"]'),
                        school_name: value('[name="nama_sekolah"]'), phone: value('[name="no_hp"]'), address: value('[name="alamat"]'),
                    }];
                    for (const node of list.children) children.push({
                        name: node.querySelector('.child-name').value.trim(), date_of_birth: node.querySelector('.child-dob').value,
                        gender: node.querySelector('.child-gender').value, school_level: node.querySelector('.child-level').value,
                        school_name: node.querySelector('.child-school').value.trim(), phone: node.querySelector('.child-phone').value.trim(),
                    });
                    submitBtn.disabled = true; submitBtn.textContent = 'Menyimpan pendaftaran...';
                    try {
                        const response = await fetch(@json(url('/api/register')), {
                            method: 'POST', headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
                            body: JSON.stringify({
                                guardian_name: value('[name="nama_ortu"]'),
                                phone: value('[name="no_hp_ortu"]'),
                                email: value('[name="email"]'),
                                password: value('[name="password"]'),
                                password_confirmation: value('[name="password_confirmation"]'),
                                children,
                            }),
                        });
                        const result = await response.json();
                        if (!response.ok || result.success !== true) {
                            const firstError = result.errors ? Object.values(result.errors)[0]?.[0] : null;
                            throw new Error(firstError || result.message || 'Pendaftaran belum berhasil.');
                        }
                        window.location.href = @json(route('login')) + '?registered=1';
                    } catch (error) {
                        errorBox.textContent = error.message || 'Koneksi gagal. Coba lagi.';
                        errorBox.classList.remove('hidden');
                        submitBtn.disabled = false; submitBtn.textContent = 'Daftar Sekarang';
                    }
                });
            }
        });
    </script>
</body>
</html>
