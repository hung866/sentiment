@props([
    'productId' => null,
    'shopId' => null,
    'productDbId' => null,
    'shopName' => null,
])

        <div x-data="{ openChat: false }" class="ai-review-widget">
            <button
                type="button"
                x-show="!openChat"
                x-transition
                @click="openChat = true"
                class="fixed bottom-6 right-6 z-50 flex h-14 w-14 items-center justify-center rounded-full bg-gradient-to-br from-blue-600 to-violet-600 text-white shadow-2xl shadow-blue-900/30 ring-4 ring-white/80 transition hover:scale-105 hover:from-blue-700 hover:to-violet-700 focus:outline-none focus:ring-blue-200 dark:ring-gray-900/80"
                aria-label="Mở trợ lý AI đánh giá"
            >
                <svg class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 5V3m-5 8H5m14 0h-2M8 16h8m-6-5h.01M14 11h.01" />
                    <rect x="6" y="7" width="12" height="11" rx="3" stroke-width="2" />
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 21h6" />
                </svg>
            </button>

            <div
                x-cloak
                x-show="openChat"
                x-transition:enter="transition ease-out duration-200"
                x-transition:enter-start="translate-y-3 opacity-0 scale-95"
                x-transition:enter-end="translate-y-0 opacity-100 scale-100"
                x-transition:leave="transition ease-in duration-150"
                x-transition:leave-start="translate-y-0 opacity-100 scale-100"
                x-transition:leave-end="translate-y-3 opacity-0 scale-95"
                class="ai-review-popup fixed inset-x-4 bottom-24 z-50 sm:inset-x-auto sm:right-6"
            >
        <section class="ai-review-shell flex h-[560px] max-h-[calc(100vh-8rem)] w-full flex-col overflow-hidden rounded-[1.75rem] border border-blue-100 bg-white shadow-2xl shadow-blue-950/20 sm:w-[390px]">
            <header class="ai-review-header flex items-center justify-between gap-3 border-b border-blue-100 bg-gradient-to-r from-blue-600 to-violet-600 px-5 py-4 text-white">
                <div class="min-w-0">
                    <h3 id="ai-review-title" class="text-xl font-extrabold">Trợ lý AI đánh giá</h3>
                    <p class="truncate text-sm text-blue-100">
                        Hỏi nhanh về bình luận sản phẩm
                    </p>
                </div>
                <button
                    type="button"
                    @click="openChat = false"
                    class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-white/15 text-white transition hover:bg-white/25 focus:outline-none focus:ring-2 focus:ring-white/50"
                    aria-label="Đóng trợ lý AI đánh giá"
                >
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 6l12 12M18 6L6 18" />
                    </svg>
                </button>
            </header>

            <div class="border-b border-gray-100 bg-white px-5 py-3 text-sm text-gray-500 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300">
                <span class="font-bold text-gray-700 dark:text-gray-100">Mã sản phẩm:</span> {{ $productId ?? 'N/A' }}@if($shopName) · {{ $shopName }}@endif
            </div>

            <div id="ai-review-messages" class="ai-review-messages custom-scrollbar flex-1 space-y-4 overflow-y-auto bg-slate-50 p-4">
                <div class="flex items-start gap-4">
                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-blue-100 text-blue-700 shadow-sm">
                        AI
                    </div>
                    <div class="ai-review-bubble-ai max-w-[78%] rounded-2xl rounded-tl-md bg-white px-4 py-3 text-gray-900 shadow-sm ring-1 ring-gray-100" style="white-space: pre-line;">
                        Xin chào! Tôi là trợ lý AI đánh giá. Tôi có thể giúp bạn phân tích bình luận của sản phẩm {{ $productId }}. Bạn muốn hỏi gì về trải nghiệm của khách hàng?
                    </div>
                </div>
            </div>

            <footer class="ai-review-footer border-t border-gray-200 bg-white p-4">
                <div class="mb-3 flex flex-wrap gap-2">
                    <button type="button" class="rounded-full border border-blue-100 bg-blue-50 px-4 py-2 text-sm font-bold text-blue-700 shadow-sm transition hover:-translate-y-0.5 hover:bg-blue-100" onclick="askAIReviewQuick('Khách hàng có hài lòng không?')">Hài lòng?</button>
                    <button type="button" class="rounded-full border border-violet-100 bg-violet-50 px-4 py-2 text-sm font-bold text-violet-700 shadow-sm transition hover:-translate-y-0.5 hover:bg-violet-100" onclick="askAIReviewQuick('Khách hàng chê điểm gì nhiều nhất?')">Điểm bị chê</button>
                    <button type="button" class="rounded-full border border-amber-100 bg-amber-50 px-4 py-2 text-sm font-bold text-amber-700 shadow-sm transition hover:-translate-y-0.5 hover:bg-amber-100" onclick="askAIReviewQuick('Tóm tắt đánh giá 1 sao')">Đánh giá 1 sao</button>
                </div>

                <form id="ai-review-form" class="grid grid-cols-[1fr_auto] gap-3" onsubmit="submitAIReviewQuestion(event)">
                    <input id="ai-review-question"
                        type="text"
                        maxlength="1000"
                        class="ai-review-input w-full rounded-2xl border border-gray-200 bg-slate-50 px-4 py-3 text-gray-900 outline-none transition focus:border-blue-500 focus:bg-white focus:ring-4 focus:ring-blue-500/20"
                        placeholder="Nhập câu hỏi về bình luận sản phẩm..."
                        autocomplete="off"
                        required>
                    <button id="ai-review-submit" type="submit" class="ui-button px-6">
                        Gửi
                    </button>
                </form>
                <p id="ai-review-error" class="mt-3 hidden text-sm font-semibold text-red-600"></p>
            </footer>
        </section>
            </div>
        </div>

    @once
        <style>
            [x-cloak] { display: none !important; }

            .ai-review-popup {
                width: min(390px, calc(100vw - 2rem));
            }

            @media (max-width: 640px) {
                .ai-review-popup {
                    width: calc(100vw - 2rem);
                }
            }

            html.dark-mode .ai-review-shell,
            html.dark-mode .ai-review-header,
            html.dark-mode .ai-review-footer {
                background-color: #111827 !important;
                border-color: #4b5563 !important;
                color: #f9fafb !important;
            }

            html.dark-mode .ai-review-messages {
                background-color: #0f172a !important;
            }

            html.dark-mode .ai-review-bubble-ai {
                background-color: #374151 !important;
                color: #f9fafb !important;
            }

            html.dark-mode .ai-review-input {
                background-color: #374151 !important;
                border-color: #4b5563 !important;
                color: #f9fafb !important;
            }

            html.dark-mode .ai-review-input::placeholder {
                color: #d1d5db !important;
            }
        </style>

        <script>
            const aiReviewState = {
                productId: @json($productId),
                shopId: @json($shopId),
                productDbId: @json($productDbId),
                endpoint: @json(route('ai-review.ask')),
                csrf: @json(csrf_token()),
            };

            function askAIReviewQuick(question) {
                const input = document.getElementById('ai-review-question');
                if (!input) return;
                input.value = question;
                document.getElementById('ai-review-form')?.requestSubmit();
            }

            function appendAIReviewMessage(content, role, id = null, isLoading = false) {
                const messages = document.getElementById('ai-review-messages');
                if (!messages) return null;

                const row = document.createElement('div');
                row.className = role === 'user' ? 'flex justify-end' : 'flex items-start gap-4';
                if (id) row.id = id;

                // Thêm Avatar cho AI
                if (role === 'assistant') {
                    const avatar = document.createElement('div');
                    avatar.className = 'flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-blue-100 text-blue-700 shadow-sm';
                    avatar.innerText = 'AI';
                    row.appendChild(avatar);
                }

                const bubble = document.createElement('div');
                
                if (role === 'user') {
                    bubble.className = 'ai-review-bubble-user max-w-[70%] rounded-2xl rounded-br-md px-4 py-3 text-white shadow-lg';
                    bubble.style.cssText = 'background: linear-gradient(135deg, #2563eb, #7c3aed); margin-left: auto; width: fit-content;';
                    bubble.innerText = content;
                    
                    row.appendChild(bubble);
                    
                    // Thêm Avatar cho User
                    const userAvatar = document.createElement('div');
                    userAvatar.className = 'ml-4 flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-violet-100 text-violet-700 font-bold uppercase shadow-sm';
                    userAvatar.innerText = 'Bạn';
                    row.appendChild(userAvatar);
                } else {
                    if (isLoading) {
                        bubble.className = 'ai-review-bubble-ai flex max-w-[70%] items-center gap-3 rounded-2xl rounded-tl-md bg-white px-4 py-3 text-gray-900 shadow-sm ring-1 ring-gray-100';
                        bubble.style.cssText = 'width: fit-content;';
                        bubble.innerHTML = `
                            <svg class="animate-spin h-5 w-5 text-gray-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                            <span class="text-sm font-medium animate-pulse">${content}</span>
                        `;
                    } else {
                        bubble.className = 'ai-review-bubble-ai max-w-[70%] rounded-2xl rounded-tl-md bg-white px-4 py-3 text-gray-900 shadow-sm ring-1 ring-gray-100';
                        bubble.style.cssText = 'width: fit-content; white-space: pre-line;';
                        bubble.innerText = content;
                    }
                    row.appendChild(bubble);
                }

                messages.appendChild(row);
                messages.scrollTop = messages.scrollHeight;

                return row;
            }

            async function submitAIReviewQuestion(event) {
                event.preventDefault();

                const input = document.getElementById('ai-review-question');
                const button = document.getElementById('ai-review-submit');
                const error = document.getElementById('ai-review-error');
                const question = input?.value.trim();

                if (!question) return;

                error?.classList.add('hidden');
                appendAIReviewMessage(question, 'user');
                input.value = '';
                button.disabled = true;
                button.classList.add('opacity-50', 'cursor-not-allowed');

                const loadingId = 'ai-review-loading-' + Date.now();
                appendAIReviewMessage('AI đang phân tích đánh giá...', 'assistant', loadingId, true);

                try {
                    const response = await fetch(aiReviewState.endpoint, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': aiReviewState.csrf,
                            'Accept': 'application/json',
                        },
                        body: JSON.stringify({
                            product_id: aiReviewState.productId,
                            shop_id: aiReviewState.shopId,
                            product_db_id: aiReviewState.productDbId,
                            question: question,
                        }),
                    });

                    const data = await response.json();
                    const loading = document.getElementById(loadingId);
                    if (loading) loading.remove();

                    if (!response.ok || !data.success) {
                        throw new Error(data.message || data.error || 'Không thể gọi trợ lý AI đánh giá.');
                    }

                    appendAIReviewMessage(data.data.answer, 'assistant');
                } catch (err) {
                    const loading = document.getElementById(loadingId);
                    if (loading) loading.remove();
                    const message = err.message || 'Đã xảy ra lỗi khi gọi GroqCloud API.';
                    appendAIReviewMessage(message, 'assistant');
                    if (error) {
                        error.innerText = message;
                        error.classList.remove('hidden');
                    }
                } finally {
                    button.disabled = false;
                    button.classList.remove('opacity-50', 'cursor-not-allowed');
                }
            }
        </script>
    @endonce
