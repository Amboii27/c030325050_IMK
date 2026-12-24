@props(['training'])

<article class="bg-white border border-slate-200 rounded-xl shadow-sm overflow-hidden flex flex-col transition hover:border-teal-accent hover:shadow-md hover:-translate-y-0.5">
    <div class="relative aspect-[16/10] bg-slate-100 overflow-hidden">
        <img
            src="{{ asset($training['image'] ?? 'images/training-btcls.jpg') }}"
            alt="{{ $training['title'] }}"
            class="w-full h-full object-cover"
            loading="lazy"
        >
        <div class="absolute top-3 left-3 flex flex-wrap gap-1.5">
            <x-status-badge :status="$training['status']" />
        </div>
    </div>

    <div class="p-5 flex flex-col gap-3 flex-1">
        <div>
            <span class="inline-flex items-center px-2.5 py-1 rounded-md bg-teal-soft text-teal-dark text-xs font-bold">
                {{ $training['category'] }}
            </span>
        </div>

        <h3 class="font-heading text-[17px] font-bold text-navy leading-snug">
            <a href="{{ route('trainings.show', $training['slug']) }}" class="hover:text-teal transition">
                {{ $training['title'] }}
            </a>
        </h3>

        <p class="text-sm text-slate-600 leading-relaxed">
            {{ $training['summary'] }}
        </p>

        <ul class="space-y-1.5 text-[13px] text-slate-600 mt-1">
            <li class="flex items-center gap-2">
                <span class="material-symbols-outlined text-teal text-[17px] shrink-0" aria-hidden="true">calendar_today</span>
                <span>{{ $training['date_label'] ?? $training['start_date'] }}</span>
            </li>
            <li class="flex items-center gap-2">
                <span class="material-symbols-outlined text-teal text-[17px] shrink-0" aria-hidden="true">location_on</span>
                <span class="truncate">{{ $training['delivery_mode'] }} · {{ $training['location'] }}</span>
            </li>
            <li class="flex items-center gap-2">
                <span class="material-symbols-outlined text-teal text-[17px] shrink-0" aria-hidden="true">payments</span>
                <span class="font-mono tabular-nums">{{ $training['fee_label'] ?? 'Gratis' }}</span>
            </li>
        </ul>
    </div>

    <div class="mt-auto px-5 py-3.5 border-t border-slate-100 bg-surface-low flex items-center justify-between gap-3">
        <span class="font-mono text-xs font-medium text-slate-600 tabular-nums">
            {{ $training['registered'] ?? 0 }} / {{ $training['quota'] ?? 0 }} Peserta
        </span>
        <a href="{{ route('trainings.show', $training['slug']) }}" class="inline-flex items-center justify-center px-3 py-1.5 rounded-lg bg-navy text-white text-xs font-bold hover:bg-tertiary transition whitespace-nowrap">
            Lihat Detail
        </a>
    </div>
</article>
