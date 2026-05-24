<x-guest-layout>
    <div class="mb-8">
        <p class="text-sm font-bold uppercase tracking-wide text-blue-600">Tạo tài khoản</p>
        <h2 class="mt-2 text-2xl font-extrabold text-gray-900">Tạo tài khoản mới</h2>
        <p class="mt-2 text-sm text-gray-500">Chọn vai trò người mua hoặc người bán để sử dụng đúng trải nghiệm.</p>
    </div>

    <form method="POST" action="{{ route('register') }}" class="space-y-5">
        @csrf

        <div>
            <label for="name" class="mb-2 block text-sm font-bold text-gray-700">Họ và tên</label>
            <input id="name" class="w-full rounded-2xl border border-gray-200 bg-gray-50 px-4 py-3 text-gray-900 outline-none transition focus:border-blue-500 focus:bg-white focus:ring-4 focus:ring-blue-500/15" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" placeholder="Nguyễn Văn A" />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <div>
            <label for="email" class="mb-2 block text-sm font-bold text-gray-700">Email</label>
            <input id="email" class="w-full rounded-2xl border border-gray-200 bg-gray-50 px-4 py-3 text-gray-900 outline-none transition focus:border-blue-500 focus:bg-white focus:ring-4 focus:ring-blue-500/15" type="email" name="email" :value="old('email')" required autocomplete="username" placeholder="email@example.com" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <label for="password" class="mb-2 block text-sm font-bold text-gray-700">Mật khẩu</label>
                <input id="password" class="w-full rounded-2xl border border-gray-200 bg-gray-50 px-4 py-3 text-gray-900 outline-none transition focus:border-blue-500 focus:bg-white focus:ring-4 focus:ring-blue-500/15" type="password" name="password" required autocomplete="new-password" placeholder="••••••••" />
                <x-input-error :messages="$errors->get('password')" class="mt-2" />
            </div>

            <div>
                <label for="password_confirmation" class="mb-2 block text-sm font-bold text-gray-700">Nhập lại mật khẩu</label>
                <input id="password_confirmation" class="w-full rounded-2xl border border-gray-200 bg-gray-50 px-4 py-3 text-gray-900 outline-none transition focus:border-blue-500 focus:bg-white focus:ring-4 focus:ring-blue-500/15" type="password" name="password_confirmation" required autocomplete="new-password" placeholder="••••••••" />
                <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
            </div>
        </div>

        <div>
            <label for="role" class="mb-2 block text-sm font-bold text-gray-700">Vai trò</label>
            <select id="role" name="role" class="w-full rounded-2xl border border-gray-200 bg-gray-50 px-4 py-3 text-gray-900 outline-none transition focus:border-blue-500 focus:bg-white focus:ring-4 focus:ring-blue-500/15" required>
                <option value="buyer" {{ old('role') == 'buyer' ? 'selected' : '' }}>Người mua</option>
                <option value="seller" {{ old('role') == 'seller' ? 'selected' : '' }}>Người bán</option>
            </select>
            <x-input-error :messages="$errors->get('role')" class="mt-2" />
        </div>

        <button type="submit" class="w-full rounded-2xl bg-gradient-to-r from-blue-600 to-violet-600 px-4 py-3 font-extrabold text-white shadow-lg shadow-blue-500/25 transition hover:-translate-y-0.5 hover:shadow-xl">
            Đăng ký tài khoản
        </button>

        <p class="text-center text-sm text-gray-500">
            Đã có tài khoản?
            <a href="{{ route('login') }}" class="font-extrabold text-blue-600 hover:text-blue-700">Đăng nhập</a>
        </p>
    </form>
</x-guest-layout>
