@extends('layouts.admin')
@section('title', 'Edit Jadwal')
@section('page_title', 'Edit Jadwal Pelatihan')
@section('content')
    <section class="bg-white border border-slate-200 rounded-xl p-6 shadow-sm max-w-4xl">
        <form action="{{ route('admin.schedules.update', $schedule) }}" method="POST">
            @csrf
            @method('PUT')
            @include('admin.schedules._form')
            <div class="mt-6 flex gap-3">
                <button type="submit" class="px-5 py-2.5 rounded-lg bg-navy text-white text-sm font-bold hover:bg-tertiary">Perbarui Jadwal</button>
                <a href="{{ route('admin.schedules.index') }}" class="px-4 py-2.5 rounded-lg border border-slate-300 bg-white text-navy text-sm font-bold">Kembali</a>
            </div>
        </form>
    </section>
@endsection
