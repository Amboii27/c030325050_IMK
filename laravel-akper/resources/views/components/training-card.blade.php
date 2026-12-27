@props(['training'])

@php
    $nextSchedule = $training->relationLoaded('schedules')
        ? $training->schedules->sortBy('start_date')->first()
        : null;
@endphp

<article class="bg-white border border-slate-200 rounded-xl shadow-sm overflow-hidden flex flex-col transition hover:border-teal-accent hover:shadow-md hover:-translate-y-0.5">
    <div class="relative aspect-[16/10] bg-slate-100 overflow-hidden flex items-center justify-center">
        @if ($training->image_url)
            <img src="{{ $training->image_url }}" alt="{{ $training->title }}" class="w-full h-full object-cover" loading="lazy" onerror="this.style.display='none'; this.nextElementSibling.classList.remove('hidden'); this.nextElementSibling.classList.add('flex');"><div class="hidden flex-col items-center justify-center text-slate-400"><span class="material-symbols-outlined text-[40px]" aria-hidden="true">medical_services</span><span class="text-xs mt-1">Poster belum tersedia</span></div>
        @else
            <div class="flex flex-col items-center justify-center text-slate-400">
                <span class="material-symbols-outlined text-[40px]" aria-hidden="true">medical_services</span>
                <span class="text-xs mt-1">Poster belum tersedia</span>
            </div>
        @endif
        <div class="absolute top-3 left-3 flex flex-wrap gap-1.5">
            <x-status-badge :status="$nextSchedule ? $nextSchedule->effective_status : $training->status" />
        </div>
    </div>

    <div class="p-5 flex flex-col gap-3 flex-1">
        <div class="flex flex-wrap items-center gap-1.5">
            <span class="inline-flex items-center px-2.5 py-1 rounded-md bg-teal-soft text-teal-dark text-xs font-bold">{{ $training->category }}</span>
            @if ($nextSchedule)
                <span class="inline-flex items-center px-2.5 py-1 rounded-md bg-navy-soft text-navy text-xs font-bold">{{ $nextSchedule->wave_label }}</span>
            @endif
        </div>
        <h3 class="font-heading text-[17px] font-bold text-navy leading-snug">
            <a href="{{ route('trainings.show', $training->slug) }}" class="hover:text-teal transition">{{ $training->title }}</a>
        </h3>
        <p class="text-sm text-slate-600 leading-relaxed">{{ $training->summary }}</p>

        <ul class="space-y-1.5 text-[13px] text-slate-600 mt-1">
            <li class="flex items-center gap-2"><span class="material-symbols-outlined text-teal text-[17px] shrink-0">calendar_today</span><span>{{ $training->date_label }}</span></li>
            @if ($nextSchedule && $nextSchedule->registration_period_label)
                <li class="flex items-center gap-2"><span class="material-symbols-outlined text-teal text-[17px] shrink-0">event_available</span><span class="truncate">Daftar: {{ $nextSchedule->registration_period_label }}</span></li>
            @endif
            <li class="flex items-center gap-2"><span class="material-symbols-outlined text-teal text-[17px] shrink-0">location_on</span><span class="truncate">{{ $training->location }}</span></li>
            @if ($training->certification_name)
                <li class="flex items-center gap-2"><span class="material-symbols-outlined text-teal text-[17px] shrink-0">workspace_premium</span><span class="truncate">{{ $training->certification_name }}</span></li>
            @endif
        </ul>
    </div>

    <div class="mt-auto px-5 py-3.5 border-t border-slate-100 bg-surface-low flex items-center justify-between gap-3">
        <span class="font-mono text-xs font-medium text-slate-600">Kuota: {{ $training->quota ?? '-' }}</span>
        <a href="{{ route('trainings.show', $training->slug) }}" class="inline-flex items-center justify-center px-3.5 py-1.5 rounded-lg bg-navy text-white text-xs font-bold hover:bg-tertiary transition">Lihat Detail</a>
    </div>
</article>
