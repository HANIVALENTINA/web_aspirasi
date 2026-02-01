<x-layouts.app :title="__('Detail Complaint')">
    <div class="flex h-full w-full flex-1 flex-col gap-6 rounded-xl">
        @include('partials.head')
        <x-alert />

        {{-- HEADER --}}
        <div
    class="relative overflow-hidden rounded-3xl p-8 border border-purple-200/40"
    style="background-color:#d1a2fd"
>
    <div class="relative z-10 flex items-center justify-between w-full">
        <div class="space-y-1.5">
            <h1 class="text-3xl font-bold text-white tracking-tight">
                Detail Complaint
            </h1>
            <p class="text-white/90 text-sm font-medium">
                Informasi lengkap dari laporan kamu
            </p>
        </div>

        <a href="{{ route('student.complaints.index') }}"
           class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl
                  text-sm font-semibold
                  bg-white/90 hover:bg-white
                  text-purple-700
                  border border-white/50
                  transition-all duration-200"
        >
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none"
                 viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round"
                      d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
            Kembali
        </a>
    </div>
</div>

        {{-- MAIN CONTENT --}}
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

            {{-- LEFT INFORMATION CARD --}}
            <div class="lg:col-span-2 rounded-3xl border border-purple-100/50 bg-white p-8 shadow-sm hover:shadow-md transition-shadow duration-200 space-y-8">

                {{-- CATEGORY + STATUS --}}
                <div class="flex items-start justify-between gap-4 pb-6 border-b border-purple-50">
                    
                    <div class="space-y-1">
                        <p class="text-xs font-semibold text-purple-400 uppercase tracking-wide">Kategori</p>
                        <p class="text-xl font-bold text-neutral-800">
                            {{ $complaint->category?->name ?? '-' }}
                        </p>
                    </div>

                    {{-- STATUS --}}
                    @php $status = $complaint->aspiration?->status; @endphp
                    <div>
                        @if ($status === 1)
                            <span class="inline-flex items-center gap-2 px-4 py-2 rounded-full text-xs font-semibold bg-amber-50 text-amber-700 border border-amber-200/50 shadow-sm">
                                <span class="w-2 h-2 bg-amber-400 rounded-full animate-pulse"></span>
                                Menunggu
                            </span>
                        @elseif ($status === 2)
                            <span class="inline-flex items-center gap-2 px-4 py-2 rounded-full text-xs font-semibold bg-blue-50 text-blue-700 border border-blue-200/50 shadow-sm">
                                <span class="w-2 h-2 bg-blue-400 rounded-full animate-pulse"></span>
                                In Progress
                            </span>
                        @elseif ($status === 3)
                            <span class="inline-flex items-center gap-2 px-4 py-2 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200/50 shadow-sm">
                                <span class="w-2 h-2 bg-emerald-400 rounded-full"></span>
                                Selesai
                            </span>
                        @else
                            <span class="inline-flex items-center gap-2 px-4 py-2 rounded-full text-xs font-semibold bg-neutral-50 text-neutral-500 border border-neutral-200/50">
                                <span class="w-2 h-2 bg-neutral-300 rounded-full"></span>
                                -
                            </span>
                        @endif
                    </div>
                </div>

                {{-- LOCATION --}}
                <div class="space-y-3">
                    <div class="flex items-center gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-purple-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                        <p class="text-xs font-semibold text-purple-400 uppercase tracking-wide">Lokasi Kejadian</p>
                    </div>
                    <div class="rounded-2xl from-purple-50 to-pink-50 border border-grey-100/50 p-4 text-sm font-medium text-neutral-700">
                        {{ $complaint->location }}
                    </div>
                </div>

                {{-- DESCRIPTION --}}
                <div class="space-y-3">
                    <div class="flex items-center gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-purple-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                        <p class="text-xs font-semibold text-purple-400 uppercase tracking-wide">Isi Keluhan</p>
                    </div>
                    <div class="rounded-2xl border border-grey-100/50 from-purple-50 to-pink-50 p-5 leading-relaxed text-sm text-neutral-700">
                        {{ $complaint->description }}
                    </div>
                </div>

                {{-- IMAGE --}}
                @if ($complaint->image)
                <div class="space-y-3">
                    <div class="flex items-center gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-purple-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                        <p class="text-xs font-semibold text-purple-400 uppercase tracking-wide">Bukti Foto</p>
                    </div>
                    <div class="rounded-2xl overflow-hidden border border-purple-100/50 shadow-md hover:shadow-lg transition-shadow duration-200">
                        <img src="{{ asset('storage/'.$complaint->image) }}" class="w-full max-w-lg object-cover">
                    </div>
                </div>
                @endif

            </div>

            {{-- RIGHT SIDE FEEDBACK --}}
            <div class="rounded-3xl border border-purple-100/50 bg-white p-8 shadow-sm hover:shadow-md transition-shadow duration-200 flex flex-col gap-6">

                <div class="space-y-2 pb-4 border-b border-purple-50">
                    <div class="flex items-center gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-purple-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z" />
                        </svg>
                        <p class="text-xs font-semibold text-purple-400 uppercase tracking-wide">Feedback Petugas</p>
                    </div>
                    <h3 class="text-xl font-bold text-neutral-800">Tanggapan</h3>
                </div>

                @if ($complaint->aspiration?->feedback)
                    {{-- FEEDBACK BUBBLE --}}
                    <div class="flex flex-col gap-3 flex-1">
                        <div class="rounded-2xl bg-gradient-to-br from-purple-50 to-pink-50 border border-purple-200/50 p-5 text-sm text-neutral-700 shadow-sm leading-relaxed">
                            {{ $complaint->aspiration->feedback }}
                        </div>
                        <div class="flex items-center gap-2 text-xs text-neutral-400">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            {{ $complaint->aspiration->updated_at?->format('d M Y, H:i') }}
                        </div>
                    </div>
                @else
                    <div class="flex-1 flex items-center justify-center">
                        <div class="text-center space-y-2">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 text-neutral-300 mx-auto" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                            </svg>
                            <p class="text-neutral-400 text-sm font-medium">Belum ada feedback</p>
                        </div>
                    </div>
                @endif

                {{-- ACTION --}}
                @if ($status === 1)
                <div class="flex justify-end gap-2 pt-4 border-t border-purple-50">
                    <a href="{{ route('student.complaints.edit', $complaint) }}"
                        class="group relative p-3 rounded-xl bg-purple-50 text-purple-600 hover:bg-purple-100 transition-all duration-200 border border-purple-200/50 shadow-sm hover:shadow"
                        title="Edit Complaint">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 transition-transform group-hover:scale-110" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                        </svg>
                    </a>
                    <form action="{{ route('student.complaints.destroy', $complaint) }}" method="POST"
                        onsubmit="return confirm('Yakin ingin menghapus complaint ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                            class="group relative p-3 rounded-xl bg-rose-50 text-rose-600 hover:bg-rose-100 transition-all duration-200 border border-rose-200/50 shadow-sm hover:shadow"
                            title="Hapus Complaint">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 transition-transform group-hover:scale-110" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                            </svg>
                        </button>
                    </form>
                </div>
                @endif

            </div>

        </div>
    </div>
</x-layouts.app>