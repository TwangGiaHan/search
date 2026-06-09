<?php
// HS Code Search Page – Main UI
?>

<!-- ══ Page Container ════════════════════════════════════════════ -->
<div class="relative min-h-screen px-4 py-12">

    <!-- Background decorations -->
    <div class="absolute inset-0 pointer-events-none overflow-hidden">
        <div class="absolute top-0 right-0 w-[500px] h-[500px] bg-brand-600/6 rounded-full blur-[120px]"></div>
        <div class="absolute bottom-0 left-0 w-[400px] h-[400px] bg-indigo-600/5 rounded-full blur-[100px]"></div>
    </div>

    <div class="relative z-10 max-w-5xl mx-auto space-y-8">

        <!-- ── Page Header ───────────────────────────────────────── -->
        <div class="text-center space-y-3">
            <div class="inline-flex items-center gap-2 px-3 py-1.5 bg-brand-500/10 border border-brand-500/20 rounded-full text-brand-400 text-xs font-semibold mb-2">
                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
                HS Code Lookup
            </div>
            <h1 class="text-3xl sm:text-4xl font-extrabold text-white tracking-tight">
                Search HS Codes by Description
            </h1>
            <p class="text-slate-400 max-w-xl mx-auto">
                Enter your product description in English to find matching HS codes with similarity scores.
            </p>
        </div>

        <!-- ── Search Form ───────────────────────────────────────── -->
        <div class="bg-gradient-to-br from-slate-800/80 to-slate-900/80 border border-slate-700/60 rounded-3xl p-6 sm:p-8 backdrop-blur-md shadow-2xl shadow-black/30">

            <form id="search-form" class="space-y-5" autocomplete="off">

                <!-- Textarea input -->
                <div class="space-y-2">
                    <label for="search-query" class="block text-sm font-semibold text-slate-300">
                        Product Description
                        <span class="text-slate-500 font-normal ml-1">(English)</span>
                    </label>
                    <div class="relative">
                        <textarea
                            id="search-query"
                            name="query"
                            rows="3"
                            maxlength="300"
                            placeholder="e.g. Portable digital laptop computer with 16GB RAM and 512GB SSD..."
                            class="w-full bg-slate-900/70 border border-slate-700 hover:border-slate-600 focus:border-brand-500 focus:ring-2 focus:ring-brand-500/20 text-white placeholder-slate-500 rounded-2xl px-5 py-4 text-sm resize-none transition-all outline-none font-sans leading-relaxed"
                        ></textarea>
                        <div id="char-count" class="absolute bottom-3 right-4 text-xs text-slate-600">0/300</div>
                    </div>
                </div>

                <!-- Search Button -->
                <div class="flex flex-col sm:flex-row gap-3 items-start sm:items-center justify-between">
                    <button
                        type="submit"
                        id="sql-search-btn"
                        class="group inline-flex items-center gap-3 px-7 py-3.5 bg-gradient-to-r from-brand-500 to-brand-700 hover:from-brand-400 hover:to-brand-600 text-white font-semibold text-sm rounded-2xl shadow-lg shadow-brand-600/30 hover:shadow-brand-500/50 transition-all duration-300 hover:-translate-y-0.5 disabled:opacity-50 disabled:cursor-not-allowed disabled:hover:translate-y-0"
                    >
                        <!-- Default icon -->
                        <svg id="search-icon" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                        <!-- Spinner (hidden by default) -->
                        <svg id="search-spinner" class="w-4 h-4 animate-spin hidden" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                        </svg>
                        <span id="search-btn-text">Search Database</span>
                    </button>

                    <!-- Quick tips -->
                    <p class="text-xs text-slate-500 max-w-xs">
                        💡 Tip: Use specific product names, materials, and technical specifications for better results.
                    </p>
                </div>
            </form>
        </div>

        <!-- ── SQL Results Area ──────────────────────────────────── -->
        <div id="sql-results-container" class="hidden space-y-4">

            <!-- Results header -->
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div class="w-2 h-2 bg-brand-400 rounded-full animate-pulse-soft"></div>
                    <h2 class="text-base font-semibold text-white">
                        Database Results
                        <span id="result-count" class="text-slate-400 font-normal text-sm ml-1"></span>
                    </h2>
                </div>
                <div id="search-source-badge" class="text-xs px-2.5 py-1 bg-slate-700/60 text-slate-400 rounded-lg font-medium">
                    SQL Search
                </div>
            </div>

            <!-- Results list -->
            <div id="sql-results-list" class="space-y-3"></div>

            <!-- No results state -->
            <div id="no-results-state" class="hidden text-center py-16 space-y-4">
                <div class="w-16 h-16 mx-auto bg-slate-800/60 rounded-3xl flex items-center justify-center">
                    <svg class="w-8 h-8 text-slate-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <div>
                    <p class="text-white font-semibold">No matches found in database</p>
                    <p class="text-slate-400 text-sm mt-1">Try the RAG Document Search below for deeper analysis.</p>
                </div>
            </div>

            <!-- ── RAG Trigger Section ─────────────────────────── -->
            <div id="rag-trigger-section" class="mt-6 p-6 bg-gradient-to-br from-indigo-900/30 to-purple-900/20 border border-indigo-700/40 rounded-3xl">
                <div class="flex flex-col sm:flex-row items-start sm:items-center gap-5">
                    <div class="flex-shrink-0 w-12 h-12 bg-indigo-500/15 border border-indigo-500/30 rounded-2xl flex items-center justify-center">
                        <svg class="w-6 h-6 text-indigo-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"/>
                        </svg>
                    </div>
                    <div class="flex-1 min-w-0">
                        <h3 class="text-sm font-semibold text-white mb-1">Not satisfied with the results?</h3>
                        <p class="text-xs text-slate-400 leading-relaxed">
                            Use our AI-powered RAG engine to search through official bilingual HS Code explanatory documents.
                            The AI will reason through the classification and suggest the most accurate codes.
                        </p>
                    </div>
                    <button
                        id="rag-search-btn"
                        class="flex-shrink-0 group inline-flex items-center gap-2 px-5 py-3 bg-gradient-to-r from-indigo-500 to-purple-600 hover:from-indigo-400 hover:to-purple-500 text-white font-semibold text-sm rounded-2xl shadow-lg shadow-indigo-600/25 hover:shadow-indigo-500/40 transition-all duration-300 hover:-translate-y-0.5 disabled:opacity-50 disabled:cursor-not-allowed"
                    >
                        <svg id="rag-icon" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                        </svg>
                        <svg id="rag-spinner" class="w-4 h-4 animate-spin hidden" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                        </svg>
                        <span id="rag-btn-text">Search in Documents</span>
                    </button>
                </div>
            </div>
        </div>

        <!-- ── RAG Results Area ──────────────────────────────────── -->
        <div id="rag-results-container" class="hidden space-y-4">

            <!-- RAG results header -->
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div class="w-2 h-2 bg-indigo-400 rounded-full animate-pulse-soft"></div>
                    <h2 class="text-base font-semibold text-white">
                        AI Document Search Results
                    </h2>
                </div>
                <div class="text-xs px-2.5 py-1 bg-indigo-900/40 border border-indigo-700/40 text-indigo-400 rounded-lg font-medium">
                    RAG · Qwen AI
                </div>
            </div>

            <!-- AI Reasoning panel -->
            <div id="rag-reasoning-panel" class="hidden p-5 bg-slate-800/50 border border-slate-700/60 rounded-2xl">
                <p class="text-xs text-slate-500 uppercase tracking-widest font-semibold mb-2">AI Reasoning</p>
                <p id="rag-reasoning-text" class="text-sm text-slate-300 leading-relaxed italic"></p>
            </div>

            <!-- RAG Suggestions list -->
            <div id="rag-results-list" class="space-y-3"></div>
        </div>

        <!-- ── Global Error Banner ───────────────────────────────── -->
        <div id="error-banner" class="hidden p-4 bg-red-900/30 border border-red-700/50 text-red-300 rounded-2xl text-sm flex items-center gap-3">
            <svg class="w-5 h-5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
            </svg>
            <span id="error-message"></span>
        </div>

    </div><!-- /max-w -->
</div>

<!-- ════════════════════════════════════════════════════════════════
     Result Card Template (hidden, cloned by JS)
     ═══════════════════════════════════════════════════════════════ -->
<template id="sql-result-card-template">
    <div class="result-card group relative bg-gradient-to-br from-slate-800/70 to-slate-900/70 border border-slate-700/60 rounded-2xl p-5 sm:p-6 hover:border-brand-500/40 transition-all duration-300 hover:-translate-y-0.5 hover:shadow-xl hover:shadow-brand-900/20 backdrop-blur-xs animate-fade-up overflow-hidden">

        <!-- Top Row -->
        <div class="flex flex-wrap items-start justify-between gap-3 mb-4">

            <!-- HS Code -->
            <div class="flex items-center gap-3">
                <div class="px-3 py-1.5 bg-brand-500/15 border border-brand-500/30 rounded-xl">
                    <span class="hs-code-value font-mono text-brand-300 font-bold text-base tracking-widest"></span>
                </div>
                <button class="copy-btn p-1.5 text-slate-500 hover:text-brand-400 hover:bg-brand-500/10 rounded-lg transition-all" title="Copy HS Code">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/>
                    </svg>
                </button>
            </div>

            <!-- Badge + Score -->
            <div class="flex items-center gap-2">
                <span class="match-badge px-2.5 py-1 text-xs font-semibold rounded-lg"></span>
                <span class="score-text text-sm font-bold text-white"></span>
            </div>
        </div>

        <!-- Description -->
        <p class="description-text text-sm text-slate-300 leading-relaxed mb-4"></p>

        <!-- Score Bar -->
        <div class="mb-4">
            <div class="flex items-center justify-between text-xs text-slate-500 mb-1.5">
                <span>Similarity Score</span>
                <span class="score-percent font-medium text-slate-300"></span>
            </div>
            <div class="h-2 bg-slate-700/60 rounded-full overflow-hidden">
                <div class="score-bar h-full rounded-full transition-all" style="width:0%"></div>
            </div>
        </div>

        <!-- Meta Tags Row -->
        <div class="flex flex-wrap gap-2">
            <div class="meta-unit hidden items-center gap-1.5 px-2.5 py-1 bg-slate-700/50 rounded-lg text-xs text-slate-400">
                <svg class="w-3 h-3 text-slate-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                </svg>
                <span class="unit-value"></span>
            </div>
            <div class="meta-division hidden items-center gap-1.5 px-2.5 py-1 bg-slate-700/50 rounded-lg text-xs text-slate-400">
                <svg class="w-3 h-3 text-slate-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                </svg>
                <span class="division-value"></span>
            </div>
            <div class="meta-material hidden items-center gap-1.5 px-2.5 py-1 bg-slate-700/50 rounded-lg text-xs text-slate-400">
                <svg class="w-3 h-3 text-slate-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                </svg>
                <span class="material-value"></span>
            </div>
            <div class="meta-uom hidden items-center gap-1.5 px-2.5 py-1 bg-slate-700/50 rounded-lg text-xs text-slate-400">
                <svg class="w-3 h-3 text-slate-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 6l3 1m0 0l-3 9a5.002 5.002 0 006.001 0M6 7l3 9M6 7l6-2m6 2l3-1m-3 1l-3 9a5.002 5.002 0 006.001 0M18 7l3 9m-3-9l-6-2m0-2v2m0 16V5m0 16H9m3 0h3"/>
                </svg>
                <span class="uom-value"></span>
            </div>
        </div>

        <!-- Hover glow effect -->
        <div class="absolute inset-0 rounded-2xl opacity-0 group-hover:opacity-100 transition-opacity pointer-events-none"
             style="background: radial-gradient(circle at top right, rgba(59,130,246,0.04), transparent 60%)"></div>
    </div>
</template>

<!-- RAG Result Card Template -->
<template id="rag-result-card-template">
    <div class="rag-card group relative bg-gradient-to-br from-indigo-900/20 to-purple-900/10 border border-indigo-700/40 rounded-2xl p-5 sm:p-6 hover:border-indigo-500/50 transition-all duration-300 hover:-translate-y-0.5 hover:shadow-xl hover:shadow-indigo-900/20 backdrop-blur-xs animate-fade-up overflow-hidden">

        <!-- AI Badge -->
        <div class="absolute top-4 right-4 flex items-center gap-1.5 px-2.5 py-1 bg-indigo-500/10 border border-indigo-500/20 rounded-lg">
            <svg class="w-3 h-3 text-indigo-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z"/>
            </svg>
            <span class="text-indigo-400 text-xs font-semibold">AI Suggestion</span>
        </div>

        <!-- HS Code + Confidence -->
        <div class="flex items-center gap-3 mb-3 pr-24">
            <div class="px-3 py-1.5 bg-indigo-500/15 border border-indigo-500/30 rounded-xl">
                <span class="hs-code-value font-mono text-indigo-300 font-bold text-base tracking-widest"></span>
            </div>
            <button class="copy-btn p-1.5 text-slate-500 hover:text-indigo-400 hover:bg-indigo-500/10 rounded-lg transition-all" title="Copy HS Code">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/>
                </svg>
            </button>
        </div>

        <!-- Description -->
        <p class="description-text text-sm text-slate-300 leading-relaxed mb-4"></p>

        <!-- Confidence Bar -->
        <div class="mb-4">
            <div class="flex items-center justify-between text-xs text-slate-500 mb-1.5">
                <span>AI Confidence</span>
                <span class="confidence-percent font-medium text-slate-300"></span>
            </div>
            <div class="h-2 bg-slate-700/60 rounded-full overflow-hidden">
                <div class="confidence-bar h-full bg-gradient-to-r from-indigo-500 to-purple-500 rounded-full" style="width:0%"></div>
            </div>
        </div>

        <!-- AI Reasoning -->
        <div class="p-3 bg-slate-900/50 border border-slate-700/40 rounded-xl">
            <p class="text-xs text-slate-500 mb-1 font-medium">AI Reasoning</p>
            <p class="reasoning-text text-xs text-slate-400 leading-relaxed italic"></p>
        </div>

        <!-- Hover effect -->
        <div class="absolute inset-0 rounded-2xl opacity-0 group-hover:opacity-100 transition-opacity pointer-events-none"
             style="background: radial-gradient(circle at top left, rgba(99,102,241,0.05), transparent 60%)"></div>
    </div>
</template>
