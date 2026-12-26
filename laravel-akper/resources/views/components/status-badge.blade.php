@props(['status' => 'draft'])

@php
    $map = [
        'buka' => ['label' => 'Pendaftaran Dibuka', 'classes' => 'bg-emerald-100 text-emerald-800 border-emerald-200', 'dot' => true],
        'segera' => ['label' => 'Segera Dibuka', 'classes' => 'bg-navy-soft text-navy border-blue-200', 'dot' => true],
        'tutup' => ['label' => 'Pendaftaran Ditutup', 'classes' => 'bg-amber-100 text-amber-800 border-amber-200', 'dot' => false],
        'selesai' => ['label' => 'Selesai', 'classes' => 'bg-slate-100 text-slate-600 border-slate-300', 'dot' => false],
        'draft' => ['label' => 'Draft', 'classes' => 'bg-rose-100 text-rose-800 border-rose-200', 'dot' => false],
        'terdaftar' => ['label' => 'Terdaftar', 'classes' => 'bg-navy-soft text-navy border-blue-200', 'dot' => false],
        'diterima' => ['label' => 'Diterima', 'classes' => 'bg-teal-soft text-teal-dark border-teal-200', 'dot' => true],
        'batal' => ['label' => 'Batal', 'classes' => 'bg-rose-100 text-rose-800 border-rose-200', 'dot' => false],
        'lulus' => ['label' => 'Lulus Sertifikasi', 'classes' => 'bg-emerald-100 text-emerald-800 border-emerald-200', 'dot' => true],
        'proses' => ['label' => 'Dalam Proses', 'classes' => 'bg-amber-100 text-amber-800 border-amber-200', 'dot' => false],
        'belum' => ['label' => 'Belum Dievaluasi', 'classes' => 'bg-slate-100 text-slate-600 border-slate-300', 'dot' => false],
        'tidak_lulus' => ['label' => 'Belum Lulus', 'classes' => 'bg-rose-100 text-rose-800 border-rose-200', 'dot' => false],
    ];
    $meta = $map[$status] ?? ['label' => ucfirst($status), 'classes' => 'bg-slate-100 text-slate-700 border-slate-200', 'dot' => false];
@endphp

<span {{ $attributes->merge(['class' => "inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-bold leading-none border whitespace-nowrap {$meta['classes']}"]) }}>
    @if ($meta['dot'])
        <span class="w-1.5 h-1.5 rounded-full bg-current" aria-hidden="true"></span>
    @endif
    {{ $meta['label'] }}
</span>
