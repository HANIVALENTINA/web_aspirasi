<x-layouts.app :title="__('Edit Classroom')">
    <div class="flex h-full w-full flex-1 flex-col gap-6">
        @include('partials.head')
        
        <div class="w-full">
            <x-alert />
        </div>

        {{-- HEADER --}}
        <div
            class="rounded-3xl p-8 text-white"
            style="background: linear-gradient(135deg, #CE9CFD, #CE9CFD); box-shadow: 0 10px 30px rgba(231, 210, 250, 0.6);">
            <div class="flex items-center gap-3">
                <a href="{{ route('admin.classrooms.index') }}"
                   class="rounded-xl bg-white/20 p-2 backdrop-blur-sm hover:bg-white/30 transition-all duration-200"
                   title="Kembali">
                    <svg class="size-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none"
                         viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
                    </svg>
                </a>
                <div>
                    <h1 class="text-3xl font-bold">Edit kelas</h1>
                    <p class="mt-1 opacity-90 text-sm">
                        Perbarui data kelas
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
                    style="box-shadow: 0 10px 30px rgba(206, 156, 253, 0.15);">
                    
                    <form id="edit-form" navigate-form action="{{ route('admin.classrooms.update', $classroom) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="p-8">
                            {{-- Form Header --}}
                            <div class="mb-6 pb-6 border-b" style="border-color: #F3E8FF;">
                                <h2 class="text-lg font-semibold text-gray-800">Informasi Kelas</h2>
                                <p class="text-sm text-gray-500 mt-1">Perbarui data kelas dengan benar</p>
                            </div>

                            {{-- Nama Kelas Field --}}
                            <div class="space-y-2">
                                <label for="class_name" 
                                       class="block text-sm font-semibold text-gray-700">
                                    Nama Kelas 
                                </label>
                                
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                        <svg class="size-5 text-purple-400" xmlns="http://www.w3.org/2000/svg" 
                                             fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" 
                                                  d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
                                        </svg>
                                    </div>
                                    
                                    <input type="text" 
                                           id="class_name" 
                                           name="class_name" 
                                           value="{{ old('class_name', $classroom->class_name) }}"
                                           class="py-3.5 pl-12 pr-4 block w-full rounded-xl text-sm
                                                  border focus:outline-none transition-all duration-200
                                                  @error('class_name') 
                                                      border-rose-300 focus:border-rose-400 focus:ring-4 focus:ring-rose-100
                                                      bg-rose-50/50
                                                  @else
                                                      border-gray-200 focus:border-purple-400 focus:ring-4 focus:ring-purple-100
                                                      hover:border-purple-300 bg-gray-50
                                                  @enderror"
                                           placeholder="Contoh: X RPL 1" 
                                           required>
                                </div>
                                
                                @error('class_name')
                                    <div class="flex items-center gap-2 mt-2 text-rose-600">
                                        <svg class="size-4 flex-shrink-0" xmlns="http://www.w3.org/2000/svg" 
                                             fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" 
                                                  d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                                        </svg>
                                        <p class="text-xs font-medium">{{ $message }}</p>
                                    </div>
                                @enderror

                                <p class="text-xs text-gray-500 flex items-center gap-1.5 mt-2">
                                    <svg class="size-3.5" xmlns="http://www.w3.org/2000/svg" fill="none" 
                                         viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" 
                                              d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                    Masukkan nama kelas dengan format yang jelas
                                </p>
                            </div>
                        </div>

                        {{-- FOOTER ACTIONS --}}
                        <div class="px-8 py-5 flex items-center justify-between gap-4 border-t"
                             style="background: #FAFAFA; border-color: #F0E7FF;">
                            
                            <a navigate 
                               href="{{ route('admin.classrooms.index') }}"
                               class="py-2.5 px-5 inline-flex items-center justify-center gap-2 
                                      text-sm font-medium rounded-xl
                                      border bg-white text-gray-700
                                      hover:bg-gray-50
                                      transition-all duration-200"
                               style="border-color: #E5E7EB;">
                                <svg class="size-4" xmlns="http://www.w3.org/2000/svg" fill="none" 
                                     viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                                </svg>
                                Batal
                            </a>
                            
                            <button type="submit"
                                    class="py-2.5 px-6 inline-flex items-center justify-center gap-2 
                                           text-sm font-semibold rounded-xl
                                           text-white shadow-md
                                           hover:shadow-lg active:scale-[0.98]
                                           transition-all duration-200 cursor-pointer"
                                    style="background: linear-gradient(135deg, #CE9CFD, #CE9CFD);">
                                <svg class="size-4" xmlns="http://www.w3.org/2000/svg" fill="none" 
                                     viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" 
                                          d="M5 13l4 4L19 7" />
                                </svg>
                                Simpan Perubahan
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            {{-- INFO CARD (RIGHT SIDE) --}}
            <div class="lg:col-span-1">
                <div class="rounded-2xl p-6 h-full"
                     style="background: linear-gradient(135deg, #FDFBFF, #F9F5FF); border: 1px solid #E9D5FF;">
                    <div class="flex flex-col h-full">
                        <div class="flex items-center gap-3 mb-4">
                            <div class="flex items-center justify-center size-11 rounded-xl flex-shrink-0"
                                 style="background: linear-gradient(135deg, #CE9CFD, #E4C7FF);">
                                <svg class="size-5 text-white" xmlns="http://www.w3.org/2000/svg" 
                                     fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" 
                                          d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                </svg>
                            </div>
                            <h3 class="text-sm font-semibold" style="color: #6B21A8;">
                                Panduan Edit
                            </h3>
                        </div>
                        
                        <ul class="text-xs text-gray-600 space-y-2.5">
                            <li class="flex items-start gap-2">
                                <span class="text-purple-500 mt-0.5 flex-shrink-0">•</span>
                                <span>Pastikan format nama kelas tetap konsisten</span>
                            </li>
                            <li class="flex items-start gap-2">
                                <span class="text-purple-500 mt-0.5 flex-shrink-0">•</span>
                                <span>Perubahan akan mempengaruhi semua data terkait</span>
                            </li>
                            <li class="flex items-start gap-2">
                                <span class="text-purple-500 mt-0.5 flex-shrink-0">•</span>
                                <span>Gunakan format: <strong>Tingkat + Jurusan + Nomor</strong></span>
                            </li>
                            <li class="flex items-start gap-2">
                                <span class="text-purple-500 mt-0.5 flex-shrink-0">•</span>
                                <span>Contoh: X RPL 1, XI TKJ 2, XII MM 1</span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

</x-layouts.app>