<x-layouts.app :title="__('Complaints')">
    <div class="flex h-full w-full flex-1 flex-col gap-6">

        {{-- ALERT --}}
        <x-alert />

        {{-- HEADER (UNGU PASTEL) --}}
        <div
            class="rounded-3xl p-8 text-white"
            style="
                background: linear-gradient(135deg, #ce9cfd, #E4C7FF);
                box-shadow: 0 10px 30px rgba(231, 210, 250, 0.6);
            ">
            <h1 class="text-3xl font-bold">Sampaikan Komplain / Aspirasi</h1>
            <p class="mt-1 opacity-90">
                Daftar laporan yang pernah kamu kirim
            </p>
        </div>

        {{-- ACTION + SEARCH --}}
        <div
            class="rounded-3xl bg-white p-6 flex flex-col md:flex-row gap-4 md:items-center md:justify-between"
            style="box-shadow:0 8px 24px rgba(0,0,0,.08);">

            {{-- SEARCH --}}
            <form method="GET" class="flex gap-2 w-full md:w-auto">
                <input
                    type="text"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Cari kategori / lokasi..."
                    class="w-full md:w-64 px-4 py-2 rounded-xl border text-sm focus:outline-none"
                    style="border-color:#E4C7FF;">

                <button
                    type="submit"
                    class="px-4 py-2 rounded-xl text-sm font-medium"
                    style="background:#F3E8FF;color:#6B21A8;">
                    Cari
                </button>
            </form>

            {{-- CREATE --}}
            <a href="{{ route('student.complaints.create') }}"
               class="rounded-xl px-5 py-3 text-sm font-semibold text-white"
               style="background:#E4C7FF;" !important>
                + Buat
            </a>
        </div>

        {{-- TABLE / LIST CARD --}}
        <div
            class="rounded-3xl bg-white overflow-hidden"
            style="box-shadow:0 10px 30px rgba(0,0,0,.08);">

            <table class="w-full text-sm">
                <thead style="background:#F5E9FF;">
                    <tr>
                        <th class="px-6 py-4 w-16 text-center">No</th>
                        <th class="px-6 py-4 text-left">Kategori</th>
                        <th class="px-6 py-4 text-left">Lokasi</th>
                        <th class="px-6 py-4 text-center">Status</th>
                        <th class="px-6 py-4 text-center">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($complaint as $item)
                        <tr
                            class="transition"
                            style="border-bottom:1px solid #F3E8FF;"
                            onmouseover="this.style.background='#FAF5FF'"
                            onmouseout="this.style.background='white'">

                            <td class="px-6 py-4 text-center font-semibold">
                                {{ $loop->iteration }}
                            </td>

                            <td class="px-6 py-4">
                                {{ $item->category?->name ?? '-' }}
                            </td>

                            <td class="px-6 py-4">
                                {{ $item->location }}
                            </td>

                            <td class="px-6 py-4 text-center">
                                @php $status = $item->aspiration?->status; @endphp

                                @if ($status === 1)
                                    <span
                                        class="px-3 py-1 rounded-full text-xs font-medium"
                                        style="background:#FEF3C7;color:#92400E;">
                                        Menunggu
                                    </span>
                                @elseif ($status === 2)
                                    <span
                                        class="px-3 py-1 rounded-full text-xs font-medium"
                                        style="background:#DBEAFE;color:#1D4ED8;">
                                        Diproses
                                    </span>
                                @elseif ($status === 3)
                                    <span
                                        class="px-3 py-1 rounded-full text-xs font-medium"
                                        style="background:#DCFCE7;color:#166534;">
                                        Selesai
                                    </span>
                                @endif
                            </td>

                            {{-- AKSI --}}
                            <td class="px-6 py-4">
    <div class="flex justify-center gap-2">

        {{-- DETAIL --}}
        <a href="{{ route('student.complaints.show', $item) }}"
            class="group relative p-2.5 rounded-xl bg-gray-50 text-gray-600 hover:bg-gray-100 transition-all duration-200 border border-gray-200/60 shadow-sm hover:shadow"
            title="Detail Complaint">
            <svg xmlns="http://www.w3.org/2000/svg"
                class="h-4 w-4 transition-transform group-hover:scale-110"
                fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
            </svg>
        </a>

        @if ($item->aspiration?->status === 1)

            {{-- EDIT --}}
            <a href="{{ route('student.complaints.edit', $item) }}"
                class="group relative p-2.5 rounded-xl bg-purple-50 text-purple-600 hover:bg-purple-100 transition-all duration-200 border border-purple-200/60 shadow-sm hover:shadow"
                title="Ubah Complaint">
                <svg xmlns="http://www.w3.org/2000/svg"
                    class="h-4 w-4 transition-transform group-hover:scale-110"
                    fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                </svg>
            </a>

            {{-- DELETE --}}
            <form
                action="{{ route('student.complaints.destroy', $item) }}"
                method="POST"
                onsubmit="return confirm('Yakin ingin menghapus complaint ini?')">
                @csrf
                @method('DELETE')

                <button type="submit"
                    class="group relative p-2.5 rounded-xl bg-rose-50 text-rose-600 hover:bg-rose-100 transition-all duration-200 border border-rose-200/60 shadow-sm hover:shadow"
                    title="Hapus Complaint">
                    <svg xmlns="http://www.w3.org/2000/svg"
                        class="h-4 w-4 transition-transform group-hover:scale-110"
                        fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                    </svg>
                </button>
            </form>

        @endif
    </div>
</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-16 text-neutral-400">
                                Belum ada komplain yang dibuat
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>
</x-layouts.app>
