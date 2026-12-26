@extends('layouts.admin')
@section('title', 'Tambah Pelatihan')
@section('page_title', 'Tambah Data Pelatihan')
@section('content')
    <section class="bg-white border border-slate-200 rounded-xl p-6 shadow-sm max-w-4xl">
        <form action="{{ route('admin.trainings.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @include('admin.trainings._form')
            <div class="mt-6 flex gap-3">
                <button type="submit" class="px-5 py-2.5 rounded-lg bg-navy text-white text-sm font-bold hover:bg-tertiary">Simpan</button>
                <a href="{{ route('admin.trainings.index') }}" class="px-4 py-2.5 rounded-lg border border-slate-300 bg-white text-navy text-sm font-bold">Batal</a>
            </div>
        </form>
    </section>
@endsection
