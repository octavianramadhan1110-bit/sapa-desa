@props([
    'villageName' => 'Desa Cendana Asri',
    'address' => '',
    'emergencyPhone' => '',
])

<footer class="mt-16 bg-[var(--ink)] py-10 text-sm text-white">
    <div class="mx-auto max-w-[1200px] px-5">
        <div class="grid gap-8 md:grid-cols-3">
            <div>
                <b class="text-[20px] font-extrabold tracking-[-0.03em] text-white">sapadesa.</b>
                <p class="mt-2 text-white/75">{{ $villageName }} (data simulasi)</p>
                @if ($address)
                    <p class="mt-1.5 text-white/65">{{ $address }}</p>
                @endif
            </div>

            <div>
                <p class="font-semibold text-white">Navigasi</p>
                <ul class="mt-2.5 space-y-1.5 text-white/75">
                    <li><a href="{{ route('posts.index') }}" class="hover:text-[var(--gold)] hover:underline">Info Bansos & Agenda</a></li>
                    <li><a href="{{ route('letters.index') }}" class="hover:text-[var(--gold)] hover:underline">Layanan Surat</a></li>
                    <li><a href="{{ route('complaints.index') }}" class="hover:text-[var(--gold)] hover:underline">Aduan Warga</a></li>
                    <li><a href="{{ route('ambulance.index') }}" class="hover:text-[var(--gold)] hover:underline">Ambulans Desa</a></li>
                </ul>
            </div>

            <div>
                <p class="font-semibold text-white">Posko Darurat</p>
                @if ($emergencyPhone)
                    <p class="mt-2 text-base font-bold text-[var(--gold)]">{{ $emergencyPhone }}</p>
                @endif
                <p class="mt-1.5 text-white/65">Data simulasi, bukan situs resmi desa.</p>
            </div>
        </div>
    </div>
</footer>
