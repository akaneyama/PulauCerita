@extends('layouts.admin')

@section('title', 'Tambah Stage')
@section('header', 'Tambah Stage Baru')
@section('subheader', 'Tambahkan pos petualangan baru ke Peta Pulau Cerita')

@section('content')
<div class="mx-auto max-w-4xl rounded-2xl bg-white p-6 shadow-sm border border-slate-200">
    <form action="{{ route('admin.stages.store') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
        @csrf
        @include('admin.stages._form')
        <div class="flex items-center justify-end gap-3 border-t border-slate-100 pt-5">
            <a href="{{ route('admin.stages.index') }}" class="rounded-xl bg-slate-100 px-5 py-2.5 text-sm font-extrabold text-slate-700 hover:bg-slate-200">Batal</a>
            <button type="submit" class="rounded-xl bg-emerald-600 px-6 py-2.5 text-sm font-extrabold text-white shadow hover:bg-emerald-700 cursor-pointer">Simpan Stage</button>
        </div>
    </form>
</div>
@endsection
