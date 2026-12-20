@extends('layouts.admin')

@section('title', 'Tambah Soal')
@section('header', 'Tambah Soal Baru')
@section('subheader', 'Lengkapi pertanyaan pilihan ganda A–D beserta media pendukung bila diperlukan')

@section('content')
<div class="mx-auto max-w-4xl rounded-2xl bg-white p-6 shadow-sm border border-slate-200">
    <form action="{{ route('admin.questions.store') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
        @csrf
        @include('admin.questions._form')
        <div class="flex items-center justify-end gap-3 border-t border-slate-100 pt-5">
            <a href="{{ route('admin.questions.index') }}" class="rounded-xl bg-slate-100 px-5 py-2.5 text-sm font-extrabold text-slate-700 hover:bg-slate-200">Batal</a>
            <button type="submit" class="rounded-xl bg-emerald-600 px-6 py-2.5 text-sm font-extrabold text-white shadow hover:bg-emerald-700 cursor-pointer">Simpan Soal</button>
        </div>
    </form>
</div>
@endsection
