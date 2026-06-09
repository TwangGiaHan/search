<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="<?= htmlspecialchars($description ?? 'HS Code Agent – AI-powered HS Code lookup tool') ?>">
    <title><?= htmlspecialchars($title ?? 'HS Code Agent') ?></title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'ui-sans-serif', 'system-ui'],
                        mono: ['JetBrains Mono', 'ui-monospace'],
                    },
                    colors: {
                        brand: {
                            50:  '#eef9ff',
                            100: '#d8f1ff',
                            200: '#b9e7ff',
                            300: '#87d7fe',
                            400: '#4dbcfd',
                            500: '#23a0fa',
                            600: '#0b82ef',
                            700: '#0a6ad8',
                            800: '#0f57af',
                            900: '#124a8a',
                            950: '#0e2e55',
                        },
                        surface: {
                            50:  '#f8fafc',
                            100: '#f1f5f9',
                            800: '#1e293b',
                            850: '#172033',
                            900: '#0f172a',
                            950: '#080f1e',
                        }
                    },
                    animation: {
                        'score-fill': 'scoreFill 1.2s cubic-bezier(0.22,1,0.36,1) forwards',
                        'fade-up':    'fadeUp 0.5s ease forwards',
                        'pulse-soft': 'pulseSoft 2s ease-in-out infinite',
                        'shimmer':    'shimmer 1.8s ease-in-out infinite',
                    },
                    keyframes: {
                        scoreFill: {
                            '0%':   { width: '0%' },
                            '100%': { width: 'var(--score-width)' },
                        },
                        fadeUp: {
                            '0%':   { opacity: '0', transform: 'translateY(16px)' },
                            '100%': { opacity: '1', transform: 'translateY(0)' },
                        },
                        pulseSoft: {
                            '0%, 100%': { opacity: '0.6' },
                            '50%':      { opacity: '1' },
                        },
                        shimmer: {
                            '0%':   { backgroundPosition: '-200% 0' },
                            '100%': { backgroundPosition: '200% 0' },
                        },
                    },
                    backdropBlur: { xs: '2px' },
                }
            }
        }
    </script>

    <!-- Custom CSS -->
    <link rel="stylesheet" href="../webcore/css/app.css">
</head>
<body class="bg-surface-950 text-slate-100 font-sans antialiased min-h-screen flex flex-col">

    <!-- ══ Navigation ════════════════════════════════════════════ -->
    <nav class="sticky top-0 z-50 border-b border-slate-800/60 backdrop-blur-md bg-surface-950/80">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">

            <!-- Logo -->
            <a href="../" class="flex items-center gap-3 group" id="nav-logo">
                <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-brand-400 to-brand-700 flex items-center justify-center shadow-lg shadow-brand-600/30 group-hover:shadow-brand-500/50 transition-shadow">
                    <svg class="w-5 h-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                </div>
                <div>
                    <span class="text-base font-bold bg-gradient-to-r from-white to-slate-300 bg-clip-text text-transparent tracking-tight">HS Code</span>
                    <span class="text-base font-bold text-brand-400 ml-1">Agent</span>
                </div>
            </a>

            <!-- Nav Links -->
            <div class="hidden md:flex items-center gap-1">
                <a href="../" id="nav-home"
                   class="px-4 py-2 text-sm font-medium text-slate-400 hover:text-white hover:bg-white/5 rounded-lg transition-all">
                    Home
                </a>
                <a href="../hscode" id="nav-search"
                   class="px-4 py-2 text-sm font-medium text-slate-400 hover:text-white hover:bg-white/5 rounded-lg transition-all">
                    Search
                </a>
            </div>

            <!-- Badge -->
            <div class="flex items-center gap-2">
                <span class="hidden sm:inline-flex items-center gap-1.5 px-3 py-1.5 bg-brand-500/10 border border-brand-500/20 text-brand-400 text-xs font-semibold rounded-full">
                    <span class="w-1.5 h-1.5 bg-brand-400 rounded-full animate-pulse-soft"></span>
                    AI Powered
                </span>
            </div>
        </div>
    </nav>

    <!-- ══ Main Content ══════════════════════════════════════════ -->
    <main class="flex-1">
        <?php require $content; ?>
    </main>

    <!-- ══ Footer ════════════════════════════════════════════════ -->
    <footer class="border-t border-slate-800/60 py-6 mt-auto">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row items-center justify-between gap-3">
            <p class="text-sm text-slate-500">
                &copy; <?= date('Y') ?> HS Code Agent. All rights reserved.
            </p>
            <p class="text-xs text-slate-600">
                Built with PHP MVC · Tailwind CSS · AI-powered RAG
            </p>
        </div>
    </footer>

    <!-- ══ Scripts ════════════════════════════════════════════════ -->
    <script src="../webcore/js/app.js"></script>
    <script src="../webcore/js/rag.js"></script>
</body>
</html>
