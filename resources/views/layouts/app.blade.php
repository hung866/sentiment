<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <script>
            // Tải thiết lập trước khi hiển thị để tránh nhấp nháy giao diện
            (function() {
                // Chế độ tối
                if (localStorage.getItem('dark_mode') === 'true') {
                    document.documentElement.classList.add('dark-mode');
                }
                
                // Cỡ chữ
                const fontSize = localStorage.getItem('font_size') || 'medium-font';
                document.documentElement.classList.add(fontSize);
            })();

            // Hàm điều khiển giao diện
            function toggleDarkMode() {
                const isDark = document.documentElement.classList.toggle('dark-mode');
                document.body.classList.toggle('dark-mode', isDark);
                localStorage.setItem('dark_mode', isDark);
            }

            function setFontSize(size) {
                document.documentElement.classList.remove('small-font', 'medium-font', 'large-font');
                document.body.classList.remove('small-font', 'medium-font', 'large-font');
                
                document.documentElement.classList.add(size);
                document.body.classList.add(size);
                
                localStorage.setItem('font_size', size);
            }

            function setLanguage(lang) {
                localStorage.setItem('language', lang);
                alert('Đã chuyển ngôn ngữ sang: ' + (lang === 'vi' ? 'Tiếng Việt' : 'Tiếng Anh') + ' (mô phỏng giao diện)');
            }
        </script>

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

            /* Tổng thể ứng dụng */
            .app-bg { background-color: #f8fafc; }
            
            /* Layout & Box */
            .beautiful-card {
                background: #ffffff;
                border-radius: 1rem;
                box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.05), 0 8px 10px -6px rgba(0, 0, 0, 0.01);
                border: 1px solid #f3f4f6;
                overflow: hidden;
            }
            
            .comment-card {
                background: #ffffff;
                border-radius: 0.75rem;
                border: 1px solid #e5e7eb;
                box-shadow: 0 2px 4px 0 rgba(0, 0, 0, 0.02);
                transition: all 0.2s ease-in-out;
            }
            .comment-card:hover {
                box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
                transform: translateY(-2px);
                border-color: #d1d5db;
            }
            
            /* Inputs */
            .modern-input {
                width: 100%;
                border-radius: 0.75rem;
                border: 2px solid #e5e7eb;
                padding: 1rem 1.25rem;
                font-size: 1.125rem;
                outline: none;
                transition: all 0.2s;
                background: #f9fafb;
            }
            .modern-input:focus {
                border-color: #6366f1;
                background: #ffffff;
                box-shadow: 0 0 0 4px rgba(99, 102, 241, 0.15);
            }
            
            /* Buttons */
            .gradient-btn {
                background: linear-gradient(135deg, #4f46e5, #9333ea);
                color: white;
                border: none;
                border-radius: 0.75rem;
                font-weight: 700;
                cursor: pointer;
                transition: all 0.2s;
                box-shadow: 0 4px 6px -1px rgba(79, 70, 229, 0.3);
                display: inline-flex;
                align-items: center;
                justify-content: center;
                padding: 0.75rem 1.5rem;
            }
            .gradient-btn:hover { transform: translateY(-2px); box-shadow: 0 8px 12px -1px rgba(79, 70, 229, 0.4); opacity: 0.95; }
            .gradient-btn:disabled { opacity: 0.6; cursor: not-allowed; transform: none !important; }
            
            .gradient-btn-yellow {
                background: linear-gradient(135deg, #f59e0b, #d97706);
                color: white;
                border: none;
                border-radius: 0.75rem;
                font-weight: 800;
                cursor: pointer;
                transition: all 0.2s;
                box-shadow: 0 4px 6px -1px rgba(245, 158, 11, 0.3);
                display: inline-flex;
                align-items: center;
                justify-content: center;
                padding: 1rem 2rem;
                letter-spacing: 0.05em;
            }
            .gradient-btn-yellow:hover { transform: translateY(-2px); box-shadow: 0 8px 12px -1px rgba(245, 158, 11, 0.4); opacity: 0.95; }
            .gradient-btn-yellow:disabled { opacity: 0.6; cursor: not-allowed; transform: none !important; }
            
            /* Tabs */
            .pill-tab {
                padding: 0.75rem 1.5rem;
                border-radius: 9999px;
                font-weight: 600;
                cursor: pointer;
                transition: all 0.2s;
                border: 1px solid transparent;
                background: transparent;
                color: #6b7280;
                display: inline-flex;
                align-items: center;
                gap: 0.5rem;
            }
            .pill-tab:hover { background: #f3f4f6; color: #374151; }
            .pill-tab.active-blue {
                background: #eff6ff; border-color: #bfdbfe; color: #2563eb;
                box-shadow: 0 1px 2px 0 rgba(0,0,0,0.05);
            }
            .pill-tab.active-orange {
                background: #fff7ed; border-color: #fed7aa; color: #ea580c;
                box-shadow: 0 1px 2px 0 rgba(0,0,0,0.05);
            }

            /* Custom scrollbar */
            .custom-scrollbar::-webkit-scrollbar { width: 6px; }
            .custom-scrollbar::-webkit-scrollbar-track { background: #f1f1f1; border-radius: 4px; }
            .custom-scrollbar::-webkit-scrollbar-thumb { background: #d1d5db; border-radius: 4px; }
            .custom-scrollbar::-webkit-scrollbar-thumb:hover { background: #9ca3af; }

            /* =====================
               SETTINGS CLASSES
               ===================== */
            /* Font Sizes */
            html.small-font, body.small-font { font-size: 14px; }
            html.medium-font, body.medium-font { font-size: 16px; }
            html.large-font, body.large-font { font-size: 18px; }

            /* Dark Mode */
            html.dark-mode body, body.dark-mode.app-bg {
                background-color: #1f2937 !important;
                color: #f3f4f6 !important;
            }
            html.dark-mode .beautiful-card,
            html.dark-mode .comment-card,
            html.dark-mode header,
            html.dark-mode nav.bg-white,
            html.dark-mode .bg-white {
                background-color: #374151 !important;
                border-color: #4b5563 !important;
                color: #f3f4f6 !important;
            }
            html.dark-mode .text-gray-800,
            html.dark-mode .text-gray-900,
            html.dark-mode .text-gray-700,
            html.dark-mode .text-gray-500 {
                color: #e5e7eb !important;
            }
            html.dark-mode .modern-input,
            html.dark-mode .bg-gray-50 {
                background-color: #4b5563 !important;
                border-color: #6b7280 !important;
                color: #f3f4f6 !important;
            }

            .app-bg {
                background:
                    radial-gradient(circle at top left, rgba(59, 130, 246, 0.10), transparent 32rem),
                    radial-gradient(circle at top right, rgba(124, 58, 237, 0.10), transparent 28rem),
                    #f8fafc;
            }
            .app-container { max-width: 72rem; margin: 0 auto; padding: 2rem 1rem; }
            @media (min-width: 640px) { .app-container { padding-left: 1.5rem; padding-right: 1.5rem; } }
            @media (min-width: 1024px) { .app-container { padding-left: 2rem; padding-right: 2rem; } }

            .page-header-inner {
                max-width: 72rem;
                margin: 0 auto;
                padding: 1.5rem 1rem;
            }
            @media (min-width: 640px) { .page-header-inner { padding-left: 1.5rem; padding-right: 1.5rem; } }
            @media (min-width: 1024px) { .page-header-inner { padding-left: 2rem; padding-right: 2rem; } }

            .ui-card {
                background: rgba(255, 255, 255, 0.96);
                border: 1px solid #e5e7eb;
                border-radius: 1.35rem;
                box-shadow: 0 20px 50px -34px rgba(15, 23, 42, 0.48);
            }
            .ui-panel {
                background: #ffffff;
                border: 1px solid #e5e7eb;
                border-radius: 1.15rem;
                box-shadow: 0 10px 30px -24px rgba(15, 23, 42, 0.55);
            }
            .stat-card {
                background: linear-gradient(180deg, #ffffff, #f8fafc);
                border: 1px solid #e5e7eb;
                border-radius: 1.15rem;
                padding: 1rem;
                box-shadow: 0 8px 24px -20px rgba(15, 23, 42, 0.55);
            }
            .ui-input {
                width: 100%;
                border-radius: 1.05rem;
                border: 1px solid #dbe3ef;
                background: #f8fafc;
                color: #111827;
                padding: 0.95rem 1rem;
                transition: border-color .2s, box-shadow .2s, background .2s;
            }
            .ui-input:focus {
                outline: none;
                border-color: #3b82f6;
                background: #ffffff;
                box-shadow: 0 0 0 4px rgba(59, 130, 246, .16);
            }
            .ui-button {
                display: inline-flex;
                align-items: center;
                justify-content: center;
                gap: .5rem;
                border-radius: 1rem;
                padding: .8rem 1.15rem;
                font-weight: 800;
                color: #ffffff;
                background: linear-gradient(135deg, #2563eb, #7c3aed);
                box-shadow: 0 12px 24px -16px rgba(37, 99, 235, .8);
                transition: transform .2s, box-shadow .2s, opacity .2s;
            }
            .ui-button:hover { transform: translateY(-1px); box-shadow: 0 18px 30px -18px rgba(37, 99, 235, .9); }
            .ui-button:disabled { opacity: .6; cursor: not-allowed; transform: none; }
            .ui-button-soft {
                color: #1d4ed8;
                background: #eff6ff;
                border: 1px solid #bfdbfe;
                box-shadow: none;
            }
            .ui-alert {
                border-radius: 1rem;
                border: 1px solid;
                padding: 1rem;
                font-weight: 600;
            }
            .ui-badge {
                display: inline-flex;
                align-items: center;
                border-radius: 999px;
                padding: .25rem .65rem;
                font-size: .75rem;
                font-weight: 800;
                line-height: 1rem;
            }
            .line-clamp-3 {
                display: -webkit-box;
                -webkit-line-clamp: 3;
                -webkit-box-orient: vertical;
                overflow: hidden;
            }

            html.dark-mode .app-bg {
                background:
                    radial-gradient(circle at top left, rgba(59, 130, 246, 0.16), transparent 30rem),
                    radial-gradient(circle at top right, rgba(124, 58, 237, 0.14), transparent 28rem),
                    #0f172a !important;
            }
            html.dark-mode .ui-card,
            html.dark-mode .ui-panel,
            html.dark-mode .stat-card {
                background: #111827 !important;
                border-color: #374151 !important;
                color: #f9fafb !important;
            }
            html.dark-mode .ui-input {
                background: #1f2937 !important;
                border-color: #4b5563 !important;
                color: #f9fafb !important;
            }
            html.dark-mode .ui-input::placeholder { color: #9ca3af; }
            html.dark-mode .ui-button-soft {
                background: rgba(37, 99, 235, .14) !important;
                color: #bfdbfe !important;
                border-color: rgba(96, 165, 250, .35) !important;
            }
        </style>
    </head>
    <body class="font-sans antialiased app-bg">
        <script>
            // Sync body classes for compatibility
            if (localStorage.getItem('dark_mode') === 'true') document.body.classList.add('dark-mode');
            document.body.classList.add(localStorage.getItem('font_size') || 'medium-font');
        </script>
        <div class="min-h-screen">
            @include('layouts.navigation')

            <!-- Page Heading -->
            @isset($header)
                <header class="border-b border-gray-200/80 bg-white/80 shadow-sm backdrop-blur-xl dark:border-gray-700 dark:bg-gray-900/80">
                    <div class="page-header-inner">
                        {{ $header }}
                    </div>
                </header>
            @endisset

            <!-- Page Content -->
            <main>
                {{ $slot }}
            </main>
        </div>
    </body>
</html>
