<?php
// Home page – Landing / Hero section
?>
<!-- ══ Hero Section ══════════════════════════════════════════════ -->
<section class="relative min-h-[92vh] flex flex-col items-center justify-center overflow-hidden px-4">

    <!-- Background Glow Effects -->
    <div class="absolute inset-0 pointer-events-none overflow-hidden">
        <div class="absolute top-1/4 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[700px] h-[700px] bg-brand-600/10 rounded-full blur-[120px]"></div>
        <div class="absolute bottom-0 right-1/4 w-[400px] h-[400px] bg-indigo-600/8 rounded-full blur-[100px]"></div>
        <div class="absolute top-0 left-1/4 w-[300px] h-[300px] bg-cyan-600/6 rounded-full blur-[80px]"></div>
        <!-- Grid pattern -->
        <div class="absolute inset-0 opacity-[0.03]"
             style="background-image: linear-gradient(rgba(99,179,237,1) 1px, transparent 1px), linear-gradient(90deg, rgba(99,179,237,1) 1px, transparent 1px); background-size: 48px 48px;"></div>
    </div>

    <!-- Content -->
    <div class="relative z-10 max-w-4xl mx-auto text-center space-y-8">

        <!-- Eyebrow badge -->
        <div class="inline-flex items-center gap-2 px-4 py-2 bg-brand-500/10 border border-brand-500/25 rounded-full text-brand-300 text-sm font-medium animate-fade-up"
             style="animation-delay: 0.1s; opacity:0; animation-fill-mode:forwards">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z"/>
            </svg>
            AI-Powered HS Code Classification
        </div>

        <!-- Headline -->
        <h1 class="text-5xl sm:text-6xl lg:text-7xl font-extrabold tracking-tight leading-tight animate-fade-up"
            style="animation-delay: 0.2s; opacity:0; animation-fill-mode:forwards">
            <span class="text-white">Find the Right</span><br>
            <span class="bg-gradient-to-r from-brand-400 via-cyan-300 to-indigo-400 bg-clip-text text-transparent">
                HS Code
            </span>
            <span class="text-white">, Instantly</span>
        </h1>

        <!-- Subtitle -->
        <p class="text-lg sm:text-xl text-slate-400 max-w-2xl mx-auto leading-relaxed animate-fade-up"
           style="animation-delay: 0.3s; opacity:0; animation-fill-mode:forwards">
            Describe your product in English and our AI agent will search through
            <span class="text-slate-200 font-medium">300,000+ HS Codes</span> with similarity scoring.
            No match? Let the RAG engine search official classification documents.
        </p>

        <!-- CTA Button -->
        <div class="flex flex-col sm:flex-row gap-4 justify-center items-center animate-fade-up"
             style="animation-delay: 0.4s; opacity:0; animation-fill-mode:forwards">
            <a href="hscode" id="hero-start-btn"
               class="group relative inline-flex items-center gap-3 px-8 py-4 bg-gradient-to-r from-brand-500 to-brand-700 hover:from-brand-400 hover:to-brand-600 text-white font-semibold text-base rounded-2xl shadow-xl shadow-brand-600/30 hover:shadow-brand-500/50 transition-all duration-300 hover:-translate-y-0.5">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
                Start Searching
                <svg class="w-4 h-4 group-hover:translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
                </svg>
            </a>
            <span class="text-slate-500 text-sm">No registration required</span>
        </div>

        <!-- Stats Row -->
        <div class="grid grid-cols-3 gap-6 max-w-xl mx-auto pt-4 animate-fade-up"
             style="animation-delay: 0.5s; opacity:0; animation-fill-mode:forwards">
            <?php
            $stats = [
                ['value' => '300K+', 'label' => 'HS Codes'],
                ['value' => 'AI',    'label' => 'RAG Engine'],
                ['value' => '100%',  'label' => 'Score Match'],
            ];
            foreach ($stats as $stat): ?>
            <div class="text-center p-4 bg-white/3 border border-white/8 rounded-2xl backdrop-blur-xs hover:bg-white/5 transition-colors">
                <div class="text-2xl font-bold bg-gradient-to-r from-white to-slate-300 bg-clip-text text-transparent">
                    <?= $stat['value'] ?>
                </div>
                <div class="text-xs text-slate-500 mt-1 font-medium"><?= $stat['label'] ?></div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- Scroll indicator -->
    <div class="absolute bottom-8 left-1/2 -translate-x-1/2 animate-bounce opacity-40">
        <svg class="w-6 h-6 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
        </svg>
    </div>
</section>

<!-- ══ Features Section ════════════════════════════════════════ -->
<section class="py-24 px-4 border-t border-slate-800/60">
    <div class="max-w-6xl mx-auto">
        <h2 class="text-3xl font-bold text-center text-white mb-3">How It Works</h2>
        <p class="text-center text-slate-400 mb-16 max-w-lg mx-auto">Two-stage intelligent search ensures maximum coverage</p>

        <div class="grid md:grid-cols-2 gap-6">
            <!-- Feature 1 -->
            <div class="group relative p-8 bg-gradient-to-br from-slate-800/60 to-slate-900/60 border border-slate-700/60 rounded-3xl hover:border-brand-500/40 transition-all duration-300 hover:-translate-y-1 hover:shadow-2xl hover:shadow-brand-900/20 backdrop-blur-xs">
                <div class="w-12 h-12 bg-gradient-to-br from-brand-400/20 to-brand-600/20 border border-brand-500/30 rounded-2xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform">
                    <svg class="w-6 h-6 text-brand-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582 4 8 4"/>
                    </svg>
                </div>
                <div class="inline-flex items-center gap-1.5 px-2.5 py-1 bg-brand-500/10 text-brand-400 text-xs font-semibold rounded-lg mb-3">Step 1</div>
                <h3 class="text-xl font-bold text-white mb-3">SQL Database Search</h3>
                <p class="text-slate-400 leading-relaxed">
                    Instantly searches through 300,000+ HS codes using MySQL FULLTEXT matching.
                    Each result comes with a <span class="text-brand-300 font-medium">similarity score (0–100%)</span>
                    so you know exactly how confident the match is.
                </p>
            </div>

            <!-- Feature 2 -->
            <div class="group relative p-8 bg-gradient-to-br from-slate-800/60 to-slate-900/60 border border-slate-700/60 rounded-3xl hover:border-indigo-500/40 transition-all duration-300 hover:-translate-y-1 hover:shadow-2xl hover:shadow-indigo-900/20 backdrop-blur-xs">
                <div class="w-12 h-12 bg-gradient-to-br from-indigo-400/20 to-indigo-600/20 border border-indigo-500/30 rounded-2xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform">
                    <svg class="w-6 h-6 text-indigo-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"/>
                    </svg>
                </div>
                <div class="inline-flex items-center gap-1.5 px-2.5 py-1 bg-indigo-500/10 text-indigo-400 text-xs font-semibold rounded-lg mb-3">Step 2</div>
                <h3 class="text-xl font-bold text-white mb-3">RAG Document Search</h3>
                <p class="text-slate-400 leading-relaxed">
                    When database search isn't enough, activate the RAG engine to search through
                    <span class="text-indigo-300 font-medium">official bilingual HS Code explanatory documents</span>
                    using Qwen AI for deep reasoning and accurate suggestions.
                </p>
            </div>
        </div>
    </div>
</section>
