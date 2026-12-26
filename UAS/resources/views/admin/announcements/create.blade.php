@extends('layouts.admin')

@section('title', 'Tambah Pengumuman — Panel Admin')
@section('page_title', 'Tambah Pengumuman')

@section('content')
    <section class="bg-white border border-slate-200 rounded-xl p-5 sm:p-6 shadow-sm max-w-4xl">
        <form action="{{ route('admin.announcements.store') }}" method="POST">
            @csrf
            @include('admin.announcements._form')
            <div class="mt-6 flex gap-3">
                <button type="submit" class="px-5 py-2.5 rounded-lg bg-navy text-white text-sm font-bold hover:bg-tertiary transition">Simpan Pengumuman</button>
                <a href="{{ route('admin.announcements.index') }}" class="px-4 py-2.5 rounded-lg border border-slate-300 bg-white text-navy text-sm font-bold hover:bg-slate-50">Batal</a>
            </div>
        </form>
    </section>
@endsection
