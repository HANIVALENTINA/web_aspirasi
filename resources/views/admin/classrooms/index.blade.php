<x-layouts.app :title="__('Classrooms')">
    <div class="flex h-full w-full flex-1 flex-col gap-6 rounded-xl">
        @include('partials.head')
        <x-alert />

        <!-- Header -->
        <div
            class="rounded-3xl p-8 text-white"
            style="background: linear-gradient(135deg, #CE9CFD, #CE9CFD); box-shadow: 0 10px 30px rgba(231, 210, 250, 0.6);">
            <div class="flex items-center gap-3 mb-2">
                <div class="rounded-xl bg-white/20 p-2.5 backdrop-blur-sm">
                    <svg class="size-6 text-white" xmlns="http://www.w3.org/2000/svg" fill="none"
                         viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
                    </svg>
                </div>
                <h1 class="text-3xl font-bold">Kelas</h1>
            </div>
            <p class="opacity-90 ml-14">
                Kelola data kelas
            </p>
        </div>

        <!-- Search & Action -->
        <div
            class="rounded-3xl bg-white p-6 shadow-sm"
            style="box-shadow: 0 8px 24px rgba(206, 156, 253, 0.15);">
            <div class="flex flex-col lg:flex-row gap-4 items-start lg:items-center justify-between">

                <form action="{{ route('admin.classrooms.index') }}" method="GET"
                      class="flex flex-col sm:flex-row gap-3 items-center flex-1 w-full lg:w-auto">
                    <div class="relative w-full sm:max-w-md">
                        <svg class="absolute left-4 top-1/2 -translate-y-1/2 size-5 text-neutral-400"
                             xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                             stroke="currentColor" stroke-width="2">
                            <circle cx="11" cy="11" r="8"></circle>
                            <path d="m21 21-4.3-4.3"></path>
                        </svg>

                        <input type="text"
                               name="keywords"
                               value="{{ $keywords ?? '' }}"
                               placeholder="Cari kelas..."
                               class="w-full rounded-xl border py-3 pl-12 pr-4 text-sm
                               focus:ring-2 focus:ring-purple-300 focus:border-purple-400
                               transition-all duration-200"
                               style="border-color: #E4C7FF;">
                    </div>

                    <div class="flex gap-2">
                        <button type="submit"
                                class="rounded-xl px-5 py-3 text-sm font-semibold text-white
                                transition-all hover:opacity-90"
                                style="background: #CE9CFD;">
                            Cari
                        </button>

                        @if (!empty($keywords))
    <a href="{{ route('admin.classrooms.index') }}"
       class="size-10 flex items-center justify-center rounded-lg
              border border-purple-200 text-purple-600
              hover:bg-purple-100 transition"
       title="Reset">

        <svg xmlns="http://www.w3.org/2000/svg"
             class="w-4 h-4"
             fill="none" viewBox="0 0 24 24"
             stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round"
                  d="M6 18L18 6M6 6l12 12"/>
        </svg>
    </a>
@endif

                    </div>
                </form>

                <a href="{{ route('admin.classrooms.create') }}"
                   class="inline-flex items-center gap-2 rounded-xl
                   px-5 py-3 text-sm font-semibold text-white transition-all hover:opacity-90"
                   style="background: #CE9CFD;">
                    <svg class="size-5" xmlns="http://www.w3.org/2000/svg" fill="none"
                         viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              d="M12 4v16m8-8H4" />
                    </svg>
                    Tambah kelas
                </a>
            </div>
        </div>

        <!-- Table -->
        <div
            class="rounded-3xl bg-white overflow-hidden shadow-sm"
            style="box-shadow: 0 10px 30px rgba(206, 156, 253, 0.15);">
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead style="background: #F5E9FF;">
                        <tr class="text-left text-xs font-semibold uppercase tracking-wide" style="color: #6B21A8;">
                            <th class="px-6 py-4 text-center w-16">No</th>
                            <th class="px-6 py-4">Nama</th>
                            <th class="px-6 py-4 text-center">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($data as $classroom)
                            <tr class="transition"
                                style="border-bottom: 1px solid #F3E8FF;"
                                onmouseover="this.style.background='#FAF5FF'"
                                onmouseout="this.style.background='white'">
                                <td class="px-6 py-4 text-center font-semibold" style="color: #6B21A8;">
                                    {{ $loop->iteration + ($data->firstItem() - 1) }}
                                </td>

                                <td class="px-6 py-4 font-medium">
                                    {{ $classroom->class_name }}
                                </td>

                                <td class="px-6 py-4">
                                    <div class="flex justify-center gap-2">
                                        <a href="{{ route('admin.classrooms.edit', $classroom) }}"
                                           class="group relative p-2.5 rounded-xl
                                                  bg-purple-50 text-purple-600
                                                  hover:bg-purple-100 transition-all duration-200
                                                  border border-purple-200/60 shadow-sm hover:shadow"
                                           title="Edit">
                                            <svg xmlns="http://www.w3.org/2000/svg"
                                                 class="h-4 w-4 transition-transform group-hover:scale-110"
                                                 fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                                 stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                      d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                            </svg>
                                        </a>

                                        <button
                                            onclick="openDeleteModal('{{ $classroom->id }}', '{{ $classroom->class_name }}')"
                                            class="group relative p-2.5 rounded-xl
                                                   bg-rose-50 text-rose-600
                                                   hover:bg-rose-100 transition-all duration-200
                                                   border border-rose-200/60 shadow-sm hover:shadow"
                                            title="Delete">
                                            <svg xmlns="http://www.w3.org/2000/svg"
                                                 class="h-4 w-4 transition-transform group-hover:scale-110"
                                                 fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                                 stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                      d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                            </svg>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="px-6 py-10 text-center text-neutral-500">
                                    Data kelas belum ada
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="p-4" style="background: #F5E9FF;">
                {{ $data->links() }}
            </div>
        </div>
    </div>

    <!-- Delete Modal -->
    <div id="delete-modal"
         class="hidden fixed inset-0 z-50 bg-black/40 backdrop-blur-sm flex items-center justify-center">
        <div class="bg-white rounded-2xl p-6 w-full max-w-md shadow-lg">
            <h3 class="text-lg font-bold mb-2" style="color: #6B21A8;">Hapus kelas</h3>
            <p class="mb-4 text-gray-600">
                Yakin hapus "<span id="delete-item-name" class="font-semibold"></span>"?
            </p>

            <div class="flex gap-3">
                <button onclick="closeDeleteModal()"
                        class="flex-1 border border-purple-200 rounded-lg py-2 hover:bg-purple-50 transition-colors">
                    Batal
                </button>

                <form id="delete-form" method="POST" class="flex-1">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                            class="w-full rounded-lg py-2 text-white transition-all hover:opacity-90"
                            style="background: #F87171;">
                        Hapus
                    </button>
                </form>
            </div>
        </div>
    </div>

    <script>
        function openDeleteModal(id, name) {
            document.getElementById('delete-item-name').textContent = name;
            document.getElementById('delete-form').action = '/admin/classrooms/' + id;
            document.getElementById('delete-modal').classList.remove('hidden');
        }

        function closeDeleteModal() {
            document.getElementById('delete-modal').classList.add('hidden');
        }
    </script>
</x-layouts.app>