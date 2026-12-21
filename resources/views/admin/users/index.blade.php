@extends('layouts.admin')

@section('title', 'Kelola Admin')
@section('header', 'Kelola Akun Admin / Guru')
@section('subheader', 'Tambahkan akun guru atau peneliti lain untuk bersama-sama mengelola game & data')

@section('content')
<div class="grid gap-6 lg:grid-cols-12">
    {{-- Add Admin Form --}}
    <div class="lg:col-span-4">
        <div class="rounded-2xl bg-white p-5 sm:p-6 shadow-sm border border-slate-200">
            <h2 class="font-display text-lg font-bold text-slate-900 mb-4 flex items-center gap-2">
                <i class="ph-duotone ph-user-plus text-2xl text-emerald-600"></i>
                Tambah Admin Baru
            </h2>
            <form action="{{ route('admin.users.store') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-extrabold uppercase text-slate-600 mb-1">Nama Lengkap</label>
                    <input type="text" name="name" value="{{ old('name') }}" required placeholder="Contoh: Bu Siti Rahma"
                        class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm font-bold outline-none focus:border-emerald-500">
                </div>
                <div>
                    <label class="block text-xs font-extrabold uppercase text-slate-600 mb-1">Email Login</label>
                    <input type="email" name="email" value="{{ old('email') }}" required placeholder="guru@sekolah.sch.id"
                        class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm font-semibold outline-none focus:border-emerald-500">
                </div>
                <div>
                    <label class="block text-xs font-extrabold uppercase text-slate-600 mb-1">Password</label>
                    <input type="password" name="password" required minlength="6" placeholder="Minimal 6 karakter"
                        class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm font-semibold outline-none focus:border-emerald-500">
                </div>
                <div>
                    <label class="block text-xs font-extrabold uppercase text-slate-600 mb-1">Ulangi Password</label>
                    <input type="password" name="password_confirmation" required minlength="6" placeholder="Ketik ulang password"
                        class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm font-semibold outline-none focus:border-emerald-500">
                </div>
                <button type="submit"
                    class="w-full inline-flex items-center justify-center gap-2 rounded-xl bg-emerald-600 px-4 py-2.5 text-sm font-extrabold text-white shadow hover:bg-emerald-700 transition cursor-pointer">
                    <i class="ph-bold ph-plus"></i> Tambah Akun Admin
                </button>
            </form>
        </div>
    </div>

    {{-- Admin List --}}
    <div class="lg:col-span-8 space-y-3">
        {{-- Mobile Cards --}}
        <div class="grid gap-3 md:hidden">
            @foreach($admins as $admin)
                <div class="rounded-2xl bg-white p-4 shadow-sm border border-slate-200 space-y-3">
                    <div class="flex items-start justify-between gap-2">
                        <div class="min-w-0">
                            <div class="font-bold text-slate-900 flex flex-wrap items-center gap-1.5">
                                <span class="truncate">{{ $admin->name }}</span>
                                @if($admin->id === auth()->id())
                                    <span class="rounded-full bg-emerald-100 px-2 py-0.5 text-[10px] font-extrabold text-emerald-700">Akun Anda</span>
                                @endif
                            </div>
                            <div class="text-xs font-semibold text-slate-500 truncate">{{ $admin->email }}</div>
                            <div class="text-[11px] font-semibold text-slate-400 mt-0.5">Dibuat: {{ $admin->created_at?->format('d M Y') }}</div>
                        </div>
                        @if($admin->id !== auth()->id() && ($totalAdmins ?? $admins->count()) > 1)
                            <form action="{{ route('admin.users.destroy', $admin) }}" method="POST"
                                onsubmit="return confirm('Hapus akun admin {{ $admin->name }}?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="rounded-lg bg-rose-100 px-2.5 py-2 text-xs font-extrabold text-rose-700">
                                    <i class="ph-bold ph-trash"></i>
                                </button>
                            </form>
                        @endif
                    </div>

                    <form action="{{ route('admin.users.password', $admin) }}" method="POST" class="flex gap-2">
                        @csrf @method('PATCH')
                        <input type="password" name="new_password" required minlength="6" placeholder="Password baru..."
                            class="flex-1 min-w-0 rounded-xl border border-slate-300 px-3 py-2 text-xs font-semibold">
                        <button type="submit" class="shrink-0 rounded-xl bg-amber-100 px-3 py-2 text-xs font-extrabold text-amber-800">
                            Ganti Password
                        </button>
                    </form>
                </div>
            @endforeach
        </div>

        {{-- Desktop Table --}}
        <div class="hidden md:block rounded-2xl bg-white shadow-sm border border-slate-200 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-slate-50 text-xs font-extrabold uppercase text-slate-500">
                        <tr>
                            <th class="px-5 py-3">Nama &amp; Email</th>
                            <th class="px-4 py-3">Terdaftar</th>
                            <th class="px-4 py-3">Ubah Password</th>
                            <th class="px-4 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 font-semibold">
                        @foreach($admins as $admin)
                            <tr class="hover:bg-slate-50">
                                <td class="px-5 py-3.5">
                                    <div class="font-bold text-slate-900 flex items-center gap-2">
                                        <span>{{ $admin->name }}</span>
                                        @if($admin->id === auth()->id())
                                            <span class="rounded-full bg-emerald-100 px-2 py-0.5 text-[10px] font-extrabold text-emerald-700">Anda</span>
                                        @endif
                                    </div>
                                    <div class="text-xs text-slate-500">{{ $admin->email }}</div>
                                </td>
                                <td class="px-4 py-3.5 text-xs text-slate-500 whitespace-nowrap">
                                    {{ $admin->created_at?->format('d M Y') }}
                                </td>
                                <td class="px-4 py-3.5">
                                    <form action="{{ route('admin.users.password', $admin) }}" method="POST" class="flex items-center gap-2">
                                        @csrf @method('PATCH')
                                        <input type="password" name="new_password" required minlength="6" placeholder="Password baru"
                                            class="w-36 rounded-lg border border-slate-300 px-2.5 py-1.5 text-xs font-semibold outline-none focus:border-amber-500">
                                        <button type="submit" class="rounded-lg bg-amber-100 px-2.5 py-1.5 text-xs font-extrabold text-amber-800 hover:bg-amber-200 cursor-pointer whitespace-nowrap">
                                            Simpan
                                        </button>
                                    </form>
                                </td>
                                <td class="px-4 py-3.5 text-right whitespace-nowrap">
                                    @if($admin->id !== auth()->id() && ($totalAdmins ?? $admins->count()) > 1)
                                        <form action="{{ route('admin.users.destroy', $admin) }}" method="POST" class="inline"
                                            onsubmit="return confirm('Hapus akun admin {{ $admin->name }}?')">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="inline-flex items-center gap-1 rounded-lg bg-rose-100 px-3 py-1.5 text-xs font-extrabold text-rose-700 hover:bg-rose-200 cursor-pointer">
                                                <i class="ph-bold ph-trash"></i> Hapus
                                            </button>
                                        </form>
                                    @else
                                        <span class="text-xs font-bold text-slate-300">-</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div>{{ $admins->links() }}</div>
    </div>
</div>
@endsection
