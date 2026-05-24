<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="text-sm font-bold uppercase tracking-wide text-blue-600 dark:text-blue-400">Tóm tắt</p>
                <h2 class="text-2xl font-extrabold text-gray-900 dark:text-white">Danh sách sản phẩm đã crawl</h2>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Chọn sản phẩm để xem hoặc tạo phân tích cảm xúc bằng Gemini.</p>
            </div>
            <a href="{{ route('dashboard') }}" class="ui-button ui-button-soft">Về bảng điều khiển</a>
        </div>
    </x-slot>

    <div class="app-container">
        <section class="ui-card p-5 sm:p-6">
            @if($products->isEmpty())
                <div class="rounded-2xl border border-dashed border-blue-200 bg-blue-50 p-10 text-center dark:border-blue-900 dark:bg-blue-950/30">
                    <h3 class="text-xl font-extrabold text-blue-800 dark:text-blue-200">Chưa có sản phẩm nào được crawl</h3>
                    <p class="mx-auto mt-2 max-w-lg text-sm text-blue-700 dark:text-blue-300">Hãy quay lại bảng điều khiển để thu thập và lọc bình luận trước khi phân tích cảm xúc.</p>
                    <a href="{{ route('dashboard') }}" class="ui-button mt-6">Thu thập sản phẩm</a>
                </div>
            @else
                <div class="grid gap-5 md:grid-cols-2 xl:grid-cols-3">
                    @foreach($products as $product)
                        @php
                            $commentCount = $product->comments->count();
                            $spamCount = $product->comments->where('is_spam', true)->count();
                            $validCount = max($commentCount - $spamCount, 0);
                            $hasAnalysis = (bool) $product->productAiAnalysis;
                        @endphp

                        <article class="ui-panel flex h-full flex-col p-5 transition hover:-translate-y-0.5 hover:shadow-lg">
                            <div class="mb-5 flex items-start justify-between gap-4">
                                <div class="min-w-0">
                                    <p class="text-xs font-bold uppercase tracking-wide text-gray-400">Mã sản phẩm</p>
                                    <h3 class="mt-1 truncate text-xl font-extrabold text-gray-900 dark:text-white">{{ $product->product_id }}</h3>
                                    <p class="mt-1 truncate text-sm text-gray-500 dark:text-gray-400">{{ $product->shop_name ?? 'Gian hàng chưa rõ tên' }}</p>
                                </div>
                                <span class="ui-badge bg-blue-100 text-blue-700">Gian hàng {{ $product->shop_id }}</span>
                            </div>

                            <div class="grid grid-cols-3 gap-3">
                                <div class="rounded-2xl bg-gray-50 p-3 text-center dark:bg-gray-800">
                                    <p class="text-xs font-bold text-gray-500">Tổng</p>
                                    <p class="mt-1 text-xl font-extrabold text-gray-900 dark:text-white">{{ $commentCount }}</p>
                                </div>
                                <div class="rounded-2xl bg-green-50 p-3 text-center dark:bg-green-950/30">
                                    <p class="text-xs font-bold text-green-700 dark:text-green-300">Hợp lệ</p>
                                    <p class="mt-1 text-xl font-extrabold text-green-700 dark:text-green-300">{{ $validCount }}</p>
                                </div>
                                <div class="rounded-2xl bg-red-50 p-3 text-center dark:bg-red-950/30">
                                    <p class="text-xs font-bold text-red-700 dark:text-red-300">Spam</p>
                                    <p class="mt-1 text-xl font-extrabold text-red-700 dark:text-red-300">{{ $spamCount }}</p>
                                </div>
                            </div>

                            <div class="mt-5 flex items-center justify-between rounded-2xl bg-gray-50 p-3 dark:bg-gray-800">
                                <span class="text-sm font-bold text-gray-500 dark:text-gray-300">Trạng thái</span>
                                @if($hasAnalysis)
                                    <span class="ui-badge bg-green-100 text-green-700">Đã có tóm tắt</span>
                                @else
                                    <span class="ui-badge bg-amber-100 text-amber-700">Chưa phân tích</span>
                                @endif
                            </div>

                            <a href="{{ route('summary', ['productId' => $product->product_id, 'shopId' => $product->shop_id]) }}" class="ui-button mt-5 w-full">
                                {{ $hasAnalysis ? 'Xem tóm tắt' : 'Phân tích cảm xúc' }}
                            </a>
                        </article>
                    @endforeach
                </div>
            @endif
        </section>
    </div>
</x-app-layout>
