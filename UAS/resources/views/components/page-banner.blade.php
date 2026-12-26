@props(['title', 'subtitle' => null, 'breadcrumbs' => []])

<section class="bg-gradient-to-br from-navy to-tertiary text-white py-10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        @if (count($breadcrumbs))
            <nav class="flex flex-wrap items-center gap-1.5 text-[13px] text-white/80 mb-3" aria-label="Breadcrumb">
                @foreach ($breadcrumbs as $crumb)
                    @if (! $loop->last && isset($crumb['url']))
                        <a href="{{ $crumb['url'] }}" class="font-semibold hover:text-white hover:underline">{{ $crumb['label'] }}</a>
                        <span aria-hidden="true">/</span>
                    @else
                        <span class="font-bold text-white">{{ $crumb['label'] }}</span>
                    @endif
                @endforeach
            </nav>
        @endif

        @isset($meta)
            <div class="flex flex-wrap items-center gap-2 mb-3">
                {{ $meta }}
            </div>
        @endisset

        <h1 class="font-heading text-2xl sm:text-4xl font-bold tracking-tight text-white">{{ $title }}</h1>

        @if ($subtitle)
            <p class="mt-2 text-sm sm:text-base text-white/85 max-w-2xl leading-relaxed">{{ $subtitle }}</p>
        @endif
    </div>
</section>
