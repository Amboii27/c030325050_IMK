@if (session('success') || session('error') || $errors->any())
    <div x-data="{ show: true }" x-show="show" class="mb-6 space-y-3">
        @if (session('success'))
            <div class="flex items-center justify-between gap-3 p-4 rounded-xl border border-emerald-200 bg-emerald-50 text-emerald-900 text-sm">
                <div class="flex items-center gap-2 font-semibold">
                    <span class="material-symbols-outlined text-emerald-700">check_circle</span>
                    <span>{{ session('success') }}</span>
                </div>
                <button type="button" @click="show = false" class="text-emerald-700"><span class="material-symbols-outlined text-[18px]">close</span></button>
            </div>
        @endif
        @if (session('error'))
            <div class="flex items-center justify-between gap-3 p-4 rounded-xl border border-rose-200 bg-rose-50 text-rose-900 text-sm">
                <div class="flex items-center gap-2 font-semibold">
                    <span class="material-symbols-outlined text-rose-700">error</span>
                    <span>{{ session('error') }}</span>
                </div>
                <button type="button" @click="show = false" class="text-rose-700"><span class="material-symbols-outlined text-[18px]">close</span></button>
            </div>
        @endif
        @if ($errors->any())
            <div class="p-4 rounded-xl border border-rose-200 bg-rose-50 text-rose-900 text-sm">
                <div class="font-bold mb-1">Periksa kembali input Anda:</div>
                <ul class="list-disc list-inside space-y-0.5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
    </div>
@endif
