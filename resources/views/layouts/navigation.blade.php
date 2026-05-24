<nav x-data="{ open: false }" class="sticky top-0 z-40 border-b border-gray-200/80 bg-white/90 backdrop-blur-xl dark:bg-gray-900/90 dark:border-gray-700">
    <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
        <div class="flex h-16 items-center justify-between">
            <div class="flex items-center gap-8">
                <a href="{{ route('dashboard') }}" class="flex items-center gap-3">
                    <div class="flex h-10 w-10 items-center justify-center rounded-2xl bg-gradient-to-br from-blue-600 to-violet-600 text-white shadow-md">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 3v18m7-14v10M5 9v6" />
                        </svg>
                    </div>
                    <div class="hidden sm:block">
                        <p class="text-sm font-extrabold text-gray-900 dark:text-white">Phân tích đánh giá</p>
                        <p class="text-xs text-gray-500 dark:text-gray-400">Tiki & Lazada</p>
                    </div>
                </a>

                <div class="hidden items-center gap-2 sm:flex">
                    <a href="{{ route('dashboard') }}" class="rounded-full px-4 py-2 text-sm font-bold transition {{ request()->routeIs('dashboard') ? 'bg-blue-600 text-white shadow-md' : 'text-gray-600 hover:bg-gray-100 hover:text-gray-900 dark:text-gray-300 dark:hover:bg-gray-800 dark:hover:text-white' }}">
                        Bảng điều khiển
                    </a>
                    <a href="{{ route('summary.index') }}" class="rounded-full px-4 py-2 text-sm font-bold transition {{ request()->routeIs('summary.*') ? 'bg-blue-600 text-white shadow-md' : 'text-gray-600 hover:bg-gray-100 hover:text-gray-900 dark:text-gray-300 dark:hover:bg-gray-800 dark:hover:text-white' }}">
                        Tóm tắt
                    </a>
                </div>
            </div>

            <div class="hidden items-center gap-3 sm:flex">
                <div class="text-right">
                    <p class="text-sm font-bold text-gray-900 dark:text-white">{{ Auth::user()->name }}</p>
                    <p class="text-xs text-gray-500 dark:text-gray-400">{{ (Auth::user()->role ?? 'user') === 'seller' ? 'Người bán' : 'Người mua' }}</p>
                </div>

                <x-dropdown align="right" width="56">
                    <x-slot name="trigger">
                        <button class="inline-flex h-11 w-11 items-center justify-center rounded-2xl border border-gray-200 bg-white text-gray-600 shadow-sm transition hover:border-blue-200 hover:bg-blue-50 hover:text-blue-700 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-200 dark:hover:bg-gray-700">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <div class="px-4 py-3">
                            <p class="text-sm font-bold text-gray-900 dark:text-gray-100">{{ Auth::user()->name }}</p>
                            <p class="truncate text-xs text-gray-500 dark:text-gray-400">{{ Auth::user()->email }}</p>
                        </div>

                        <div class="border-t border-gray-100 dark:border-gray-700"></div>

                        <x-dropdown-link :href="route('profile.edit')">Hồ sơ</x-dropdown-link>

                        <button onclick="toggleDarkMode()" class="block w-full px-4 py-2 text-start text-sm font-semibold text-gray-700 transition hover:bg-gray-100 dark:text-gray-300 dark:hover:bg-gray-800">
                            Chế độ tối
                        </button>

                        <div class="px-4 py-3">
                            <p class="mb-2 text-xs font-extrabold uppercase tracking-wide text-gray-400">Cỡ chữ</p>
                            <div class="grid grid-cols-3 gap-2">
                                <button onclick="setFontSize('small-font')" class="rounded-lg bg-gray-100 px-2 py-1 text-sm font-bold text-gray-700 hover:bg-gray-200 dark:bg-gray-700 dark:text-gray-200">Nhỏ</button>
                                <button onclick="setFontSize('medium-font')" class="rounded-lg bg-gray-100 px-2 py-1 text-sm font-bold text-gray-700 hover:bg-gray-200 dark:bg-gray-700 dark:text-gray-200">Vừa</button>
                                <button onclick="setFontSize('large-font')" class="rounded-lg bg-gray-100 px-2 py-1 text-sm font-bold text-gray-700 hover:bg-gray-200 dark:bg-gray-700 dark:text-gray-200">Lớn</button>
                            </div>
                        </div>

                        <div class="px-4 py-3">
                            <p class="mb-2 text-xs font-extrabold uppercase tracking-wide text-gray-400">Ngôn ngữ</p>
                            <div class="flex gap-2">
                                <button onclick="setLanguage('vi')" class="flex-1 rounded-lg bg-blue-50 px-2 py-1 text-sm font-bold text-blue-700 hover:bg-blue-100">VI</button>
                                <button onclick="setLanguage('en')" class="flex-1 rounded-lg bg-gray-100 px-2 py-1 text-sm font-bold text-gray-700 hover:bg-gray-200 dark:bg-gray-700 dark:text-gray-200">TA</button>
                            </div>
                        </div>

                        <div class="border-t border-gray-100 dark:border-gray-700"></div>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <x-dropdown-link :href="route('logout')" onclick="event.preventDefault(); this.closest('form').submit();" class="font-bold text-red-600 dark:text-red-400">
                                Đăng xuất
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>

            <button @click="open = ! open" class="inline-flex items-center justify-center rounded-xl p-2 text-gray-500 hover:bg-gray-100 dark:text-gray-300 dark:hover:bg-gray-800 sm:hidden">
                <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                    <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                    <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>
    </div>

    <div :class="{'block': open, 'hidden': ! open}" class="hidden border-t border-gray-200 bg-white px-4 py-4 dark:border-gray-700 dark:bg-gray-900 sm:hidden">
        <div class="space-y-2">
            <a href="{{ route('dashboard') }}" class="block rounded-xl px-4 py-3 font-bold {{ request()->routeIs('dashboard') ? 'bg-blue-600 text-white' : 'text-gray-700 dark:text-gray-200' }}">Bảng điều khiển</a>
            <a href="{{ route('summary.index') }}" class="block rounded-xl px-4 py-3 font-bold {{ request()->routeIs('summary.*') ? 'bg-blue-600 text-white' : 'text-gray-700 dark:text-gray-200' }}">Tóm tắt</a>
            <a href="{{ route('profile.edit') }}" class="block rounded-xl px-4 py-3 font-bold text-gray-700 dark:text-gray-200">Hồ sơ</a>
            <button onclick="toggleDarkMode()" class="block w-full rounded-xl px-4 py-3 text-left font-bold text-gray-700 dark:text-gray-200">Chế độ tối</button>
            <div class="grid grid-cols-3 gap-2 px-4">
                <button onclick="setFontSize('small-font')" class="rounded-lg bg-gray-100 px-2 py-2 text-sm font-bold dark:bg-gray-800 dark:text-gray-200">Nhỏ</button>
                <button onclick="setFontSize('medium-font')" class="rounded-lg bg-gray-100 px-2 py-2 text-sm font-bold dark:bg-gray-800 dark:text-gray-200">Vừa</button>
                <button onclick="setFontSize('large-font')" class="rounded-lg bg-gray-100 px-2 py-2 text-sm font-bold dark:bg-gray-800 dark:text-gray-200">Lớn</button>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <a href="{{ route('logout') }}" onclick="event.preventDefault(); this.closest('form').submit();" class="block rounded-xl px-4 py-3 font-bold text-red-600">Đăng xuất</a>
            </form>
        </div>
    </div>
</nav>
