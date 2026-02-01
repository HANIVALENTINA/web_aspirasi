<x-layouts.app :title="__('Daftar Aspirasi')">

    <div class="flex h-full w-full flex-1 flex-col gap-6">

        <x-alert />

        {{-- HEADER ASPIRASI --}}
<div class="rounded-3xl p-8 text-white"
     style="background:#CE9CFD; box-shadow:0 12px 32px rgba(206,156,253,.45);">

    <div class="flex items-center gap-4 mb-2">
        <div class="rounded-xl bg-white/25 p-3 backdrop-blur">
            <svg class="size-6 text-white" fill="none" viewBox="0 0 24 24"
                 stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round"
                      d="M7 8h10M7 12h6m-6 4h10
                         M5 20h14a2 2 0 002-2V6a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
            </svg>
        </div>

        <h1 class="text-3xl font-bold">
            Aspirasi
        </h1>
    </div>

    <p class="text-sm opacity-90 ml-14">
        Kelola dan tanggapi aspirasi dari siswa
    </p>
</div>


        {{-- TABLE CARD --}}
        <div
            class="rounded-3xl bg-white border border-purple-100 overflow-hidden"
            style="box-shadow: 0 10px 28px rgba(206, 156, 253, 0.15);">

            <div class="overflow-x-auto">
                <table class="w-full text-sm text-gray-700">
                    <thead style="background: #F5E9FF;">
                        <tr class="text-left text-xs font-semibold uppercase tracking-wide" style="color: #6B21A8;">
                            <th class="px-6 py-4 text-center w-16">No</th>
                            <th class="px-6 py-4">Siswa</th>
                            <th class="px-6 py-4">Kategori</th>
                            <th class="px-6 py-4">Lokasi</th>
                            <th class="px-6 py-4 text-center">Status</th>
                            <th class="px-6 py-4 text-center">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($aspirations as $item)
                            @php
                                $complaint = $item->complaint;
                                $student = $complaint->student ?? null;
                                $user = $student->user ?? null;
                                $name = $user->name ?? '-';
                            @endphp

                            <tr
                                class="border-b transition"
                                style="border-bottom: 1px solid #F3E8FF;"
                                onmouseover="this.style.background='#FAF5FF'"
                                onmouseout="this.style.background='white'">

                                {{-- NO --}}
                                <td class="px-6 py-4 text-center font-medium" style="color: #6B21A8;">
                                    {{ $loop->iteration + ($aspirations->firstItem() - 1) }}
                                </td>

                                {{-- SISWA --}}
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3">
                                        <div
                                            class="size-9 rounded-full flex items-center justify-center text-xs font-semibold"
                                            style="background: #F3E8FF; color: #6B21A8;">
                                            {{ strtoupper(substr($name, 0, 1)) }}
                                        </div>
                                        <div>
                                            <div class="font-medium text-gray-800">
                                                {{ $name }}
                                            </div>
                                            <div class="text-[11px] text-gray-400">
                                                NISN {{ $student->nisn ?? '-' }}
                                            </div>
                                        </div>
                                    </div>
                                </td>

                                {{-- KATEGORI --}}
                                <td class="px-6 py-4">
                                    {{ $complaint->category?->name ?? '-' }}
                                </td>

                                {{-- LOKASI --}}
                                <td class="px-6 py-4">
                                    {{ $complaint->location ?? '-' }}
                                </td>

                                {{-- STATUS --}}
                                <td class="px-6 py-4 text-center">
                                    @php $status = $item->status ?? 1; @endphp

                                    @if ($status === 1)
                                        <span class="px-3 py-1 rounded-full text-xs font-medium bg-yellow-100 text-yellow-700">
                                            Pending
                                        </span>
                                    @elseif ($status === 2)
                                        <span class="px-3 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-700">
                                            Proses
                                        </span>
                                    @else
                                        <span class="px-3 py-1 rounded-full text-xs font-medium bg-green-100 text-green-700">
                                            Selesai
                                        </span>
                                    @endif
                                </td>

                                {{-- AKSI --}}
                                <td class="px-6 py-4">
                                    <div class="flex justify-center gap-3">

                                        {{-- DETAIL --}}
                                        <a href="{{ route('admin.aspirations.show', $item) }}"
                                           class="group size-9 flex items-center justify-center rounded-xl
                                                  bg-purple-50 text-purple-600 border border-purple-200/60
                                                  transition-all duration-200
                                                  hover:bg-purple-100 hover:scale-105 hover:shadow-md"
                                           title="Detail">
                                            <svg xmlns="http://www.w3.org/2000/svg"
                                                 class="w-4 h-4 transition group-hover:scale-110"
                                                 fill="none" viewBox="0 0 24 24"
                                                 stroke="currentColor" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                      d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                      d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                            </svg>
                                        </a>

                                        {{-- TANGGAPI --}}
                                        <a href="{{ route('admin.aspirations.edit', $item) }}"
                                           class="group size-9 flex items-center justify-center rounded-xl
                                                  bg-purple-50 text-purple-600 border border-purple-200/60
                                                  transition-all duration-200
                                                  hover:bg-purple-100 hover:scale-105 hover:shadow-md"
                                           title="Tanggapi">
                                            <svg xmlns="http://www.w3.org/2000/svg"
                                                 class="w-4 h-4 transition group-hover:scale-110"
                                                 fill="none" viewBox="0 0 24 24"
                                                 stroke="currentColor" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                      d="M8 10h8M8 14h6M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                            </svg>
                                        </a>

                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="py-16 text-center text-gray-400">
                                    Tidak ada aspirasi
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- PAGINATION --}}
            <div class="px-6 py-4" style="background: #F5E9FF;">
                {{ $aspirations->links() }}
            </div>
        </div>

    </div>
</x-layouts.app>