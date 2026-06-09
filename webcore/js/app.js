/**
 * app.js – Main search controller
 * Handles SQL search form submission, result rendering,
 * score bar animation, and copy-to-clipboard functionality.
 */
'use strict';

// ── DOM References ────────────────────────────────────────────
const searchForm       = document.getElementById('search-form');
const searchQuery      = document.getElementById('search-query');
const charCount        = document.getElementById('char-count');
const sqlSearchBtn     = document.getElementById('sql-search-btn');
const searchIcon       = document.getElementById('search-icon');
const searchSpinner    = document.getElementById('search-spinner');
const searchBtnText    = document.getElementById('search-btn-text');

const sqlResultsContainer = document.getElementById('sql-results-container');
const sqlResultsList      = document.getElementById('sql-results-list');
const resultCount         = document.getElementById('result-count');
const noResultsState      = document.getElementById('no-results-state');
const ragTriggerSection   = document.getElementById('rag-trigger-section');
const errorBanner         = document.getElementById('error-banner');
const errorMessage        = document.getElementById('error-message');

// Template
const sqlCardTemplate = document.getElementById('sql-result-card-template');

// ── State ─────────────────────────────────────────────────────
let currentQuery = '';

// ── Char Counter ──────────────────────────────────────────────
if (searchQuery && charCount) {
    searchQuery.addEventListener('input', () => {
        const len = searchQuery.value.length;
        charCount.textContent = `${len}/300`;
        charCount.classList.toggle('text-amber-400', len > 250);
        charCount.classList.toggle('text-red-400',   len >= 300);
    });
}

// ── Form Submit ───────────────────────────────────────────────
if (searchForm) {
    searchForm.addEventListener('submit', async (e) => {
        e.preventDefault();
        const query = searchQuery.value.trim();
        if (!query) return;
        currentQuery = query;
        await runSqlSearch(query);
    });
}

// ── SQL Search ────────────────────────────────────────────────
async function runSqlSearch(query) {
    setSearchLoading(true);
    hideError();
    hideRagResults();

    try {
        const formData = new FormData();
        formData.append('query', query);

        const response = await fetch(getBaseUrl() + '/hscode/search', {
            method: 'POST',
            body: formData,
        });

        const json = await response.json();

        if (!json.success) {
            showError(json.message || 'Search failed. Please try again.');
            return;
        }

        renderSqlResults(json.data);

    } catch (err) {
        showError('Network error: ' + err.message);
    } finally {
        setSearchLoading(false);
    }
}

// ── Render SQL Results ────────────────────────────────────────
function renderSqlResults(data) {
    const results = data.results || [];

    // Show container
    sqlResultsContainer.classList.remove('hidden');

    // Clear previous
    sqlResultsList.innerHTML = '';

    // Show/hide states
    const hasResults = results.length > 0;
    noResultsState.classList.toggle('hidden', hasResults);
    ragTriggerSection.classList.toggle('hidden', false); // always show RAG option

    if (hasResults) {
        resultCount.textContent = `· ${results.length} result${results.length > 1 ? 's' : ''} found`;
        results.forEach((item, idx) => {
            const card = buildSqlCard(item, idx);
            sqlResultsList.appendChild(card);
        });

        // Animate score bars after paint
        requestAnimationFrame(() => {
            setTimeout(() => animateScoreBars(), 100);
        });
    } else {
        resultCount.textContent = '· No results';
    }

    // Smooth scroll to results
    setTimeout(() => sqlResultsContainer.scrollIntoView({ behavior: 'smooth', block: 'start' }), 150);
}

// ── Build SQL Result Card ─────────────────────────────────────
function buildSqlCard(item, idx) {
    const tpl   = sqlCardTemplate.content.cloneNode(true);
    const card  = tpl.querySelector('.result-card');
    const score = parseFloat(item.score) || 0;

    // HS Code
    card.querySelector('.hs-code-value').textContent = item.hs_code;

    // Description
    card.querySelector('.description-text').textContent = item.description;

    // Score
    card.querySelector('.score-text').textContent    = score.toFixed(1) + '%';
    card.querySelector('.score-percent').textContent = score.toFixed(1) + '%';

    // Score bar (start at 0, will animate)
    const bar = card.querySelector('.score-bar');
    bar.style.setProperty('--target-width', score + '%');
    bar.style.width = '0%';

    // Score bar color
    const badge = item.badge || {};
    const color = badge.color || 'red';
    bar.classList.add(color === 'green' ? 'high' : color === 'yellow' ? 'moderate' : 'low');

    // Badge label
    const badgeEl = card.querySelector('.match-badge');
    badgeEl.textContent = badge.label || 'Match';
    badgeEl.classList.add(color);

    // Meta tags
    if (item.unit) {
        const el = card.querySelector('.meta-unit');
        el.classList.remove('hidden');
        el.classList.add('flex');
        el.querySelector('.unit-value').textContent = 'Unit: ' + item.unit;
    }
    if (item.division) {
        const el = card.querySelector('.meta-division');
        el.classList.remove('hidden');
        el.classList.add('flex');
        el.querySelector('.division-value').textContent = 'Division: ' + item.division;
    }
    if (item.material_type) {
        const el = card.querySelector('.meta-material');
        el.classList.remove('hidden');
        el.classList.add('flex');
        el.querySelector('.material-value').textContent = item.material_type;
    }
    if (item.base_uom) {
        const el = card.querySelector('.meta-uom');
        el.classList.remove('hidden');
        el.classList.add('flex');
        el.querySelector('.uom-value').textContent = 'UoM: ' + item.base_uom;
    }

    // Copy button
    card.querySelector('.copy-btn').addEventListener('click', () => {
        copyToClipboard(item.hs_code, card.querySelector('.copy-btn'));
    });

    return card;
}

// ── Animate score bars ────────────────────────────────────────
function animateScoreBars() {
    document.querySelectorAll('#sql-results-list .score-bar').forEach((bar, i) => {
        const target = bar.style.getPropertyValue('--target-width') || '0%';
        setTimeout(() => {
            bar.style.transition = 'width 1.2s cubic-bezier(0.22, 1, 0.36, 1)';
            bar.style.width = target;
        }, i * 80);
    });

    document.querySelectorAll('#rag-results-list .confidence-bar').forEach((bar, i) => {
        const target = bar.style.getPropertyValue('--target-width') || '0%';
        setTimeout(() => {
            bar.style.transition = 'width 1.4s cubic-bezier(0.22, 1, 0.36, 1)';
            bar.style.width = target;
        }, 200 + i * 100);
    });
}

// ── Copy to Clipboard ─────────────────────────────────────────
function copyToClipboard(text, btn) {
    navigator.clipboard.writeText(text).then(() => {
        btn.classList.add('copied');
        setTimeout(() => btn.classList.remove('copied'), 2000);
    }).catch(() => {
        // Fallback
        const ta = document.createElement('textarea');
        ta.value = text;
        ta.style.position = 'fixed';
        ta.style.opacity  = '0';
        document.body.appendChild(ta);
        ta.select();
        document.execCommand('copy');
        document.body.removeChild(ta);
        btn.classList.add('copied');
        setTimeout(() => btn.classList.remove('copied'), 2000);
    });
}

// ── UI State Helpers ──────────────────────────────────────────
function setSearchLoading(loading) {
    sqlSearchBtn.disabled = loading;
    searchIcon.classList.toggle('hidden', loading);
    searchSpinner.classList.toggle('hidden', !loading);
    searchBtnText.textContent = loading ? 'Searching…' : 'Search Database';
    if (loading) searchBtnText.classList.add('loading-dots');
    else         searchBtnText.classList.remove('loading-dots');
}

function showError(msg) {
    errorBanner.classList.remove('hidden');
    errorMessage.textContent = msg;
}

function hideError() {
    errorBanner.classList.add('hidden');
    errorMessage.textContent = '';
}

function hideRagResults() {
    const ragContainer = document.getElementById('rag-results-container');
    if (ragContainer) ragContainer.classList.add('hidden');
}

// ── Base URL detection ────────────────────────────────────────
function getBaseUrl() {
    // Detect subdirectory (e.g. /project-ss)
    const parts = window.location.pathname.split('/');
    // Strip page segments after the app root
    const knownRoutes = ['hscode', 'search', 'rag-search'];
    const filtered = parts.filter(p => !knownRoutes.includes(p) && p !== '');
    return window.location.origin + (filtered.length ? '/' + filtered.join('/') : '');
}

// ── Expose globals for rag.js ─────────────────────────────────
window.AppSearch = {
    currentQuery:    () => currentQuery,
    getBaseUrl:      getBaseUrl,
    copyToClipboard: copyToClipboard,
    animateScoreBars: animateScoreBars,
    showError:       showError,
    hideError:       hideError,
};
