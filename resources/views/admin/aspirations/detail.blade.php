<x-layouts.app :title="__('Detail Aspirasi')">
    <div class="flex h-full w-full flex-1 flex-col gap-6">
        @include('partials.head')
        <x-alert />

        {{-- HEADER --}}
        <div
            class="rounded-3xl p-8 text-white"
            style="background:#CE9CFD; box-shadow:0 14px 36px rgba(206,156,253,.45);">

            <div class="flex flex-col md:flex-row md:items-center justify-between gap-6">
                <div class="flex items-center gap-4">
                    <div class="rounded-2xl bg-white/25 p-3 backdrop-blur">
                        <svg class="size-7 text-white" fill="none" viewBox="0 0 24 24"
                             stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="M7 8h10M7 12h6m-6 4h10M5 20h14a2 2 0 002-2V6a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                    </div>

                    <div>
                        <h1 class="text-3xl font-bold tracking-tight">
                            Detail Aspirasi
                        </h1>
                        <p class="text-sm opacity-90 mt-1">
                            Informasi lengkap pengaduan dari siswa
                        </p>
                    </div>
                </div>

                <div class="flex gap-3">
                    <a href="{{ route('admin.aspirations.index') }}"
                       class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl
                              bg-white/20 hover:bg-white/30 backdrop-blur
                              border border-white/30 text-white text-sm font-semibold transition">
                        ← Kembali
                    </a>

                    <a href="{{ route('admin.aspirations.edit', $aspiration) }}"
                       class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl
                              bg-white text-purple-700 hover:bg-purple-50
                              text-sm font-bold shadow transition active:scale-95">
                        Tanggapi
                    </a>
                </div>
            </div>
        </div>

        {{-- CONTENT --}}
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            {{-- MAIN --}}
            <div class="lg:col-span-2 space-y-6">
                <div class="rounded-3xl bg-white border border-gray-100 shadow-sm">
                    <div class="p-8">

                        {{-- META --}}
                        <div class="flex items-center justify-between mb-8">
                            <div class="flex items-center gap-3">
                                <span
                                    class="px-4 py-1.5 text-xs font-black uppercase rounded-full
                                           bg-purple-50 text-purple-700 border border-purple-100">
                                    {{ $aspiration->complaint->category->name }}
                                </span>
                                <span class="text-sm text-neutral-400">
                                    {{ $aspiration->complaint->created_at->format('d M Y, H:i') }}
                                </span>
                            </div>

                            @php
                                $statusMap = [
                                    1 => ['Pending', 'amber'],
                                    2 => ['Proses', 'blue'],
                                    3 => ['Selesai', 'emerald'],
                                ];
                                [$label, $color] = $statusMap[$aspiration->status];
                            @endphp

                            <span
                                class="flex items-center gap-2 px-4 py-1.5 rounded-full
                                       text-xs font-black uppercase
                                       bg-{{ $color }}-50 text-{{ $color }}-700
                                       border border-{{ $color }}-100">
                                <span class="size-2 rounded-full bg-{{ $color }}-500"></span>
                                {{ $label }}
                            </span>
                        </div>

                        {{-- ISI LAPORAN --}}
                        <div class="space-y-8">
                            <div>
                                <h3 class="text-[11px] font-black text-neutral-400 uppercase mb-3 tracking-widest">
                                    Isi Laporan
                                </h3>
                                <div
                                    class="p-6 rounded-2xl bg-neutral-50 border border-neutral-100">
                                    <p class="text-neutral-700 leading-relaxed whitespace-pre-line">
                                        {{ $aspiration->complaint->description }}
                                    </p>
                                </div>
                            </div>

                            {{-- INFO --}}
                            <div
                                class="grid md:grid-cols-2 gap-6 p-6 rounded-2xl
                                       bg-neutral-50 border border-neutral-100">
                                <div>
                                    <p class="text-[10px] uppercase font-black text-neutral-400">
                                        Lokasi Kejadian
                                    </p>
                                    <p class="font-bold text-neutral-800">
                                        {{ $aspiration->complaint->location }}
                                    </p>
                                </div>
                                <div>
                                    <p class="text-[10px] uppercase font-black text-neutral-400">
                                        Waktu Laporan
                                    </p>
                                    <p class="font-bold text-neutral-800">
                                        {{ $aspiration->complaint->created_at->isoFormat('dddd, D MMMM Y (HH:mm)') }}
                                    </p>
                                </div>
                            </div>

                            {{-- LAMPIRAN --}}
                            @if($aspiration->complaint->image)
                                <div>
                                    <h3 class="text-[11px] font-black text-neutral-400 uppercase mb-4 tracking-widest">
                                        Lampiran Bukti
                                    </h3>
                                    <img
                                        src="{{ asset('storage/' . $aspiration->complaint->image) }}"
                                        class="rounded-2xl border border-neutral-200 max-w-2xl
                                               cursor-pointer hover:scale-[1.03] transition"
                                        onclick="window.open(this.src)">
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            {{-- SIDEBAR --}}
            <div class="space-y-6">
                {{-- PROFIL --}}
                <div class="rounded-3xl bg-white border border-gray-100 p-8 text-center">
                    <div
                        class="size-20 mx-auto rounded-2xl bg-[#CE9CFD]
                               text-white flex items-center justify-center
                               text-3xl font-black shadow mb-4">
                        {{ substr($aspiration->complaint->student->user->name, 0, 1) }}
                    </div>
                    <h4 class="font-bold text-lg text-neutral-800">
                        {{ $aspiration->complaint->student->user->name }}
                    </h4>
                    <p class="text-xs text-neutral-400">
                        NISN: {{ $aspiration->complaint->student->nisn }}
                    </p>
                </div>

                {{-- FEEDBACK --}}
                <div class="rounded-3xl bg-white border border-gray-100 p-8">
                    <h3 class="text-[11px] font-black text-neutral-400 uppercase mb-4 tracking-widest">
                        Tanggapan Petugas
                    </h3>

                    @if($aspiration->feedback)
                        <div
                            class="p-5 bg-purple-50 border border-purple-100
                                   rounded-2xl italic text-neutral-700">
                            “{{ $aspiration->feedback }}”
                        </div>
                    @else
                        <p class="text-sm text-neutral-400 text-center">
                            Belum ada tanggapan
                        </p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-layouts.app>
