<x-layouts.app :title="__('Categories')">
    <div class="flex h-full w-full flex-1 flex-col gap-6">

        {{-- ALERT --}}
        <x-alert />

        {{-- HEADER CATEGORY --}}
<div class="rounded-3xl p-8 text-white"
     style="background:#CE9CFD; box-shadow:0 12px 32px rgba(206,156,253,.45);">

    <div class="flex items-center gap-4 mb-2">
        <div class="rounded-xl bg-white/25 p-3 backdrop-blur">
            <svg class="size-6 text-white" fill="none" viewBox="0 0 24 24"
                 stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round"
                      d="M4 6h16M4 12h16M4 18h16"/>
            </svg>
        </div>

        <h1 class="text-3xl font-bold">
            Kategori
        </h1>
    </div>

    <p class="text-sm opacity-90 ml-14">
        Kelola data kategori
    </p>
</div>


        {{-- ACTION + SEARCH --}}
        <div
            class="rounded-3xl bg-white p-6 flex flex-col md:flex-row gap-4 md:items-center md:justify-between"
            style="box-shadow: 0 8px 24px rgba(206, 156, 253, 0.15);">

            {{-- SEARCH --}}
            <form action="{{ route('admin.categories.index') }}" method="GET"
                  class="flex gap-2 w-full md:w-auto">
                <input
                    type="text"
                    name="keywords"
                    value="{{ $keywords ?? '' }}"
                    placeholder="Cari kategori..."
                    class="w-full md:w-64 px-4 py-2 rounded-xl border text-sm focus:outline-none focus:ring-2 focus:ring-purple-300"
                    style="border-color: #E4C7FF;">

                <button
                    type="submit"
                    class="px-4 py-2 rounded-xl text-sm font-medium transition-all hover:bg-purple-200"
                    style="background: #F3E8FF; color: #6B21A8;">
                    Cari
                </button>
            </form>

            {{-- CREATE --}}
            <a href="{{ route('admin.categories.create') }}"
               class="rounded-xl px-5 py-3 text-sm font-semibold text-white transition-all hover:opacity-90"
               style="background: #CE9CFD;">
                + Tambah kategori
            </a>
        </div>

        {{-- TABLE --}}
        <div
            class="rounded-3xl bg-white overflow-hidden"
            style="box-shadow: 0 10px 30px rgba(206, 156, 253, 0.15);">

            <table class="w-full text-sm">
                <thead style="background: #F5E9FF;">
                    <tr class="text-left text-xs font-semibold uppercase tracking-wide" style="color: #6B21A8;">
                        <th class="px-6 py-4 w-16 text-center">No</th>
                        <th class="px-6 py-4">Nama</th>
                        <th class="px-6 py-4 text-center">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($data as $category)
                        <tr
                            class="transition"
                            style="border-bottom: 1px solid #F3E8FF;"
                            onmouseover="this.style.background='#FAF5FF'"
                            onmouseout="this.style.background='white'">

                            <td class="px-6 py-4 text-center font-semibold" style="color: #6B21A8;">
                                {{ $loop->iteration + ($data->firstItem() - 1) }}
                            </td>

                            <td class="px-6 py-4">
                                {{ $category->name }}
                            </td>

                            {{-- AKSI ICON --}}
                            <td class="px-6 py-4">
                                <div class="flex justify-center gap-2">

                                    {{-- EDIT --}}
                                    <a href="{{ route('admin.categories.edit', $category) }}"
                                       class="group relative p-2.5 rounded-xl
                                              bg-purple-50 text-purple-600
                                              hover:bg-purple-100 transition-all duration-200
                                              border border-purple-200/60 shadow-sm hover:shadow"
                                       title="Edit Category">
                                        <svg xmlns="http://www.w3.org/2000/svg"
                                             class="h-4 w-4 transition-transform group-hover:scale-110"
                                             fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                             stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                  d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                        </svg>
                                    </a>

                                    {{-- DELETE --}}
                                    <button
                                        onclick="openDeleteModal('{{ $category->id }}', '{{ $category->name }}')"
                                        class="group relative p-2.5 rounded-xl
                                               bg-rose-50 text-rose-600
                                               hover:bg-rose-100 transition-all duration-200
                                               border border-rose-200/60 shadow-sm hover:shadow"
                                        title="Hapus kategori">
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
                            <td colspan="3" class="text-center py-16 text-neutral-400">
                                Data kategori belum ada
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            {{-- PAGINATION --}}
            <div class="px-6 py-4" style="background: #F5E9FF;">
                {{ $data->links() }}
            </div>
        </div>
    </div>

    {{-- DELETE MODAL --}}
    <div id="delete-modal"
         class="hidden fixed inset-0 z-50 bg-black/40 backdrop-blur-sm flex items-center justify-center">
        <div class="bg-white rounded-2xl p-6 w-full max-w-md shadow-lg">
            <h3 class="text-lg font-bold mb-2" style="color: #6B21A8;">Hapus kategori</h3>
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
            document.getElementById('delete-form').action = '/admin/categories/' + id;
            document.getElementById('delete-modal').classList.remove('hidden');
        }

        function closeDeleteModal() {
            document.getElementById('delete-modal').classList.add('hidden');
        }
    </script>
</x-layouts.app>