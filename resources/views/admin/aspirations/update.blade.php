<x-layouts.app :title="__('Tanggapi Aspirasi')">
    <div class="flex h-full w-full flex-1 flex-col gap-6">
        @include('partials.head')
        <x-alert />

        {{-- HEADER --}}
        <div class="rounded-3xl p-8 text-white"
             style="background:#CE9CFD; box-shadow:0 14px 36px rgba(206,156,253,.45);">

            <div class="flex flex-col md:flex-row md:items-center justify-between gap-6">
                <div class="flex items-center gap-4">
                    <div class="rounded-2xl bg-white/25 p-3 backdrop-blur">
                        <svg class="size-7 text-white" fill="none" viewBox="0 0 24 24"
                             stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5
                                     m-1.414-9.414a2 2 0 112.828 2.828
                                     L11.828 15H9v-2.828l8.586-8.586z"/>
                        </svg>
                    </div>

                    <div>
                        <h1 class="text-3xl font-bold tracking-tight">
                            Tanggapi Aspirasi
                        </h1>
                        <p class="text-sm opacity-90 mt-1">
                            Berikan tanggapan dan update status laporan siswa
                        </p>
                    </div>
                </div>

                <a href="{{ route('admin.aspirations.show', $aspiration) }}"
                   class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl
                          bg-white/20 hover:bg-white/30 backdrop-blur
                          border border-white/30 text-white text-sm font-semibold transition">
                    ← Lihat Detail
                </a>
            </div>
        </div>

        {{-- FORM --}}
        <form action="{{ route('admin.aspirations.update', $aspiration) }}"
              method="POST"
              class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            @csrf
            @method('PUT')

            {{-- LEFT : RINGKASAN --}}
            <div class="lg:col-span-2 space-y-6">
                <div class="rounded-3xl bg-white border border-gray-100 shadow-sm p-8">
                    <h3 class="text-[11px] font-black text-neutral-400 uppercase tracking-widest mb-6">
                        Ringkasan Laporan
                    </h3>

                    <div class="space-y-5">
                        <div>
                            <p class="text-[10px] uppercase font-black text-neutral-400">Kategori</p>
                            <p class="font-bold text-neutral-800">
                                {{ $aspiration->complaint->category->name }}
                            </p>
                        </div>

                        <div>
                            <p class="text-[10px] uppercase font-black text-neutral-400">Lokasi</p>
                            <p class="font-bold text-neutral-800">
                                {{ $aspiration->complaint->location }}
                            </p>
                        </div>

                        <div>
                            <p class="text-[10px] uppercase font-black text-neutral-400">Isi Laporan</p>
                            <div class="mt-2 p-5 rounded-2xl bg-neutral-50 border border-neutral-100">
                                <p class="text-sm text-neutral-700 leading-relaxed whitespace-pre-line">
                                    {{ $aspiration->complaint->description }}
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- RIGHT : FORM --}}
            <div class="space-y-6">
                <div class="rounded-3xl bg-white border border-gray-100 shadow-sm p-8">
                    <h3 class="text-[11px] font-black text-neutral-400 uppercase tracking-widest mb-6">
                        Tanggapan Petugas
                    </h3>

                    {{-- STATUS --}}
                    <div class="mb-6 space-y-2">
                        <label class="text-[10px] uppercase font-black text-neutral-400 tracking-widest">
                            Status Laporan
                        </label>

                        <div class="relative">
                            <select name="status"
                                class="peer w-full appearance-none rounded-xl
                                       bg-white px-4 py-3 pr-10
                                       border border-neutral-200
                                       text-sm font-semibold text-neutral-700
                                       transition-all duration-200
                                       focus:outline-none focus:ring-4 focus:ring-purple-200
                                       focus:border-purple-400
                                       hover:border-purple-300">

                                <option value="1" {{ $aspiration->status == 1 ? 'selected' : '' }}>
                                    🕒 Pending
                                </option>
                                <option value="2" {{ $aspiration->status == 2 ? 'selected' : '' }}>
                                    ⚙️ Proses
                                </option>
                                <option value="3" {{ $aspiration->status == 3 ? 'selected' : '' }}>
                                    ✅ Selesai
                                </option>
                            </select>

                            <div class="pointer-events-none absolute inset-y-0 right-4 flex items-center">
                                <svg class="size-4 text-neutral-400 peer-focus:text-purple-500 transition"
                                     fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                          d="M19 9l-7 7-7-7" />
                                </svg>
                            </div>
                        </div>
                    </div>

                    {{-- FEEDBACK --}}
                    <div class="space-y-2">
                        <label class="text-[10px] uppercase font-black text-neutral-400 tracking-widest">
                            Tanggapan
                        </label>

                        <textarea name="feedback" rows="6"
                            class="w-full rounded-xl border border-neutral-200
                                   bg-white px-4 py-3 text-sm
                                   focus:outline-none focus:ring-4 focus:ring-purple-200
                                   focus:border-purple-400 transition"
                            placeholder="Tulis tanggapan untuk siswa...">{{ old('feedback', $aspiration->feedback) }}</textarea>
                    </div>

                    {{-- ACTION --}}
                    <div class="flex justify-end gap-3 mt-8">
                        <a href="{{ route('admin.aspirations.index') }}"
                           class="px-5 py-2.5 rounded-xl border border-neutral-200
                                  text-sm font-semibold hover:bg-neutral-50 transition">
                            Batal
                        </a>

                        <button type="submit"
                                class="px-6 py-2.5 rounded-xl
                                       bg-[#CE9CFD] text-white
                                       text-sm font-bold shadow
                                       hover:opacity-90 active:scale-[0.98]
                                       transition">
                            Simpan Tanggapan
                        </button>
                    </div>
                </div>
            </div>
        </form>
    </div>
</x-layouts.app>
