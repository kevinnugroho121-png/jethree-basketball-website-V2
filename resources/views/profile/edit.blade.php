<x-app-layout>
    <div class="py-0">
        <div class="w-full space-y-3">

            {{-- Header Bar Ringkas --}}
            <div class="bg-white shadow-sm rounded-xl px-4 py-2.5 border border-gray-100 flex items-center justify-between gap-2">
                <span class="text-sm font-bold text-gray-800">Pengaturan Akun</span>
                <a href="{{ route('dashboard') }}" class="h-8 px-3 bg-gray-700 text-white rounded-lg text-xs font-semibold hover:bg-gray-800 transition shadow-sm inline-flex items-center whitespace-nowrap">
                    &laquo; Kembali ke Dashboard
</a>
</div>

            {{-- GRID UTAMA: INFO PROFIL (KIRI) & PASSWORD (KANAN) --}}
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-3">

                {{-- KOLOM 1: INFORMASI PROFIL --}}
                <div class="bg-white shadow-md rounded-xl overflow-hidden border border-gray-100">
                    <div class="px-4 py-2.5 bg-blue-50/70 border-b border-blue-100">
                        <h3 class="text-sm font-bold text-blue-900">Informasi Profil</h3>
                        <p class="text-[11px] text-blue-700/80">Perbarui nama tampilan dan alamat email akun Anda.</p>
</div>
                    <div class="p-4">
                        @include('profile.partials.update-profile-information-form')
</div>
</div>

                {{-- KOLOM 2: GANTI PASSWORD --}}
                <div class="bg-white shadow-md rounded-xl overflow-hidden border border-gray-100">
                    <div class="px-4 py-2.5 bg-amber-50/70 border-b border-amber-100">
                        <h3 class="text-sm font-bold text-amber-900">Ganti Password</h3>
                        <p class="text-[11px] text-amber-700/80">Gunakan kombinasi password yang kuat dan aman.</p>
</div>
                    <div class="p-4">
                        @include('profile.partials.update-password-form')
</div>
</div>

</div>

            {{-- ZONA BAHAYA: HAPUS AKUN (SEJAJAR 1 BARIS) --}}
            <div class="px-4 py-3 bg-red-50 shadow-sm rounded-xl border border-red-200 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div>
                    <h3 class="text-sm font-bold text-red-700">Danger Zone (Area Berbahaya)</h3>
                    <p class="text-xs text-red-600 mt-0.5">
                        Menghapus akun bersifat permanen. Semua data yang terkait dengan akun ini akan hilang selamanya.
</p>
</div>
                <div class="shrink-0">
                    @include('profile.partials.delete-user-form')
</div>
</div>

</div>
</div>
</x-app-layout>