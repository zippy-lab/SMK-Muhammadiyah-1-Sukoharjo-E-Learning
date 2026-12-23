<x-layouts.app>
    <x-slot:header>
        Dashboard
    </x-slot:header>

    <div class="rounded-xl bg-white p-6 border border-slate-200 shadow-xs">
        <h3 class="text-xl font-bold text-slate-900">Selamat Datang, {{ $user->name }}</h3>
        <p class="text-sm text-slate-600 mt-1">
            Anda berhasil masuk ke sistem SMK Mutuharjo Learning.
        </p>
    </div>
</x-layouts.app>

