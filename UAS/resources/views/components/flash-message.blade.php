@if (session('success') || session('error') || $errors->any())
    <div x-data="{ show: true }" x-show="show" x-transition class="mb-6">
        @if (session('success'))
            <div class="flex items-start justify-between gap-3 p-4 rounded-xl border border-emerald-200 bg-emerald-50 text-emerald-900 text-sm" role="status">
                <div class="flex items-center gap-2.5">
                    <span class="material-symbols-outlined text-emerald-700 shrink-0" aria-hidden="true">check_circle</span>
                    <span class="font-semibold">{{ session('success') }}</span>
                </div>
                <button type="button" @click="show = false" class="text-emerald-700 hover:text-emerald-900" aria-label="Tutup pesan">
                    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">close</span>
                </button>
            </div>
        @endif

        @if (session('error'))
            <div class="flex items-start justify-between gap-3 p-4 rounded-xl border border-rose-200 bg-rose-50 text-rose-900 text-sm" role="alert">
                <div class="flex items-center gap-2.5">
                    <span class="material-symbols-outlined text-rose-700 shrink-0" aria-hidden="true">error</span>
                    <span class="font-semibold">{{ session('error') }}</span>
                </div>
                <button type="button" @click="show = false" class="text-rose-700 hover:text-rose-900" aria-label="Tutup pesan">
                    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">close</span>
                </button>
            </div>
        @endif

        @if ($errors->any())
            <div class="flex items-start justify-between gap-3 p-4 rounded-xl border border-rose-200 bg-rose-50 text-rose-900 text-sm" role="alert">
                <div class="flex items-start gap-2.5">
                    <span class="material-symbols-outlined text-rose-700 shrink-0 mt-0.5" aria-hidden="true">warning</span>
                    <div>
                        <div class="font-bold mb-1">Periksa kembali input berikut:</div>
                        <ul class="list-disc list-inside space-y-0.5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
                <button type="button" @click="show = false" class="text-rose-700 hover:text-rose-900" aria-label="Tutup pesan">
                    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">close</span>
                </button>
            </div>
        @endif
    </div>
@endif
