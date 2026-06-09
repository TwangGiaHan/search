/**
 * rag.js – RAG Document Search Handler
 * Triggered by the "Search in Documents" button.
 * Sends AJAX request to /hscode/rag-search and renders AI suggestions.
 */
'use strict';

document.addEventListener('DOMContentLoaded', () => {

    // ── DOM refs ──────────────────────────────────────────────
    const ragBtn           = document.getElementById('rag-search-btn');
    const ragIcon          = document.getElementById('rag-icon');
    const ragSpinner       = document.getElementById('rag-spinner');
    const ragBtnText       = document.getElementById('rag-btn-text');
    const ragContainer     = document.getElementById('rag-results-container');
    const ragList          = document.getElementById('rag-results-list');
    const ragReasoningPanel= document.getElementById('rag-reasoning-panel');
    const ragReasoningText = document.getElementById('rag-reasoning-text');
    const ragCardTemplate  = document.getElementById('rag-result-card-template');

    if (!ragBtn) return;

    // ── RAG Button Click ──────────────────────────────────────
    ragBtn.addEventListener('click', async () => {
        const query = window.AppSearch?.currentQuery?.() || '';
        if (!query) {
            window.AppSearch?.showError('Please run a database search first, then click "Search in Documents".');
            return;
        }
        await runRagSearch(query);
    });

    // ── Run RAG search ────────────────────────────────────────
    async function runRagSearch(query) {
        setRagLoading(true);
        window.AppSearch?.hideError();

        try {
            const formData = new FormData();
            formData.append('query', query);

            const response = await fetch(window.AppSearch.getBaseUrl() + '/hscode/rag-search', {
                method: 'POST',
                body:   formData,
            });

            if (!response.ok) {
                throw new Error(`HTTP ${response.status}`);
            }

            const json = await response.json();

            if (!json.success) {
                window.AppSearch?.showError(json.message || 'RAG search failed.');
                return;
            }

            renderRagResults(json.data);

        } catch (err) {
            window.AppSearch?.showError('RAG search network error: ' + err.message);
        } finally {
            setRagLoading(false);
        }
    }

    // ── Render RAG Results ────────────────────────────────────
    function renderRagResults(data) {
        const suggestions = data.suggestions || [];
        const reasoning   = data.reasoning   || '';

        // Show container
        ragContainer.classList.remove('hidden');
        ragList.innerHTML = '';

        // Reasoning panel
        if (reasoning) {
            ragReasoningPanel.classList.remove('hidden');
            ragReasoningText.textContent = reasoning;
        } else {
            ragReasoningPanel.classList.add('hidden');
        }

        // No suggestions
        if (suggestions.length === 0) {
            ragList.innerHTML = `
                <div class="text-center py-10 space-y-3">
                    <div class="w-14 h-14 mx-auto bg-slate-800/60 rounded-3xl flex items-center justify-center">
                        <svg class="w-7 h-7 text-slate-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <p class="text-slate-400 text-sm">
                        ${data.success === false
                            ? (data.reasoning || 'No documents available for RAG search.')
                            : 'No AI suggestions generated. Try a more specific description.'}
                    </p>
                </div>
            `;
            ragContainer.scrollIntoView({ behavior: 'smooth', block: 'start' });
            return;
        }

        // Build cards
        suggestions.forEach((item, idx) => {
            const card = buildRagCard(item, idx);
            ragList.appendChild(card);
        });

        // Animate confidence bars
        requestAnimationFrame(() => {
            setTimeout(() => {
                document.querySelectorAll('#rag-results-list .confidence-bar').forEach((bar, i) => {
                    const target = bar.style.getPropertyValue('--target-width') || '0%';
                    setTimeout(() => {
                        bar.style.transition = 'width 1.4s cubic-bezier(0.22, 1, 0.36, 1)';
                        bar.style.width = target;
                    }, 150 + i * 120);
                });
            }, 100);
        });

        // Scroll to results
        setTimeout(() => ragContainer.scrollIntoView({ behavior: 'smooth', block: 'start' }), 200);
    }

    // ── Build RAG Card ────────────────────────────────────────
    function buildRagCard(item, idx) {
        const tpl        = ragCardTemplate.content.cloneNode(true);
        const card       = tpl.querySelector('.rag-card');
        const confidence = parseFloat(item.confidence) || 0;

        // HS Code
        card.querySelector('.hs-code-value').textContent = item.hs_code || '—';

        // Description
        card.querySelector('.description-text').textContent = item.description || '—';

        // Confidence
        card.querySelector('.confidence-percent').textContent = confidence.toFixed(0) + '%';

        // Confidence bar (animated)
        const bar = card.querySelector('.confidence-bar');
        bar.style.setProperty('--target-width', confidence + '%');
        bar.style.width = '0%';

        // AI Reasoning
        card.querySelector('.reasoning-text').textContent = item.reasoning || 'No reasoning provided.';

        // Copy button
        card.querySelector('.copy-btn').addEventListener('click', () => {
            window.AppSearch?.copyToClipboard(item.hs_code, card.querySelector('.copy-btn'));
        });

        return card;
    }

    // ── RAG Loading State ─────────────────────────────────────
    function setRagLoading(loading) {
        ragBtn.disabled = loading;
        ragIcon.classList.toggle('hidden', loading);
        ragSpinner.classList.toggle('hidden', !loading);
        ragBtnText.textContent = loading ? 'Analyzing Documents…' : 'Search in Documents';
    }

});
