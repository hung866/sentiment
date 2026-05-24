<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="text-sm font-bold uppercase tracking-wide text-blue-600 dark:text-blue-400">Cài đặt</p>
            <h2 class="text-2xl font-extrabold text-gray-900 dark:text-white">Hồ sơ tài khoản</h2>
            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Quản lý thông tin cá nhân, mật khẩu và tùy chọn tài khoản.</p>
        </div>
    </x-slot>

    <div class="app-container">
        <div class="grid gap-6 lg:grid-cols-[.8fr_1.2fr]">
            <aside class="ui-card h-fit p-6">
                <div class="flex items-center gap-4">
                    <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-gradient-to-br from-blue-600 to-violet-600 text-xl font-extrabold text-white shadow-lg">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </div>
                    <div class="min-w-0">
                        <h3 class="truncate font-extrabold text-gray-900 dark:text-white">{{ auth()->user()->name }}</h3>
                        <p class="truncate text-sm text-gray-500 dark:text-gray-400">{{ auth()->user()->email }}</p>
                    </div>
                </div>
                <div class="mt-5 rounded-2xl bg-gray-50 p-4 dark:bg-gray-800">
                    <p class="text-xs font-bold uppercase tracking-wide text-gray-400">Vai trò</p>
                    <p class="mt-1 font-extrabold text-blue-600">{{ (auth()->user()->role ?? 'user') === 'seller' ? 'Người bán' : 'Người mua' }}</p>
                </div>
            </aside>

            <div class="space-y-6">
                <div class="ui-card p-5 sm:p-6">
                    @include('profile.partials.update-profile-information-form')
                </div>

                <div class="ui-card p-5 sm:p-6">
                    @include('profile.partials.update-password-form')
                </div>

                <div class="ui-card p-5 sm:p-6">
                    @include('profile.partials.delete-user-form')
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
