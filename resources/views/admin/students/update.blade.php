<x-layouts.app :title="__('Edit Siswa')">
    <div class="flex h-full w-full flex-1 flex-col gap-6">
        @include('partials.head')

        <div class="w-full">
            <x-alert />
        </div>

        {{-- HEADER --}}
        <div
            class="rounded-3xl p-8 text-white"
            style="background: linear-gradient(135deg, #CE9CFD, #E4C7FF); box-shadow: 0 10px 30px rgba(231, 210, 250, 0.6);">
            <div class="flex items-center gap-3">
                <a href="{{ route('admin.students.index') }}"
                   class="rounded-xl bg-white/20 p-2 backdrop-blur-sm hover:bg-white/30 transition-all duration-200"
                   title="Kembali">
                    <svg class="size-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none"
                         viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
                    </svg>
                </a>
                <div>
                    <h1 class="text-3xl font-bold">Edit Siswa</h1>
                    <p class="mt-1 opacity-90 text-sm">
                        Perbarui data siswa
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

                    <form action="{{ route('admin.students.update', $student) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="p-8">
                            {{-- FORM HEADER --}}
                            <div class="mb-6 pb-6 border-b" style="border-color: #F3E8FF;">
                                <h2 class="text-lg font-semibold text-gray-800">
                                    Informasi Siswa
                                </h2>
                                <p class="text-sm text-gray-500 mt-1">
                                    Pastikan data siswa sudah benar
                                </p>
                            </div>

                            <div class="space-y-5">

                                {{-- NAMA --}}
                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                                        Nama Siswa 
                                    </label>
                                    <input type="text" name="name"
                                        value="{{ old('name', $student->user->name) }}"
                                        class="py-3.5 px-4 block w-full rounded-xl text-sm
                                               border border-gray-200 bg-gray-50
                                               focus:border-purple-400 focus:ring-4 focus:ring-purple-100
                                               transition-all"
                                        required>
                                    @error('name')
                                        <p class="text-xs text-rose-600 mt-2">{{ $message }}</p>
                                    @enderror
                                </div>

                                {{-- EMAIL --}}
                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                                        Email 
                                    </label>
                                    <input type="email" name="email"
                                        value="{{ old('email', $student->user->email) }}"
                                        class="py-3.5 px-4 block w-full rounded-xl text-sm
                                               border border-gray-200 bg-gray-50
                                               focus:border-purple-400 focus:ring-4 focus:ring-purple-100
                                               transition-all"
                                        required>
                                    @error('email')
                                        <p class="text-xs text-rose-600 mt-2">{{ $message }}</p>
                                    @enderror
                                </div>

                                {{-- KELAS --}}
                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                                        Kelas 
                                    </label>
                                    <select name="classroom_id" required
                                        class="py-3.5 px-4 block w-full rounded-xl text-sm
                                               border border-gray-200 bg-gray-50
                                               focus:border-purple-400 focus:ring-4 focus:ring-purple-100
                                               transition-all">
                                        @foreach ($classrooms as $classroom)
                                            <option value="{{ $classroom->id }}"
                                                {{ old('classroom_id', $student->classroom_id) == $classroom->id ? 'selected' : '' }}>
                                                {{ $classroom->class_name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('classroom_id')
                                        <p class="text-xs text-rose-600 mt-2">{{ $message }}</p>
                                    @enderror
                                </div>

                                {{-- NISN --}}
                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                                        NISN 
                                    </label>
                                    <input type="text" name="nisn"
                                        value="{{ old('nisn', $student->nisn) }}"
                                        class="py-3.5 px-4 block w-full rounded-xl text-sm
                                               border border-gray-200 bg-gray-50
                                               focus:border-purple-400 focus:ring-4 focus:ring-purple-100
                                               transition-all"
                                        required>
                                    @error('nisn')
                                        <p class="text-xs text-rose-600 mt-2">{{ $message }}</p>
                                    @enderror
                                </div>

                            </div>
                        </div>

                        {{-- FOOTER --}}
                        <div class="px-8 py-5 flex items-center justify-between border-t"
                             style="background: #FAFAFA; border-color: #F0E7FF;">

                            <a href="{{ route('admin.students.index') }}"
                               class="py-2.5 px-5 rounded-xl text-sm font-medium
                                      border bg-white text-gray-700
                                      hover:bg-gray-50 transition-all">
                                Batal
                            </a>

                            <button type="submit"
                                class="py-2.5 px-6 rounded-xl text-sm font-semibold text-white
                                       shadow-md hover:shadow-lg active:scale-[0.98]
                                       transition-all"
                                style="background: linear-gradient(135deg, #CE9CFD, #E4C7FF);">
                                Simpan Perubahan
                            </button>
                        </div>

                    </form>
                </div>
            </div>

            {{-- INFO CARD --}}
            <div class="lg:col-span-1">
                <div class="rounded-2xl p-6 h-full"
                     style="background: linear-gradient(135deg, #FDFBFF, #F9F5FF); border: 1px solid #E9D5FF;">
                    <h3 class="text-sm font-semibold mb-3" style="color:#6B21A8">
                        Tips Data Siswa
                    </h3>
                    <ul class="text-xs text-gray-600 space-y-2">
                        <li>• Pastikan email aktif & valid</li>
                        <li>• NISN harus unik</li>
                        <li>• Kelas sesuai data akademik</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    @fluxScripts
</x-layouts.app>
