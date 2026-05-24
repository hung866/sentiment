<x-guest-layout>
    <div style="text-align: center; padding: 2rem 0;">
        <h2 style="font-size: 1.5rem; font-weight: bold; color: #1f2937; margin-bottom: 1.5rem;">
            Chào mừng đến với Comment-Sentiment
        </h2>
        <p style="color: #4b5563; font-size: 1.125rem; margin-bottom: 2rem; line-height: 1.5;">
            Vui lòng đăng nhập để bắt đầu phân tích bình luận và sử dụng các tính năng AI.
        </p>

        <div style="display: flex; flex-direction: column; gap: 1rem; align-items: center; justify-content: center;">
            @auth
                <a href="{{ url('/dashboard') }}" style="display: inline-flex; justify-content: center; align-items: center; padding: 0.75rem 1.5rem; border-radius: 0.75rem; color: white; background-color: #4f46e5; text-decoration: none; font-weight: 500; width: 100%; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
                    Đi tới bảng điều khiển
                </a>
            @else
                <a href="{{ route('login') }}" style="display: inline-flex; justify-content: center; align-items: center; padding: 0.75rem 1.5rem; border-radius: 0.75rem; color: white; background: linear-gradient(to right, #4f46e5, #9333ea); text-decoration: none; font-weight: 500; width: 100%; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
                    Đăng nhập
                </a>
                
                @if (Route::has('register'))
                    <a href="{{ route('register') }}" style="display: inline-flex; justify-content: center; align-items: center; padding: 0.75rem 1.5rem; border-radius: 0.75rem; color: #374151; background-color: white; border: 1px solid #d1d5db; text-decoration: none; font-weight: 500; width: 100%; box-shadow: 0 1px 2px rgba(0,0,0,0.05); margin-top: 0.5rem;">
                        Đăng ký
                    </a>
                @endif
            @endauth
        </div>
    </div>
</x-guest-layout>
