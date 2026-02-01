<x-layouts.app :title="__('Students')">
    <div class="flex h-full w-full flex-1 flex-col gap-6">
        @include('partials.head')
        <x-alert />

        {{-- HEADER --}}
        <div class="rounded-3xl p-8 text-white"
             style="background:#CE9CFD; box-shadow:0 12px 32px rgba(206,156,253,.45);">
            <div class="flex items-center gap-4 mb-2">
                <div class="rounded-xl bg-white/25 p-3 backdrop-blur">
                    <svg class="size-6 text-white" fill="none" viewBox="0 0 24 24"
                         stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              d="M17 20h5v-2a3 3 0 00-5.356-1.857
                                 M9 20H4v-2a3 3 0 015.356-1.857
                                 M12 12a4 4 0 100-8 4 4 0 000 8z"/>
                    </svg>
                </div>
                <h1 class="text-3xl font-bold">Siswa</h1>
            </div>
            <p class="text-sm opacity-90 ml-14">
                Kelola data siswa
            </p>
        </div>

        {{-- SEARCH & ACTION --}}
        <div class="rounded-3xl bg-white p-6 border border-purple-100 shadow-sm">
            <div class="flex flex-col lg:flex-row gap-4 items-start lg:items-center justify-between">

                {{-- SEARCH --}}
                <form action="{{ route('admin.students.index') }}" method="GET"
                      class="flex flex-col sm:flex-row gap-3 items-center flex-1 w-full lg:w-auto">

                    <div class="relative w-full sm:max-w-md">
                        <svg class="absolute left-4 top-1/2 -translate-y-1/2 size-5 text-purple-400"
                             fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <circle cx="11" cy="11" r="8"></circle>
                            <path d="m21 21-4.3-4.3"></path>
                        </svg>

                        <input type="text" name="keywords"
                               value="{{ $keywords ?? '' }}"
                               placeholder="Cari nama / NISN / kelas..."
                               class="w-full rounded-xl border border-purple-200
                                      py-3 pl-12 pr-4 text-sm
                                      focus:ring-2 focus:ring-purple-300
                                      focus:border-purple-400 transition">
                    </div>

                    <div class="flex gap-2">
                        <button type="submit"
                                class="rounded-xl px-5 py-3 text-sm font-semibold
                                       text-white transition active:scale-95"
                                style="background:#CE9CFD;">
                            Cari
                        </button>

                        @if (!empty($keywords))
                            <a href="{{ route('admin.students.index') }}"
                               class="rounded-xl px-5 py-3 text-sm font-medium
                                      border border-purple-200 text-purple-600
                                      hover:bg-purple-50 transition">
                                Reset
                            </a>
                        @endif
                    </div>
                </form>

                {{-- ADD --}}
                <a href="{{ route('admin.students.create') }}"
                   class="inline-flex items-center gap-2 rounded-xl
                          px-5 py-3 text-sm font-semibold text-white
                          transition active:scale-95"
                   style="background:#CE9CFD;">
                    <svg class="size-5" fill="none" viewBox="0 0 24 24"
                         stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              d="M12 4v16m8-8H4"/>
                    </svg>
                    Tambah siswa
                </a>
            </div>
        </div>

        {{-- TABLE --}}
        <div class="rounded-3xl bg-white border border-purple-100 shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-purple-50">
                        <tr class="text-xs font-bold uppercase tracking-wide text-purple-700">
                            <th class="px-6 py-4 text-center w-16">No</th>
                            <th class="px-6 py-4">Nama</th>
                            <th class="px-6 py-4">Email</th>
                            <th class="px-6 py-4 text-center">NISN</th>
                            <th class="px-6 py-4">Kelas</th>
                            <th class="px-6 py-4 text-center">Aksi</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-purple-50">
                        @forelse($students as $student)
                            <tr class="hover:bg-purple-50/50 transition">
                                <td class="px-6 py-4 text-center font-semibold text-purple-700">
                                    {{ $loop->iteration + ($students->firstItem() - 1) }}
                                </td>

                                <td class="px-6 py-4 font-medium">
                                    {{ $student->user->name }}
                                </td>

                                <td class="px-6 py-4 text-neutral-600">
                                    {{ $student->user->email }}
                                </td>

                                <td class="px-6 py-4 text-center">
                                    {{ $student->nisn }}
                                </td>

                                <td class="px-6 py-4">
                                    {{ $student->classroom->class_name ?? '-' }}
                                </td>

                                <td class="px-6 py-4">
                                    <div class="flex justify-center gap-2">

                                        {{-- EDIT --}}
                                        <a href="{{ route('admin.students.edit', $student) }}"
                                           class="p-2.5 rounded-xl
                                                  bg-purple-50 text-purple-600
                                                  border border-purple-200
                                                  hover:bg-purple-100
                                                  transition active:scale-95"
                                           title="Edit">
                                            <svg class="size-4" fill="none" viewBox="0 0 24 24"
                                                 stroke="currentColor" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                      d="M11 5H6a2 2 0 00-2 2v11
                                                         a2 2 0 002 2h11a2 2 0 002-2v-5
                                                         m-1.414-9.414a2 2 0 112.828 2.828
                                                         L11.828 15H9v-2.828l8.586-8.586z"/>
                                            </svg>
                                        </a>

                                        {{-- DELETE --}}
                                        <form action="{{ route('admin.students.destroy', $student) }}"
                                              method="POST"
                                              onsubmit="return confirm('Yakin hapus siswa ini?')">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="p-2.5 rounded-xl
                                                           bg-rose-50 text-rose-600
                                                           border border-rose-200
                                                           hover:bg-rose-100
                                                           transition active:scale-95"
                                                    title="Hapus">
                                                <svg class="size-4" fill="none" viewBox="0 0 24 24"
                                                     stroke="currentColor" stroke-width="2">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                          d="M19 7l-.867 12.142
                                                             A2 2 0 0116.138 21H7.862
                                                             a2 2 0 01-1.995-1.858L5 7
                                                             m5 4v6m4-6v6
                                                             M4 7h16"/>
                                                </svg>
                                            </button>
                                        </form>

                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-10 text-center text-neutral-400">
                                    Data siswa belum tersedia
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="p-4 bg-purple-50">
                {{ $students->links() }}
            </div>
        </div>
    </div>
</x-layouts.app>
