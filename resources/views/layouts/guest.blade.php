<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
        <style>
            html,
            body,
            input,
            textarea,
            select,
            button,
            a,
            label {
                font-family: "Times New Roman", Times, serif !important;
                letter-spacing: 0 !important;
            }
        </style>
    </head>
    <body class="min-h-screen bg-slate-950 font-sans text-gray-900 antialiased">
        <div class="relative flex min-h-screen items-center justify-center overflow-hidden px-4 py-10">
            <div class="absolute inset-0 bg-[radial-gradient(circle_at_top_left,_rgba(37,99,235,.45),_transparent_34rem),radial-gradient(circle_at_bottom_right,_rgba(124,58,237,.38),_transparent_32rem)]"></div>
            <div class="absolute inset-0 bg-slate-950/35"></div>

            <div class="relative grid w-full max-w-5xl overflow-hidden rounded-3xl border border-white/15 bg-white/95 shadow-2xl backdrop-blur lg:grid-cols-[1.05fr_.95fr]">
                <div class="hidden bg-gradient-to-br from-blue-700 via-indigo-700 to-violet-700 p-10 text-white lg:flex lg:flex-col lg:justify-between">
                    <div>
                        <div class="mb-8 flex h-14 w-14 items-center justify-center rounded-2xl bg-white/15 shadow-lg ring-1 ring-white/20">
                            <svg class="h-7 w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 3v18m7-14v10M5 9v6" />
                            </svg>
                        </div>
                        <h1 class="text-3xl font-extrabold leading-tight">
                            Ứng dụng phân tích cảm xúc trong đánh giá sản phẩm thương mại điện tử
                        </h1>
                        <p class="mt-4 text-sm leading-6 text-blue-100">
                            Thu thập bình luận, phân tích cảm xúc, tạo tóm tắt AI và hỗ trợ người bán phản hồi khách hàng trên Tiki/Lazada.
                        </p>
                    </div>

                    <div class="grid grid-cols-3 gap-3 text-sm">
                        <div class="rounded-2xl bg-white/10 p-4 ring-1 ring-white/15">
                            <p class="font-extrabold">Thu thập</p>
                            <p class="mt-1 text-blue-100">Tiki & Lazada</p>
                        </div>
                        <div class="rounded-2xl bg-white/10 p-4 ring-1 ring-white/15">
                            <p class="font-extrabold">Trí tuệ AI</p>
                            <p class="mt-1 text-blue-100">Gemini & Groq</p>
                        </div>
                        <div class="rounded-2xl bg-white/10 p-4 ring-1 ring-white/15">
                            <p class="font-extrabold">Vai trò</p>
                            <p class="mt-1 text-blue-100">Người mua/bán</p>
                        </div>
                    </div>
                </div>

                <main class="p-6 sm:p-8 lg:p-10">
                    <div class="mb-8 text-center lg:hidden">
                        <div class="mx-auto mb-4 flex h-14 w-14 items-center justify-center rounded-2xl bg-gradient-to-br from-blue-600 to-violet-600 text-white shadow-lg">
                            <svg class="h-7 w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 3v18m7-14v10M5 9v6" />
                            </svg>
                        </div>
                        <h1 class="text-xl font-extrabold text-gray-900">Phân tích cảm xúc TMĐT</h1>
                    </div>

                    {{ $slot }}
                </main>
            </div>
        </div>
    </body>
</html>
