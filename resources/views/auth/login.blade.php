<x-guest-layout>
    <x-auth-session-status class="mb-4 rounded-xl bg-green-50 p-3 text-sm font-semibold text-green-700" :status="session('status')" />

    <div class="mb-8">
        <p class="text-sm font-bold uppercase tracking-wide text-blue-600">Chào mừng trở lại</p>
        <h2 class="mt-2 text-2xl font-extrabold text-gray-900">Đăng nhập tài khoản</h2>
        <p class="mt-2 text-sm text-gray-500">Tiếp tục quản lý dữ liệu đánh giá và phân tích AI.</p>
    </div>

    <form method="POST" action="{{ route('login') }}" class="space-y-5">
        @csrf

        <div>
            <label for="email" class="mb-2 block text-sm font-bold text-gray-700">Email</label>
            <input id="email" class="w-full rounded-2xl border border-gray-200 bg-gray-50 px-4 py-3 text-gray-900 outline-none transition focus:border-blue-500 focus:bg-white focus:ring-4 focus:ring-blue-500/15" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" placeholder="email@example.com" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div>
            <label for="password" class="mb-2 block text-sm font-bold text-gray-700">Mật khẩu</label>
            <input id="password" class="w-full rounded-2xl border border-gray-200 bg-gray-50 px-4 py-3 text-gray-900 outline-none transition focus:border-blue-500 focus:bg-white focus:ring-4 focus:ring-blue-500/15" type="password" name="password" required autocomplete="current-password" placeholder="••••••••" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div>
            <label for="role" class="mb-2 block text-sm font-bold text-gray-700">Vai trò</label>
            <select id="role" name="role" class="w-full rounded-2xl border border-gray-200 bg-gray-50 px-4 py-3 text-gray-900 outline-none transition focus:border-blue-500 focus:bg-white focus:ring-4 focus:ring-blue-500/15" required>
                <option value="buyer" {{ old('role') == 'buyer' ? 'selected' : '' }}>Người mua</option>
                <option value="seller" {{ old('role') == 'seller' ? 'selected' : '' }}>Người bán</option>
            </select>
            <x-input-error :messages="$errors->get('role')" class="mt-2" />
        </div>

        <div class="flex items-center justify-between">
            <label for="remember_me" class="inline-flex items-center gap-2 text-sm font-semibold text-gray-600">
                <input id="remember_me" type="checkbox" class="rounded border-gray-300 text-blue-600 focus:ring-blue-500" name="remember">
                Ghi nhớ đăng nhập
            </label>

            @if (Route::has('password.request'))
                <a class="text-sm font-bold text-blue-600 hover:text-blue-700" href="{{ route('password.request') }}">Quên mật khẩu?</a>
            @endif
        </div>

        <button type="submit" class="w-full rounded-2xl bg-gradient-to-r from-blue-600 to-violet-600 px-4 py-3 font-extrabold text-white shadow-lg shadow-blue-500/25 transition hover:-translate-y-0.5 hover:shadow-xl">
            Đăng nhập
        </button>

        <p class="text-center text-sm text-gray-500">
            Chưa có tài khoản?
            <a href="{{ route('register') }}" class="font-extrabold text-blue-600 hover:text-blue-700">Đăng ký ngay</a>
        </p>
    </form>
</x-guest-layout>
