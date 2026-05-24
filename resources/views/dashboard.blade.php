<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="text-sm font-bold uppercase tracking-wide text-blue-600 dark:text-blue-400">Bảng điều khiển</p>
                <h2 class="text-2xl font-extrabold text-gray-900 dark:text-white">
                    Phân tích đánh giá TMĐT
                </h2>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Thu thập bình luận Tiki/Lazada, tóm tắt AI và hỗ trợ phản hồi khách hàng.</p>
            </div>
        </div>
    </x-slot>

    <div class="app-container">
        @if(session('error'))
            <div class="ui-alert mb-6 border-red-200 bg-red-50 text-red-700 dark:border-red-900/60 dark:bg-red-950/40 dark:text-red-200" role="alert">
                <span class="font-extrabold">Lỗi:</span> {{ session('error') }}
            </div>
        @endif

        @if(session('success'))
            <div class="ui-alert mb-6 border-green-200 bg-green-50 text-green-700 dark:border-green-900/60 dark:bg-green-950/40 dark:text-green-200" role="alert">
                <span class="font-extrabold">Thành công:</span> {{ session('success') }}
            </div>
        @endif

        @if(isset($status))
            <div class="ui-alert mb-6 border-blue-200 bg-blue-50 text-blue-700 dark:border-blue-900/60 dark:bg-blue-950/40 dark:text-blue-200" role="alert">
                <span class="font-extrabold">Thông báo:</span> {{ $status }}
            </div>
        @endif

        <div class="mb-6 grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
            <div class="stat-card">
                <p class="text-sm font-bold text-gray-500 dark:text-gray-400">Sản phẩm hiện tại</p>
                <p class="mt-2 text-3xl font-extrabold text-gray-900 dark:text-white">{{ isset($productId) ? '1' : '0' }}</p>
                <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">Mã sản phẩm {{ $productId ?? 'N/A' }}</p>
            </div>
            <div class="stat-card">
                <p class="text-sm font-bold text-gray-500 dark:text-gray-400">Tổng bình luận</p>
                <p class="mt-2 text-3xl font-extrabold text-gray-900 dark:text-white">{{ isset($pendingComments) ? count($pendingComments) : (isset($comments) ? count($comments) : 0) }}</p>
                <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">Dữ liệu đang hiển thị</p>
            </div>
            <div class="stat-card">
                <p class="text-sm font-bold text-gray-500 dark:text-gray-400">Sao trung bình</p>
                <p class="mt-2 text-3xl font-extrabold text-amber-500" id="display-rating-card">★ {{ $averageRating ?? 'N/A' }}</p>
                <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">Từ kết quả AI gần nhất</p>
            </div>
            <div class="stat-card">
                <p class="text-sm font-bold text-gray-500 dark:text-gray-400">Cảm xúc tổng quan</p>
                <p class="mt-3">
                    <span id="display-label-card" class="ui-badge {{ ($sentimentLabel ?? '') == 'Tốt' || ($sentimentLabel ?? '') == 'Tá»‘t' ? 'bg-green-100 text-green-700' : (($sentimentLabel ?? '') == 'Trung bình' || ($sentimentLabel ?? '') == 'Trung bÃ¬nh' ? 'bg-yellow-100 text-yellow-700' : (($sentimentLabel ?? '') == 'Kém' || ($sentimentLabel ?? '') == 'KÃ©m' ? 'bg-red-100 text-red-700' : 'bg-gray-100 text-gray-600')) }}">
                        {{ $sentimentLabel ?? 'Chưa đánh giá' }}
                    </span>
                </p>
                <p class="mt-2 text-xs text-gray-500 dark:text-gray-400">Tốt / Trung bình / Kém</p>
            </div>
        </div>

        <section class="ui-card mb-6 p-5 sm:p-6" x-data="{ source: 'tiki' }">
            <div class="mb-5 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h3 class="text-xl font-extrabold text-gray-900 dark:text-white">Thu thập bình luận sản phẩm</h3>
                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Chọn nguồn dữ liệu và nhập ID/link sản phẩm để bắt đầu crawl.</p>
                </div>
                <div class="flex flex-wrap items-center gap-3">
                    <div class="grid grid-cols-2 gap-2 rounded-2xl bg-gray-100 p-1 dark:bg-gray-800">
                        <button type="button" class="rounded-xl px-4 py-2 text-sm font-extrabold transition"
                            :class="source === 'tiki' ? 'bg-white text-blue-700 shadow dark:bg-gray-700 dark:text-blue-200' : 'text-gray-600 hover:text-gray-900 dark:text-gray-300'"
                            @click="source = 'tiki'">
                            Tiki
                        </button>
                        <button type="button" class="rounded-xl px-4 py-2 text-sm font-extrabold transition"
                            :class="source === 'lazada' ? 'bg-white text-violet-700 shadow dark:bg-gray-700 dark:text-violet-200' : 'text-gray-600 hover:text-gray-900 dark:text-gray-300'"
                            @click="source = 'lazada'">
                            Lazada
                        </button>
                    </div>
                    <form method="POST" action="{{ route('reset.display') }}">
                        @csrf
                        <button type="submit"
                            onclick="return confirm('Bạn có chắc muốn làm mới dữ liệu đang hiển thị không?')"
                            class="inline-flex items-center justify-center rounded-xl border border-gray-200 bg-gray-100 px-4 py-2 text-sm font-extrabold text-gray-700 transition hover:bg-gray-200 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-200 dark:hover:bg-gray-700">
                            Làm mới
                        </button>
                    </form>
                </div>
            </div>

            <form method="POST" action="{{ route('crawl.tiki') }}" x-show="source === 'tiki'">
                @csrf
                <label class="mb-2 block text-sm font-extrabold text-gray-700 dark:text-gray-200">Mã sản phẩm hoặc link Tiki</label>
                <div class="grid gap-3 sm:grid-cols-[1fr_auto]">
                    <input type="text" name="product_id" class="ui-input" placeholder="Ví dụ: 123456789 hoặc link sản phẩm Tiki" required value="{{ $productId ?? '' }}">
                    <button type="submit" class="ui-button">Thu thập Tiki</button>
                </div>
            </form>

            <form method="POST" action="{{ route('crawl.lazada') }}" x-show="source === 'lazada'" style="display: none;">
                @csrf
                <label class="mb-2 block text-sm font-extrabold text-gray-700 dark:text-gray-200">URL sản phẩm Lazada</label>
                <div class="grid gap-3 sm:grid-cols-[1fr_auto]">
                    <input type="url" name="url" class="ui-input" placeholder="https://lazada.vn/..." required>
                    <button type="submit" class="ui-button">Thu thập Lazada</button>
                </div>
            </form>
        </section>

        @isset($pendingComments)
            <section class="ui-card mb-6 p-4 sm:p-6">
                <div class="mb-6 flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
                    <div>
                        <p class="text-sm font-bold uppercase tracking-wide text-amber-600">Bình luận tạm thời</p>
                        <h3 class="text-xl font-extrabold text-gray-900 dark:text-white">{{ $pendingProduct['product_name'] ?? $shopName ?? 'Sản phẩm vừa crawl' }}</h3>
                        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                            Mã sản phẩm {{ $productId ?? 'N/A' }} · Nguồn {{ strtoupper($pendingSource ?? 'N/A') }} · Chưa lưu vào cơ sở dữ liệu
                            @if(!empty($pendingProduct['shop_name']))
                                · Gian hàng {{ $pendingProduct['shop_name'] }}
                            @endif
                        </p>
                    </div>

                    <form method="POST" action="{{ route('comments.filterAndSave') }}">
                        @csrf
                        <button type="submit" class="ui-button" onclick="return confirm('Bắt đầu lọc spam/seeding bằng Groq và lưu bình luận vào database?')">
                            Lọc bình luận
                        </button>
                    </form>
                </div>

                @if($pendingComments->isEmpty())
                    <div class="rounded-2xl border border-dashed border-amber-200 bg-amber-50 p-8 text-center font-bold text-amber-700 dark:border-amber-900 dark:bg-amber-950/30 dark:text-amber-200">
                        Không có bình luận tạm thời để lọc.
                    </div>
                @else
                    <div class="max-h-[650px] space-y-3 overflow-y-auto pr-1 custom-scrollbar">
                        @foreach($pendingComments as $comment)
                            <article class="ui-panel p-4">
                                <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
                                    <div class="min-w-0 flex-1">
                                        <div class="mb-2 flex flex-wrap items-center gap-2">
                                            <span class="ui-badge bg-amber-100 text-amber-700">Chưa lọc</span>
                                            <span class="ui-badge {{ ($comment['source'] ?? 'tiki') === 'lazada' ? 'bg-violet-100 text-violet-700' : 'bg-blue-100 text-blue-700' }}">{{ ucfirst($comment['source'] ?? 'tiki') }}</span>
                                            <h4 class="font-extrabold text-gray-900 dark:text-white">{{ $comment['commenter_name'] ?? 'Người dùng ẩn danh' }}</h4>
                                        </div>
                                        <p class="line-clamp-3 leading-6 text-gray-700 dark:text-gray-200">{{ $comment['comment'] ?? '' }}</p>
                                    </div>
                                    <span class="ui-badge shrink-0 bg-amber-100 text-amber-700">★ {{ $comment['rating'] ?? 0 }}/5</span>
                                </div>
                            </article>
                        @endforeach
                    </div>
                @endif
            </section>
        @endisset

        @isset($comments)
            @php
                $cRole = auth()->check() ? auth()->user()->role : 'seller';
                $isBuyer = ($cRole === 'buyer');
            @endphp

            <section class="ui-card p-4 sm:p-6" x-data="{ tab: 'comments', hideSpam: false }">
                <div class="mb-6 flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
                    <div>
                        <h3 class="text-xl font-extrabold text-gray-900 dark:text-white">{{ $shopName ?? 'Sản phẩm đã crawl' }}</h3>
                        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Mã sản phẩm {{ $productId ?? 'N/A' }} · Mã gian hàng {{ $shopId ?? 'N/A' }}</p>
                    </div>
                    <div class="flex flex-wrap gap-2 rounded-2xl bg-gray-100 p-1 dark:bg-gray-800">
                        <button class="pill-tab" :class="tab === 'comments' ? 'active-blue' : ''" @click="tab = 'comments'">Bình luận ({{ count($comments) }})</button>
                            <button class="pill-tab" :class="tab === 'summary' ? 'active-blue' : ''" @click="tab = 'summary'">Tóm tắt AI</button>
                        @if(!$isBuyer)
                            <button class="pill-tab" :class="tab === 'replies' ? 'active-orange' : ''" @click="tab = 'replies'">Gợi ý trả lời</button>
                        @endif
                    </div>
                </div>

                @if(empty($comments) || count($comments) == 0)
                    <div class="rounded-2xl border border-dashed border-blue-200 bg-blue-50 p-8 text-center font-bold text-blue-700 dark:border-blue-900 dark:bg-blue-950/30 dark:text-blue-200">
                        {{ isset($status) ? $status : 'Sản phẩm chưa có đánh giá.' }}
                    </div>
                @else
                    <div x-show="tab === 'comments'">
                        <div class="mb-4 flex items-center justify-between rounded-2xl bg-gray-50 p-3 dark:bg-gray-800">
                            <p class="text-sm font-bold text-gray-600 dark:text-gray-300">Bình luận đã lọc và lưu trong database</p>
                            <label class="inline-flex cursor-pointer items-center gap-2 text-sm font-bold text-gray-600 dark:text-gray-300">
                                <input type="checkbox" x-model="hideSpam" class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                                Ẩn bình luận rác
                            </label>
                        </div>
                        <div class="max-h-[650px] space-y-3 overflow-y-auto pr-1 custom-scrollbar">
                            @foreach($comments as $comment)
                                <article class="ui-panel p-4 transition hover:-translate-y-0.5 hover:shadow-lg {{ $comment->is_spam ? 'opacity-50' : '' }}"
                                    x-show="!hideSpam || {{ $comment->is_spam ? 'false' : 'true' }}">
                                    <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
                                        <div class="min-w-0 flex-1">
                                            <div class="mb-2 flex flex-wrap items-center gap-2">
                                                @if(($comment->source ?? 'tiki') === 'lazada')
                                                    <span class="ui-badge bg-violet-100 text-violet-700">Lazada</span>
                                                @else
                                                    <span class="ui-badge bg-blue-100 text-blue-700">Tiki</span>
                                                @endif
                                                @if($comment->is_spam)
                                                    <span class="ui-badge bg-red-100 text-red-700">Spam</span>
                                                    @if($comment->spam_type)
                                                        <span class="ui-badge bg-red-50 text-red-700">{{ $comment->spam_type }}</span>
                                                    @endif
                                                @else
                                                    <span class="ui-badge bg-green-100 text-green-700">Hợp lệ</span>
                                                @endif
                                                <h4 class="font-extrabold text-gray-900 dark:text-white">{{ $comment->commenter_name ?? 'Người dùng ẩn danh' }}</h4>
                                            </div>
                                            <p class="line-clamp-3 leading-6 text-gray-700 dark:text-gray-200">{{ $comment->comment }}</p>
                                            @if($comment->is_spam && $comment->spam_reason)
                                                <p class="mt-2 rounded-xl bg-red-50 p-3 text-sm font-semibold text-red-700 dark:bg-red-950/30 dark:text-red-200">
                                                    {{ $comment->spam_reason }}
                                                </p>
                                            @endif
                                            <p class="mt-3 text-xs font-semibold text-gray-400">{{ $comment->created_at->format('d/m/Y H:i') }}</p>
                                        </div>
                                        <span class="ui-badge shrink-0 bg-amber-100 text-amber-700">★ {{ $comment->rating }}/5</span>
                                    </div>
                                </article>
                            @endforeach
                        </div>
                    </div>

                    <div x-show="tab === 'summary'" style="display: none;">
                        <div class="mb-5 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                            <div>
                                <h4 class="text-lg font-extrabold text-gray-900 dark:text-white">Phân tích AI bằng Gemini</h4>
                                <p class="text-sm text-gray-500 dark:text-gray-400">Tạo tóm tắt cảm xúc từ danh sách bình luận hiện tại.</p>
                            </div>
                            <button id="btn-analyze" class="ui-button" onclick="analyzeComments()">Phân tích cảm xúc</button>
                        </div>

                        <div id="loading-analyze" class="mb-4 hidden rounded-2xl bg-blue-50 p-4 text-sm font-bold text-blue-700 dark:bg-blue-950/40 dark:text-blue-200">
                            <span class="animate-pulse">Đang phân tích, vui lòng chờ trong giây lát...</span>
                        </div>

                        <div id="summary-content" class="{{ isset($summary) ? '' : 'hidden' }}">
                            <div class="mb-5 grid gap-4 sm:grid-cols-2 lg:grid-cols-5">
                                <div class="stat-card"><p class="text-xs font-bold text-gray-500">Mã sản phẩm</p><p class="mt-1 font-extrabold text-blue-600">{{ $productId ?? '' }}</p></div>
                                <div class="stat-card"><p class="text-xs font-bold text-gray-500">Mã gian hàng</p><p class="mt-1 font-extrabold text-blue-600">{{ $shopId ?? '' }}</p></div>
                                <div class="stat-card"><p class="text-xs font-bold text-gray-500">Gian hàng</p><p class="mt-1 truncate font-extrabold text-blue-600">{{ $shopName ?? 'Chưa có dữ liệu' }}</p></div>
                                <div class="stat-card"><p class="text-xs font-bold text-gray-500">Sao TB</p><p class="mt-1 font-extrabold text-amber-500" id="display-rating">★ {{ $averageRating ?? 'N/A' }} / 5</p></div>
                                <div class="stat-card"><p class="text-xs font-bold text-gray-500">Cảm xúc</p><p class="mt-2"><span id="display-label" class="ui-badge bg-gray-100 text-gray-600">{{ $sentimentLabel ?? 'Chưa đánh giá' }}</span></p></div>
                            </div>

                            <div class="rounded-2xl border border-blue-100 bg-blue-50 p-5 dark:border-blue-900/50 dark:bg-blue-950/30">
                                <h4 class="mb-3 font-extrabold text-blue-900 dark:text-blue-100">Nội dung tóm tắt</h4>
                                <div id="summary-result" class="whitespace-pre-line leading-7 text-gray-800 dark:text-gray-100">{{ $summary ?? '' }}</div>
                            </div>
                        </div>

                        <p id="summary-empty" class="{{ isset($summary) ? 'hidden' : '' }} rounded-2xl border border-dashed border-gray-300 p-8 text-center text-sm font-semibold text-gray-500 dark:border-gray-700 dark:text-gray-300">
                            Chưa có dữ liệu tóm tắt. Nhấn nút tạo tóm tắt AI để bắt đầu.
                        </p>
                    </div>

                    @if(!$isBuyer)
                        <div x-show="tab === 'replies'" style="display: none;">
                            <div class="mb-4 flex items-center justify-between rounded-2xl bg-gray-50 p-3 dark:bg-gray-800">
                                <p class="text-sm font-bold text-gray-600 dark:text-gray-300">Gợi ý trả lời cho người bán</p>
                                <label class="inline-flex cursor-pointer items-center gap-2 text-sm font-bold text-gray-600 dark:text-gray-300">
                                    <input type="checkbox" x-model="hideSpam" class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                                    Ẩn bình luận rác
                                </label>
                            </div>
                            <div class="max-h-[650px] space-y-4 overflow-y-auto pr-1 custom-scrollbar">
                                @foreach($comments as $comment)
                                    <article class="ui-panel p-4 {{ $comment->is_spam ? 'opacity-50' : '' }}"
                                        x-show="!hideSpam || {{ $comment->is_spam ? 'false' : 'true' }}">
                                        <div class="mb-3 flex flex-col gap-2 sm:flex-row sm:items-start sm:justify-between">
                                            <div>
                                                <div class="flex flex-wrap items-center gap-2">
                                                    <h4 class="font-extrabold text-gray-900 dark:text-white">{{ $comment->commenter_name ?? 'Người dùng ẩn danh' }}</h4>
                                                    @if($comment->is_spam)
                                                        <span class="ui-badge bg-red-100 text-red-700">Spam</span>
                                                        @if($comment->spam_type)
                                                            <span class="ui-badge bg-red-50 text-red-700">{{ $comment->spam_type }}</span>
                                                        @endif
                                                    @else
                                                        <span class="ui-badge bg-green-100 text-green-700">Hợp lệ</span>
                                                    @endif
                                                </div>
                                                <p class="mt-2 leading-6 text-gray-700 dark:text-gray-200">{{ $comment->comment }}</p>
                                                @if($comment->is_spam && $comment->spam_reason)
                                                    <p class="mt-2 rounded-xl bg-red-50 p-3 text-sm font-semibold text-red-700 dark:bg-red-950/30 dark:text-red-200">
                                                        {{ $comment->spam_reason }}
                                                    </p>
                                                @endif
                                            </div>
                                            <span class="ui-badge {{ $comment->rating >= 4 ? 'bg-green-100 text-green-700' : ($comment->rating >= 3 ? 'bg-yellow-100 text-yellow-700' : 'bg-red-100 text-red-700') }}">★ {{ $comment->rating }}/5</span>
                                        </div>

                                        <div id="reply-box-{{ $comment->id }}" class="{{ isset($comment->sellerReply) ? '' : 'hidden' }} mb-4 rounded-2xl border border-violet-100 bg-violet-50 p-4 dark:border-violet-900/50 dark:bg-violet-950/30">
                                            <span class="mb-2 block text-sm font-extrabold text-violet-800 dark:text-violet-200">Gợi ý trả lời từ AI</span>
                                            <span id="reply-text-{{ $comment->id }}" class="whitespace-pre-line leading-6 text-gray-800 dark:text-gray-100">{{ $comment->sellerReply->reply_text ?? '' }}</span>
                                        </div>

                                        <div class="flex flex-wrap items-center gap-3 border-t border-gray-100 pt-4 dark:border-gray-700">
                                            <button id="btn-reply-{{ $comment->id }}" class="ui-button" onclick="generateReply('{{ $comment->id }}')">Tạo gợi ý</button>
                                            <span id="loading-reply-{{ $comment->id }}" class="hidden text-sm font-semibold text-gray-500 animate-pulse">Đang gọi AI suy nghĩ...</span>
                                        </div>
                                    </article>
                                @endforeach
                            </div>
                        </div>
                    @endif
                @endif
            </section>

            @include('ai-review._chat-panel', [
                'productId' => $productId ?? null,
                'shopId' => $shopId ?? null,
                'shopName' => $shopName ?? null,
            ])
        @endisset

        <script>
            async function analyzeComments() {
                const btn = document.getElementById('btn-analyze');
                const loading = document.getElementById('loading-analyze');
                const contentDiv = document.getElementById('summary-content');
                const result = document.getElementById('summary-result');
                const displayRating = document.getElementById('display-rating');
                const displayRatingCard = document.getElementById('display-rating-card');
                const displayLabel = document.getElementById('display-label');
                const displayLabelCard = document.getElementById('display-label-card');
                const emptyMsg = document.getElementById('summary-empty');
                const productId = "{{ $productId ?? '' }}";

                if (!productId) {
                    alert("Không tìm thấy mã sản phẩm!");
                    return;
                }

                btn.disabled = true;
                btn.classList.add('opacity-50', 'cursor-not-allowed');
                loading.classList.remove('hidden');
                emptyMsg.classList.add('hidden');

                try {
                    const response = await fetch("{{ route('api.analyze') }}", {
                        method: "POST",
                        headers: {
                            "Content-Type": "application/json",
                            "X-CSRF-TOKEN": "{{ csrf_token() }}"
                        },
                        body: JSON.stringify({ product_id: productId })
                    });

                    const resData = await response.json();

                    if (resData.success) {
                        result.innerText = resData.data.summary;
                        displayRating.innerText = "★ " + resData.data.average_rating + " / 5";
                        if (displayRatingCard) displayRatingCard.innerText = "★ " + resData.data.average_rating;

                        const labelStr = resData.data.sentiment_label;
                        const applyLabelClass = (el) => {
                            if (!el) return;
                            el.innerText = labelStr;
                            el.className = 'ui-badge';
                            if (labelStr === 'Tốt' || labelStr === 'Tá»‘t') el.classList.add('bg-green-100', 'text-green-700');
                            else if (labelStr === 'Trung bình' || labelStr === 'Trung bÃ¬nh') el.classList.add('bg-yellow-100', 'text-yellow-700');
                            else if (labelStr === 'Kém' || labelStr === 'KÃ©m') el.classList.add('bg-red-100', 'text-red-700');
                            else el.classList.add('bg-gray-100', 'text-gray-600');
                        };
                        applyLabelClass(displayLabel);
                        applyLabelClass(displayLabelCard);

                        contentDiv.classList.remove('hidden');
                    } else {
                        alert("Lỗi: " + resData.message);
                        if(result.innerText.trim() === "") emptyMsg.classList.remove('hidden');
                    }
                } catch (error) {
                    console.error(error);
                    alert("Đã xảy ra lỗi khi gọi AI. Vui lòng thử lại.");
                    if(result.innerText.trim() === "") emptyMsg.classList.remove('hidden');
                } finally {
                    btn.disabled = false;
                    btn.classList.remove('opacity-50', 'cursor-not-allowed');
                    loading.classList.add('hidden');
                }
            }

            async function generateReply(commentId) {
                const btn = document.getElementById('btn-reply-' + commentId);
                const loading = document.getElementById('loading-reply-' + commentId);
                const replyBox = document.getElementById('reply-box-' + commentId);
                const replyText = document.getElementById('reply-text-' + commentId);

                btn.disabled = true;
                btn.classList.add('opacity-50', 'cursor-not-allowed');
                loading.classList.remove('hidden');

                try {
                    const response = await fetch("{{ route('api.generateReply') }}", {
                        method: "POST",
                        headers: {
                            "Content-Type": "application/json",
                            "X-CSRF-TOKEN": "{{ csrf_token() }}"
                        },
                        body: JSON.stringify({ comment_id: commentId })
                    });

                    const resData = await response.json();

                    if (resData.success) {
                        replyText.innerText = resData.data;
                        replyBox.classList.remove('hidden');
                    } else {
                        alert("Lỗi: " + resData.message);
                    }
                } catch (error) {
                    console.error(error);
                    alert("Đã xảy ra lỗi khi tạo câu trả lời.");
                } finally {
                    btn.disabled = false;
                    btn.classList.remove('opacity-50', 'cursor-not-allowed');
                    loading.classList.add('hidden');
                }
            }
        </script>
    </div>
</x-app-layout>
