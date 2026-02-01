<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
<head>
    @include('partials.head')
</head>

<body class="min-h-screen bg-zinc-100 dark:bg-zinc-800">

<flux:sidebar
    sticky
    collapsible="mobile"
    class="border-e border-zinc-200 bg-white dark:border-zinc-700 dark:bg-zinc-900">

    <flux:sidebar.nav>
        <flux:sidebar.group
            :heading="__('Platform')"
            class="grid gap-1 px-2">

            {{-- ================= ADMIN ================= --}}
            @if(auth()->user()->access_type == \App\Constants\UserConst::ADMIN)

                <flux:sidebar.item
                    icon="home"
                    :href="route('admin.dashboard')"
                    :current="request()->routeIs('admin.dashboard')"
                    wire:navigate
                    class="group rounded-2xl px-4 py-2.5 text-sm font-medium
                           transition-all duration-200
                           hover:bg-zinc-100 dark:hover:bg-zinc-800
                           data-[active=true]:bg-[#CE9CFD]/20
                           data-[active=true]:text-[#7C3AED]">
                    Beranda
                </flux:sidebar.item>

                <flux:sidebar.item
                    icon="building-library"
                    :href="route('admin.classrooms.index')"
                    :current="request()->routeIs('admin.classrooms.*')"
                    wire:navigate
                    class="group rounded-2xl px-4 py-2.5 text-sm font-medium
                           transition-all duration-200
                           hover:bg-zinc-100 dark:hover:bg-zinc-800
                           data-[active=true]:bg-[#CE9CFD]/20
                           data-[active=true]:text-[#7C3AED]">
                    Ruang Kelas
                </flux:sidebar.item>

                <flux:sidebar.item
                    icon="user"
                    :href="route('admin.students.index')"
                    :current="request()->routeIs('admin.students.*')"
                    wire:navigate
                    class="group rounded-2xl px-4 py-2.5 text-sm font-medium
                           transition-all duration-200
                           hover:bg-zinc-100 dark:hover:bg-zinc-800
                           data-[active=true]:bg-[#CE9CFD]/20
                           data-[active=true]:text-[#7C3AED]">
                    Siswa
                </flux:sidebar.item>

                <flux:sidebar.item
                    icon="tag"
                    :href="route('admin.categories.index')"
                    :current="request()->routeIs('admin.categories.*')"
                    wire:navigate
                    class="group rounded-2xl px-4 py-2.5 text-sm font-medium
                           transition-all duration-200
                           hover:bg-zinc-100 dark:hover:bg-zinc-800
                           data-[active=true]:bg-[#CE9CFD]/20
                           data-[active=true]:text-[#7C3AED]">
                    Kategori
                </flux:sidebar.item>

                <flux:sidebar.item
                    icon="inbox"
                    :href="route('admin.aspirations.index')"
                    :current="request()->routeIs('admin.aspirations.*')"
                    wire:navigate
                    class="group rounded-2xl px-4 py-2.5 text-sm font-medium
                           transition-all duration-200
                           hover:bg-zinc-100 dark:hover:bg-zinc-800
                           data-[active=true]:bg-[#CE9CFD]/20
                           data-[active=true]:text-[#7C3AED]">
                    Aspirasi
                </flux:sidebar.item>

            @endif

            {{-- ================= STUDENT ================= --}}
            @if(auth()->user()->access_type == \App\Constants\UserConst::STUDENT)

                <flux:sidebar.item
                    icon="home"
                    :href="route('student.dashboard')"
                    :current="request()->routeIs('student.dashboard')"
                    wire:navigate
                    class="group rounded-2xl px-4 py-2.5 text-sm font-medium
                           transition-all duration-200
                           hover:bg-zinc-100 dark:hover:bg-zinc-800
                           data-[active=true]:bg-[#CE9CFD]/20
                           data-[active=true]:text-[#7C3AED]">
                    Beranda
                </flux:sidebar.item>

                <flux:sidebar.item
                    icon="chat-bubble-left-right"
                    :href="route('student.complaints.index')"
                    :current="request()->routeIs('student.complaints.*')"
                    wire:navigate
                    class="group rounded-2xl px-4 py-2.5 text-sm font-medium
                           transition-all duration-200
                           hover:bg-zinc-100 dark:hover:bg-zinc-800
                           data-[active=true]:bg-[#CE9CFD]/20
                           data-[active=true]:text-[#7C3AED]">
                    Komplain
                </flux:sidebar.item>

            @endif

        </flux:sidebar.group>
    </flux:sidebar.nav>

    <flux:spacer />

    <x-desktop-user-menu
        class="hidden lg:block border-t border-zinc-200 dark:border-zinc-700"
        :name="auth()->user()->name" />

</flux:sidebar>

{{-- ================= MOBILE HEADER ================= --}}
<flux:header
    class="lg:hidden border-b border-zinc-200 dark:border-zinc-700 bg-white dark:bg-zinc-900">

    <flux:sidebar.toggle class="lg:hidden" icon="bars-2" inset="left" />

    <flux:spacer />

    <flux:dropdown position="top" align="end">
        <flux:profile
            :initials="auth()->user()->initials()"
            icon-trailing="chevron-down" />

        <flux:menu
            class="w-60 rounded-2xl border border-zinc-200 dark:border-zinc-700
                   bg-white dark:bg-zinc-900 shadow-xl">

            <flux:menu.radio.group>
                <div class="p-3">
                    <div class="flex items-center gap-3">
                        <flux:avatar
                            :name="auth()->user()->name"
                            :initials="auth()->user()->initials()" />

                        <div class="flex-1 truncate">
                            <flux:heading class="truncate text-sm font-semibold">
                                {{ auth()->user()->name }}
                            </flux:heading>
                            <flux:text class="truncate text-xs text-zinc-500">
                                {{ auth()->user()->email }}
                            </flux:text>
                        </div>
                    </div>
                </div>
            </flux:menu.radio.group>

            <flux:menu.separator />

            <flux:menu.item
                :href="route('profile.edit')"
                icon="cog"
                wire:navigate>
                Settings
            </flux:menu.item>

            <flux:menu.separator />

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <flux:menu.item
                    as="button"
                    type="submit"
                    icon="arrow-right-start-on-rectangle"
                    class="w-full text-red-600 hover:bg-red-50 dark:hover:bg-red-900/20">
                    Log Out
                </flux:menu.item>
            </form>

        </flux:menu>
    </flux:dropdown>
</flux:header>


{{ $slot }}

@fluxScripts
</body>
</html>
