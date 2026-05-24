<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="text-sm font-bold uppercase tracking-wide text-blue-600 dark:text-blue-400">Tóm tắt AI</p>
                <h2 class="text-2xl font-extrabold text-gray-900 dark:text-white">Tóm tắt cảm xúc sản phẩm</h2>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Kết quả phân tích từ dữ liệu bình luận đã crawl.</p>
            </div>
        </div>
    </x-slot>

    <div class="app-container">
        <section class="ui-card p-5 sm:p-6">
            <div class="mb-6 grid gap-4 md:grid-cols-3 xl:grid-cols-6">
                <div class="stat-card">
                    <p class="text-xs font-bold text-gray-500">Mã sản phẩm</p>
                    <p class="mt-1 text-xl font-extrabold text-blue-600">{{ $productId ?? '' }}</p>
                </div>
                <div class="stat-card">
                    <p class="text-xs font-bold text-gray-500">Mã gian hàng</p>
                    <p class="mt-1 text-xl font-extrabold text-blue-600">{{ $shopId ?? '' }}</p>
                </div>
                <div class="stat-card">
                    <p class="text-xs font-bold text-gray-500">Tổng bình luận</p>
                    <p class="mt-1 text-xl font-extrabold text-gray-900 dark:text-white">{{ $totalComments ?? 0 }}</p>
                </div>
                <div class="stat-card">
                    <p class="text-xs font-bold text-gray-500">Hợp lệ</p>
                    <p class="mt-1 text-xl font-extrabold text-green-600">{{ $validComments ?? 0 }}</p>
                </div>
                <div class="stat-card">
                    <p class="text-xs font-bold text-gray-500">Spam</p>
                    <p class="mt-1 text-xl font-extrabold text-red-600">{{ $spamComments ?? 0 }} <span class="text-sm">({{ $spamRate ?? 0 }}%)</span></p>
                </div>
                <div class="stat-card">
                    <p class="text-xs font-bold text-gray-500">Vai trò</p>
                    <p class="mt-1"><span class="ui-badge bg-violet-100 text-violet-700">{{ auth()->user()->role == 'seller' ? 'Người bán' : 'Người mua' }}</span></p>
                </div>
            </div>

            <div class="mb-6 rounded-2xl {{ ($hasSpamFilter ?? false) ? 'border border-green-200 bg-green-50 text-green-700 dark:border-green-900/60 dark:bg-green-950/30 dark:text-green-200' : 'border border-amber-200 bg-amber-50 text-amber-700 dark:border-amber-900/60 dark:bg-amber-950/30 dark:text-amber-200' }} p-4 text-sm font-bold">
                @if($hasSpamFilter ?? false)
                    Kết quả AI được phân tích dựa trên các bình luận hợp lệ sau khi lọc spam.
                @else
                    Dữ liệu chưa được lọc bình luận rác.
                @endif
            </div>

            <div class="rounded-3xl border border-blue-100 bg-blue-50 p-5 dark:border-blue-900/50 dark:bg-blue-950/30 sm:p-6">
                <div class="mb-4 flex items-center gap-3">
                    <div class="flex h-11 w-11 items-center justify-center rounded-2xl bg-blue-600 text-white shadow-md">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                        </svg>
                    </div>
                    <div>
                        <h3 class="font-extrabold text-blue-950 dark:text-blue-100">Nội dung tóm tắt AI</h3>
                        <p class="text-sm text-blue-700 dark:text-blue-300">Người thực hiện: {{ $userId ?? 'N/A' }}</p>
                    </div>
                </div>
                <p class="whitespace-pre-line leading-7 text-gray-800 dark:text-gray-100">{{ $summary }}</p>
            </div>

            <div class="mt-6">
                <a href="{{ route('dashboard') }}" class="ui-button ui-button-soft">Quay lại bảng điều khiển</a>
            </div>
        </section>

        @include('ai-review._chat-panel', [
            'productId' => $productId ?? null,
            'shopId' => $shopId ?? null,
            'shopName' => $shopName ?? null,
        ])
    </div>
</x-app-layout>
