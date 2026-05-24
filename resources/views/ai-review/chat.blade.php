<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="text-sm font-bold uppercase tracking-wide text-blue-600 dark:text-blue-400">Trợ lý Groq</p>
                <h2 class="text-2xl font-extrabold text-gray-900 dark:text-white">Trợ lý AI đánh giá</h2>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Hỏi AI về các bình luận đã thu thập của sản phẩm.</p>
            </div>
            <a href="{{ route('dashboard') }}" class="ui-button ui-button-soft">Về bảng điều khiển</a>
        </div>
    </x-slot>

    <div class="app-container">
        <section class="ui-card mx-auto p-5 sm:p-6">
            <div class="mx-auto mb-6 grid max-w-4xl gap-4 md:grid-cols-3">
                <div class="stat-card">
                    <p class="text-xs font-bold text-gray-500">Mã sản phẩm</p>
                    <p class="mt-1 text-xl font-extrabold text-blue-600">{{ $productId }}</p>
                </div>
                <div class="stat-card">
                    <p class="text-xs font-bold text-gray-500">Mã gian hàng</p>
                    <p class="mt-1 text-xl font-extrabold text-blue-600">{{ $shopId ?? 0 }}</p>
                </div>
                <div class="stat-card">
                    <p class="text-xs font-bold text-gray-500">Gian hàng</p>
                    <p class="mt-1 truncate text-xl font-extrabold text-gray-900 dark:text-white">{{ $shopName ?? 'Chưa có dữ liệu' }}</p>
                </div>
            </div>

            <div class="mx-auto max-w-4xl rounded-2xl border border-blue-100 bg-blue-50 p-4 text-center text-sm font-semibold text-blue-700 dark:border-blue-900/50 dark:bg-blue-950/30 dark:text-blue-200">
                Nhấn biểu tượng robot ở góc phải dưới màn hình để mở trợ lý AI đánh giá.
            </div>

            @include('ai-review._chat-panel', [
                'productId' => $productId,
                'shopId' => $shopId,
                'productDbId' => $product->id,
                'shopName' => $shopName,
            ])
        </section>
    </div>
</x-app-layout>
