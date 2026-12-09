<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Jethree Academy</title>
    <link rel="icon" type="image/png" href="{{ secure_asset('images/logo_j3.png') }}">
    
    {{-- FONT: Inter & Montserrat --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Montserrat:wght@700;800;900&display=swap" rel="stylesheet">
    
    {{-- TAILWIND CSS --}}
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                        montserrat: ['Montserrat', 'sans-serif'],
                    },
                    colors: {
                        jethree: {
                            50: '#f2f7f4',
                            600: '#2a5d40', // Forest Green
                            700: '#204a32',
                            navy: '#0b132b', // Midnight Navy
                        }
                    }
                }
            }
        }
</script>

    <style>
        body { 
            font-family: 'Inter', sans-serif; 
            /* BACKGROUND FOTO LAPANGAN BASKET */
            background-image: url('{{ secure_asset('images/ibl.jpg') }}');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            background-attachment: fixed;
        }
        
        /* LAPISAN OVERLAY MIDNIGHT NAVY GELAP */
        .overlay-navy {
            position: fixed;
            top: 0; left: 0; right: 0; bottom: 0;
            background-color: #0b132b; /* Midnight Navy */
            opacity: 0.85; /* Tingkat kegelapan 85% */
            z-index: -1;
        }

        /* EFEK GLOW UNTUK TOMBOL CTA */
        .btn-glow { box-shadow: 0 0 15px rgba(42, 93, 64, 0.4); }
        .btn-glow:hover { box-shadow: 0 0 25px rgba(42, 93, 64, 0.6); }

        /* ANIMASI MUNCUL */
        @keyframes fadeInUp { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
        .animate-fade-in-up { animation: fadeInUp 0.6s ease-out forwards; }
        input::-ms-reveal, input::-ms-clear { display: none !important; }
</style>
</head>
<body class="min-h-screen flex items-center justify-center p-4 overflow-x-hidden">

    {{-- Selimut Gelap untuk foto lapangan basket --}}
    <div class="overlay-navy"></div>

    {{-- KARTU FORM LOGIN (Kotak Putih Melayang) --}}
    <div class="w-full max-w-md bg-white rounded-3xl shadow-2xl p-6 sm:p-8 border border-slate-100 relative z-10 animate-fade-in-up">
        
        {{-- HEADER KARTU --}}
        <div class="flex flex-col items-center mb-6 text-center">
            <img src="{{ secure_asset('images/logo_j3.png') }}" alt="Logo Jethree" class="w-20 h-20 md:w-24 md:h-24 object-contain mb-3 drop-shadow-md">
            <h1 class="font-montserrat text-2xl font-black text-jethree-navy tracking-tight uppercase">
                Jethree <span class="text-jethree-600">Academy</span>
            </h1>
            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-[0.2em] mt-1.5">Sistem Informasi Manajemen</p>
        </div>

        {{-- PESAN STATUS (Jika ada) --}}
        @if (request()->query('registered'))
            <div class="mb-6 text-center bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-xl text-sm font-bold shadow-sm">
                Akun wali berhasil dibuat. Masuk dengan email atau nomor WhatsApp dan password untuk membayar tagihan pendaftaran.
            </div>
        @endif
        @if (session('success'))
            <div class="mb-6 text-center bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-xl text-sm font-bold shadow-sm">{{ session('success') }}</div>
        @endif
        @if (session('status'))
            <div class="mb-6 text-center bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-xl text-sm font-bold shadow-sm">
                {{ session('status') }}
</div>
        @endif

        {{-- FORM INPUT --}}
        <form method="POST" action="{{ route('login') }}" class="space-y-4">
            @csrf

            {{-- INPUT EMAIL (Floating Label Style) --}}
            <div class="relative">
                <input id="email" class="peer block w-full px-5 py-4 rounded-xl border-2 border-slate-200 bg-slate-50 placeholder-transparent focus:border-jethree-600 focus:bg-white focus:outline-none focus:ring-0 transition-colors font-semibold text-slate-800" 
                       type="text" name="email" value="{{ old('email') }}" required autofocus autocomplete="username"
                       placeholder="Email atau nomor WhatsApp" />
                <label for="email" class="absolute left-4 -top-2.5 bg-white px-1.5 text-[10px] font-black text-slate-400 uppercase tracking-widest transition-all peer-placeholder-shown:top-4 peer-placeholder-shown:text-sm peer-placeholder-shown:text-slate-400 peer-placeholder-shown:font-semibold peer-placeholder-shown:normal-case peer-focus:-top-2.5 peer-focus:text-[10px] peer-focus:text-jethree-600 peer-focus:font-black peer-focus:uppercase peer-focus:tracking-widest rounded">
                    Email atau Nomor WhatsApp
</label>
                @if ($errors->has('email'))
                    <p class="mt-1.5 text-xs text-red-600 font-bold ml-1">{{ $errors->first('email') }}</p>
                @endif
</div>

            {{-- INPUT PASSWORD (Floating Label Style) --}}
            <div class="relative">
                <input id="password" class="peer block w-full px-5 py-4 rounded-xl border-2 border-slate-200 bg-slate-50 placeholder-transparent focus:border-jethree-600 focus:bg-white focus:outline-none focus:ring-0 transition-colors font-semibold text-slate-800 pr-12" 
                       type="password" name="password" required autocomplete="current-password"
                       placeholder="Password" />
                <label for="password" class="absolute left-4 -top-2.5 bg-white px-1.5 text-[10px] font-black text-slate-400 uppercase tracking-widest transition-all peer-placeholder-shown:top-4 peer-placeholder-shown:text-sm peer-placeholder-shown:text-slate-400 peer-placeholder-shown:font-semibold peer-placeholder-shown:normal-case peer-focus:-top-2.5 peer-focus:text-[10px] peer-focus:text-jethree-600 peer-focus:font-black peer-focus:uppercase peer-focus:tracking-widest rounded">
                    Password
</label>
                
                {{-- Toggle Password --}}
                <button type="button" onclick="togglePassword()" class="absolute inset-y-0 right-4 flex items-center text-slate-400 hover:text-jethree-600 transition" title="Lihat / Sembunyikan Password" aria-label="Lihat / Sembunyikan Password">
                    <svg id="eyeIconShow" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" /></svg>
                    <svg id="eyeIconHide" class="w-5 h-5 hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" /></svg>
                </button>

                @if ($errors->has('password'))
                    <p class="mt-1.5 text-xs text-red-600 font-bold ml-1">{{ $errors->first('password') }}</p>
                @endif
</div>

            {{-- INGAT SAYA & LUPA PASSWORD --}}
            <div class="flex items-center justify-between text-sm px-1 pt-1">
                

                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}" class="text-jethree-600 hover:text-jethree-navy font-bold transition">
                        Lupa password?
</a>
                @endif
</div>

            {{-- TOMBOL SUBMIT & KEMBALI --}}
            <div class="pt-2 space-y-2.5">
                <button type="submit" class="btn-glow w-full py-3.5 rounded-xl bg-gradient-to-r from-jethree-600 to-jethree-700 text-white font-black tracking-widest hover:from-jethree-700 hover:to-jethree-800 transition transform hover:-translate-y-0.5 uppercase text-sm">
                    Masuk Aplikasi
                </button>

                <a href="/" class="flex justify-center items-center gap-2 w-full py-3 rounded-xl text-center border-2 border-slate-100 bg-white text-slate-500 font-bold tracking-wide hover:bg-slate-50 hover:text-jethree-navy hover:border-slate-200 transition text-sm">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                    Kembali ke Beranda
                </a>
            </div>

</form>
</div>

    {{-- Script Lihat Password --}}
    <script>
        function togglePassword() {
            const input = document.getElementById('password');
            const showIcon = document.getElementById('eyeIconShow');
            const hideIcon = document.getElementById('eyeIconHide');
            const isHidden = input.type === 'password';
            input.type = isHidden ? 'text' : 'password';
            showIcon?.classList.toggle('hidden', isHidden);
            hideIcon?.classList.toggle('hidden', !isHidden);
        }
    </script>

</body>
</html>
