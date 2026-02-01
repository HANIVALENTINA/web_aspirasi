<x-layouts.app :title="__('Edit Category')">
    <div class="flex h-full w-full flex-1 flex-col gap-6">
        @include('partials.head')

        {{-- ALERT --}}
        <div class="w-full">
            <x-alert />
        </div>

        {{-- HEADER --}}
        <div
            class="rounded-3xl p-8 text-white"
            style="background:#CE9CFD; box-shadow:0 10px 30px rgba(206,156,253,.45);">
            <div class="flex items-center gap-3">
                <a href="{{ route('admin.categories.index') }}"
                   class="rounded-xl bg-white/20 p-2 backdrop-blur hover:bg-white/30 transition"
                   title="Kembali">
                    <svg class="size-5 text-white" xmlns="http://www.w3.org/2000/svg"
                         fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              d="M15 19l-7-7 7-7" />
                    </svg>
                </a>

                <div>
                    <h1 class="text-3xl font-bold">Edit Category</h1>
                    <p class="text-sm opacity-90 mt-1">
                        Perbarui informasi kategori
                    </p>
                </div>
            </div>
        </div>

        {{-- MAIN CONTENT --}}
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

            {{-- FORM CARD --}}
            <div class="lg:col-span-2">
                <div
                    class="rounded-3xl bg-white overflow-hidden"
                    style="box-shadow:0 10px 30px rgba(206,156,253,.18);">

                    <form
                        navigate-form
                        action="{{ route('admin.categories.update', $category) }}"
                        method="POST">
                        @csrf
                        @method('PUT')

                        <div class="p-8">
                            {{-- FORM HEADER --}}
                            <div class="mb-6 pb-6 border-b" style="border-color:#F3E8FF;">
                                <h2 class="text-lg font-semibold text-gray-800">
                                    Informasi kategori
                                </h2>
                                <p class="text-sm text-gray-500 mt-1">
                                    Pastikan data kategori sudah benar
                                </p>
                            </div>

                            {{-- NAME --}}
                            <div class="space-y-2">
                                <label for="name"
                                       class="block text-sm font-semibold text-gray-700">
                                    Nama kategori 
                                </label>

                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                        <svg class="size-5 text-purple-400"
                                             xmlns="http://www.w3.org/2000/svg"
                                             fill="none" viewBox="0 0 24 24"
                                             stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                  d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
                                        </svg>
                                    </div>

                                    <input
                                        type="text"
                                        id="name"
                                        name="name"
                                        value="{{ old('name', $category->name) }}"
                                        required
                                        placeholder="Contoh: Bug Fix, Fasilitas, Kebersihan"
                                        class="py-3.5 pl-12 pr-4 block w-full rounded-xl text-sm
                                               border transition-all duration-200
                                               @error('name')
                                                   border-rose-300 bg-rose-50 focus:border-rose-400 focus:ring-4 focus:ring-rose-100
                                               @else
                                                   border-gray-200 bg-gray-50 hover:border-purple-300
                                                   focus:border-purple-400 focus:ring-4 focus:ring-purple-100
                                               @enderror">
                                </div>

                                @error('name')
                                    <div class="flex items-center gap-2 text-rose-600 mt-2">
                                        <svg class="size-4" xmlns="http://www.w3.org/2000/svg"
                                             fill="none" viewBox="0 0 24 24"
                                             stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                  d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                                        </svg>
                                        <p class="text-xs font-medium">{{ $message }}</p>
                                    </div>
                                @enderror

                                <p class="text-xs text-gray-500 mt-2 flex items-center gap-1.5">
                                    <svg class="size-3.5" xmlns="http://www.w3.org/2000/svg"
                                         fill="none" viewBox="0 0 24 24"
                                         stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                              d="M13 16h-1v-4h-1m1-4h.01" />
                                    </svg>
                                    Gunakan nama yang konsisten dengan kategori lain
                                </p>
                            </div>
                        </div>

                        {{-- FOOTER --}}
                        <div class="px-8 py-5 flex justify-between border-t"
                             style="background:#FAFAFA;border-color:#F0E7FF;">

                            <a href="{{ route('admin.categories.index') }}"
                               class="px-5 py-2.5 text-sm font-medium rounded-xl
                                      border bg-white text-gray-700 hover:bg-gray-50 transition">
                                Batal
                            </a>

                            <button type="submit"
                                    class="px-6 py-2.5 rounded-xl text-sm font-semibold text-white
                                           shadow-md hover:shadow-lg active:scale-[0.98] transition"
                                    style="background:#CE9CFD;">
                                Simpan Perubahan
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            {{-- INFO CARD --}}
            <div class="lg:col-span-1">
                <div class="rounded-2xl p-6 h-full border"
                     style="background:#FAF5FF;border-color:#E9D5FF;">
                    <h3 class="text-sm font-semibold text-purple-700 mb-3">
                        Tips
                    </h3>

                    <ul class="text-xs text-gray-600 space-y-2">
                        <li>• Perubahan akan langsung diterapkan</li>
                        <li>• Gunakan nama yang mudah dipahami</li>
                        <li>• Hindari duplikasi kategori</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    @fluxScripts
</x-layouts.app>
