// State management
const state = {
    tradingChart: null,
    currentPair: 'AAPL',
    currentTimeframe: '1D',
    currentTab: 'market',
    refreshInterval: null,
    cache: new Map()
};

// Helper functions - optimized with caching
const elementCache = new Map();
const $ = (id) => {
    if (elementCache.has(id)) {
        const cached = elementCache.get(id);
        // Verify element still exists
        if (document.body.contains(cached)) {
            return cached;
        }
        elementCache.delete(id);
    }
    const el = document.getElementById(id);
    if (el) elementCache.set(id, el);
    return el;
};

const $$ = (selector) => {
    // For querySelectorAll, don't cache as results can change
    return document.querySelectorAll(selector);
};

const createElement = (tag, className, content) => {
    const el = document.createElement(tag);
    if (className) el.className = className;
    if (content) {
        // Use textContent for text, innerHTML only if needed
        if (content.includes('<')) {
            el.innerHTML = content;
        } else {
            el.textContent = content;
        }
    }
    return el;
};

// Cache helper with improved TTL management
const getCached = (key) => {
    const cached = state.cache.get(key);
    if (cached && cached.expires > Date.now()) {
        return cached.data;
    }
    // Clean up expired cache
    if (cached) {
        state.cache.delete(key);
    }
    return null;
};
const setCache = (key, value, ttl = 5000) => {
    state.cache.set(key, {
        data: value,
        expires: Date.now() + ttl
    });
    // Clean up old entries periodically (keep cache size manageable)
    if (state.cache.size > 50) {
        const now = Date.now();
        for (const [k, v] of state.cache.entries()) {
            if (v.expires <= now) {
                state.cache.delete(k);
            }
        }
    }
};
const isCacheValid = (key) => {
    const cached = state.cache.get(key);
    return cached && cached.expires > Date.now();
};

// Error handling wrapper
const safeExecute = async (fn, errorMsg = 'An error occurred') => {
    try {
        return await fn();
    } catch (error) {
        console.error(errorMsg, error);
        return null;
    }
};

// Debounce helper
const debounce = (func, wait) => {
    let timeout;
    return function executedFunction(...args) {
        const later = () => {
            clearTimeout(timeout);
            func(...args);
        };
        clearTimeout(timeout);
        timeout = setTimeout(later, wait);
    };
};

document.addEventListener('DOMContentLoaded', function() {
    initializeApp();
});

function initializeApp() {
    showTab('market');
    loadPortfolioData();
    loadMyTrades();
    loadMarketData();
    selectPair('AAPL');

    // Event delegation for sidebar tabs
    const sidebar = document.querySelector('aside');
    if (sidebar) {
        sidebar.addEventListener('click', (e) => {
            const button = e.target.closest('.sidebar-tab');
            if (button) {
                const tab = button.id.replace('tab-', '');
                showTab(tab);
            }
        });
    }

    // Event delegation for timeframe buttons
    const chartArea = document.querySelector('.flex-1.bg-slate-900');
    if (chartArea) {
        chartArea.addEventListener('click', (e) => {
            const btn = e.target.closest('.timeframe-btn');
            if (btn) {
                const timeframe = btn.textContent.trim();
                setTimeframe(timeframe, e);
            }
        });
    }

    // Refresh every 10 seconds with cleanup and visibility check
    state.refreshInterval = setInterval(() => {
        // Only update if tab is visible
        if (document.visibilityState === 'visible') {
            updateTradingData();
            if (state.currentTab === 'trades') loadMyTrades();
            if (state.currentTab === 'market') loadMarketData();
        }
    }, 10000);

    // Pause updates when tab is hidden
    document.addEventListener('visibilitychange', () => {
        if (document.visibilityState === 'hidden') {
            if (state.refreshInterval) {
                clearInterval(state.refreshInterval);
                state.refreshInterval = null;
            }
        } else {
            if (!state.refreshInterval) {
                state.refreshInterval = setInterval(() => {
                    if (document.visibilityState === 'visible') {
                        updateTradingData();
                        if (state.currentTab === 'trades') loadMyTrades();
                        if (state.currentTab === 'market') loadMarketData();
                    }
                }, 10000);
                // Immediate update when tab becomes visible
                updateTradingData();
                if (state.currentTab === 'trades') loadMyTrades();
                if (state.currentTab === 'market') loadMarketData();
            }
        }
    });
}

function showTab(tab) {
    state.currentTab = tab;

    // Update tab buttons
    $$('.sidebar-tab').forEach(btn => {
        btn.classList.remove('active', 'bg-pink-500/10', 'text-pink-500', 'border-l-4', 'border-pink-500');
        btn.classList.add('text-slate-400', 'border-l-4', 'border-transparent');
    });

    const activeTab = $(`tab-${tab}`);
    if (activeTab) {
        activeTab.classList.add('active', 'bg-pink-500/10', 'text-pink-500', 'border-l-4', 'border-pink-500');
        activeTab.classList.remove('text-slate-400', 'border-transparent');
    }

    // Hide trading interface
    const tradingInterface = $('trading-interface');
    if (tradingInterface) {
        tradingInterface.classList.add('hidden');
    }

    // Show/hide content
    $$('.tab-content').forEach(content => {
        content.classList.add('hidden');
    });
    const contentTab = $(`content-${tab}`);
    if (contentTab) {
        contentTab.classList.remove('hidden');
    }

    // Load data if needed
    const dataLoaders = {
        'trades': loadMyTrades,
        'market': loadMarketData,
        'news': () => {}, // Placeholder
        'settings': () => {} // Placeholder
    };

    const loader = dataLoaders[tab];
    if (loader) loader();
}

// Select trading pair
function selectPair(symbol) {
    state.currentPair = symbol;
    updateTradingData();
}

// Update trading data with cache - optimized debounce
const updateTradingData = debounce(async () => {
    // Only update if tab is visible
    if (document.visibilityState !== 'visible') return;
    
    const cacheKey = `trading-${state.currentPair}`;

    if (isCacheValid(cacheKey)) {
        const cached = getCached(cacheKey);
        updateTradingUI(cached.data);
        return;
    }

    const data = await safeExecute(async () => {
        const response = await fetch(`/api/investment/stock/${state.currentPair}`);
        if (!response.ok) throw new Error(`HTTP error! status: ${response.status}`);
        return await response.json();
    }, 'Error updating trading data');

    if (data) {
        setCache(cacheKey, data);
        updateTradingUI(data);
    }
}, 300);

function updateTradingUI(data) {
    if (!data) return;

    const priceEl = $('currentPrice');
    const orderBookEl = $('orderBookPrice');
    const priceChangeEl = $('priceChange');

    if (priceEl) priceEl.textContent = `$${data.price.toFixed(2)}`;
    if (orderBookEl) orderBookEl.textContent = data.price.toFixed(2);

    const changeColor = data.changePercent >= 0 ? 'text-green-500' : 'text-red-500';
    const changeSign = data.changePercent >= 0 ? '+' : '';
    if (priceChangeEl) {
        priceChangeEl.textContent = `${changeSign}${data.changePercent.toFixed(2)}%`;
        priceChangeEl.className = `${changeColor} text-lg`;
    }

    const high = data.price * 1.012;
    const low = data.price * 0.992;
    const highEl = $('high24h');
    const lowEl = $('low24h');
    const volumeEl = $('volume24h');

    if (highEl) highEl.textContent = `$${high.toFixed(2)}`;
    if (lowEl) lowEl.textContent = `$${low.toFixed(2)}`;
    if (volumeEl) volumeEl.textContent = `${(data.volume / 1000000).toFixed(2)}M`;

    if (data.chartData) {
        updateChart(data.chartData, data.price, data.changePercent >= 0);
    }
}

// Update chart
function updateChart(chartData, currentPrice, isPositive) {
    const ctx = $('tradingChart');
    if (!ctx) return;

    if (state.tradingChart) {
        state.tradingChart.destroy();
    }

    const color = isPositive ? 'rgb(34, 197, 94)' : 'rgb(239, 68, 68)';
    const bgColor = isPositive ? 'rgba(34, 197, 94, 0.1)' : 'rgba(239, 68, 68, 0.1)';

    state.tradingChart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: chartData.map(() => ''),
            datasets: [{
                label: 'Price',
                data: chartData,
                borderColor: color,
                backgroundColor: bgColor,
                borderWidth: 2,
                fill: true,
                tension: 0.4,
                pointRadius: 0,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
                tooltip: { enabled: true }
            },
            scales: {
                x: { display: false },
                y: {
                    position: 'right',
                    grid: { color: 'rgba(148, 163, 184, 0.1)' },
                    ticks: {
                        color: 'rgb(148, 163, 184)',
                        callback: (value) => '$' + value.toFixed(2)
                    }
                }
            }
        }
    });
}

// Set timeframe
function setTimeframe(timeframe, event) {
    state.currentTimeframe = timeframe;
    $$('.timeframe-btn').forEach(btn => {
        btn.classList.remove('active', 'bg-pink-500', 'text-white');
        btn.classList.add('bg-slate-800', 'text-slate-300');
    });
    if (event && event.target) {
        event.target.classList.add('active', 'bg-pink-500', 'text-white');
        event.target.classList.remove('bg-slate-800', 'text-slate-300');
    }
    updateTradingData();
}

// Format currency helper
const formatCurrency = (value) =>
    `$${value.toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2})}`;

// Load portfolio data
async function loadPortfolioData() {
    const cacheKey = 'portfolio';
    if (isCacheValid(cacheKey)) {
        const cached = getCached(cacheKey);
        updatePortfolioUI(cached.data);
        return;
    }

    const data = await safeExecute(async () => {
        const response = await fetch('/api/investment/portfolio');
        if (!response.ok) throw new Error(`HTTP error! status: ${response.status}`);
        return await response.json();
    }, 'Error loading portfolio');

    if (data) {
        setCache(cacheKey, data, 10000);
        updatePortfolioUI(data);
    }
}

function updatePortfolioUI(data) {
    const portfolioEl = $('totalPortfolio');
    const changeEl = $('portfolioChange');
    const incomeEl = $('totalIncome');
    const expenseEl = $('totalExpense');

    if (portfolioEl) portfolioEl.textContent = formatCurrency(data.balance);
    if (changeEl) {
        changeEl.textContent = `${data.realizedProfitChange > 0 ? '+' : ''}${data.realizedProfitChange}%`;
        changeEl.className = data.realizedProfitChange > 0 ?
            'text-green-500 text-sm mt-1' : 'text-red-500 text-sm mt-1';
    }
    if (incomeEl) incomeEl.textContent = formatCurrency(data.totalIncome);
    if (expenseEl) expenseEl.textContent = formatCurrency(data.totalExpense);
}

// Create trade card element
function createTradeCard(trade) {
    const changeColor = trade.changePercent >= 0 ? 'text-green-500' : 'text-red-500';
    const profitColor = trade.totalProfit >= 0 ? 'text-green-500' : 'text-red-500';
    const changeSign = trade.changePercent >= 0 ? '+' : '';

    const card = createElement('div',
        'bg-slate-800 rounded-lg p-4 hover:bg-slate-700 transition-colors cursor-pointer');

    const header = createElement('div', 'flex items-center justify-between mb-2');
    const headerLeft = createElement('div', 'min-w-0 flex-1');
    const symbol = createElement('p', 'text-white font-medium truncate', trade.symbol);
    const name = createElement('p', 'text-slate-400 text-xs truncate', trade.name);
    const change = createElement('p', `text-xs truncate ${changeColor}`,
        `${changeSign}${trade.changePercent.toFixed(2)}%`);

    headerLeft.appendChild(symbol);
    headerLeft.appendChild(name);
    header.appendChild(headerLeft);
    header.appendChild(change);

    const footer = createElement('div', 'flex items-center justify-between');
    const price = createElement('p', 'text-slate-400 text-xs truncate min-w-0', `Price: $${trade.price.toFixed(2)}`);
    const profit = createElement('p', `text-xs font-medium truncate min-w-0 ${profitColor}`,
        `${trade.totalProfit >= 0 ? '+' : ''}$${Math.abs(trade.totalProfit).toFixed(2)}`);
    footer.appendChild(price);
    footer.appendChild(profit);

    card.appendChild(header);
    card.appendChild(footer);

    if (trade.protected) {
        const badge = createElement('span',
            'inline-block mt-2 bg-blue-500/10 text-blue-500 text-xs px-2 py-0.5 rounded', 'Protected');
        card.appendChild(badge);
    }

    card.addEventListener('click', () => selectPair(trade.symbol));
    return card;
}

// Load my trades
async function loadMyTrades() {
    const cacheKey = 'trades';
    if (isCacheValid(cacheKey)) {
        const cached = getCached(cacheKey);
        renderTrades(cached.data);
        return;
    }

    const trades = await safeExecute(async () => {
        const response = await fetch('/api/investment/trades');
        if (!response.ok) throw new Error(`HTTP error! status: ${response.status}`);
        return await response.json();
    }, 'Error loading trades');

    if (trades) {
        setCache(cacheKey, trades, 10000);
        renderTrades(trades);
    }
}

function renderTrades(trades) {
    const container = $('myTradesList');
    const countEl = $('tradesCount');
    const activeEl = $('activeInvestments');
    const profitEl = $('totalProfit');

    if (!container) return;

    container.innerHTML = '';
    if (countEl) countEl.textContent = `${trades.length} trades`;

    trades.forEach(trade => {
        container.appendChild(createTradeCard(trade));
    });

    if (activeEl) activeEl.textContent = trades.length;
    const totalProfit = trades.reduce((sum, t) => sum + t.totalProfit, 0);
    if (profitEl) {
        profitEl.textContent = `${totalProfit >= 0 ? '+' : ''}$${totalProfit.toFixed(2)}`;
        profitEl.className = totalProfit >= 0 ? 'text-green-500 font-medium' : 'text-red-500 font-medium';
    }
}

// Create market item card
function createMarketCard(item, clickable = true) {
    const changeColor = item.changePercent >= 0 ? 'text-green-500' : 'text-red-500';
    const changeSign = item.changePercent >= 0 ? '+' : '';

    const card = createElement('div',
        `bg-slate-800 rounded-lg p-3 ${clickable ? 'hover:bg-slate-700 transition-colors cursor-pointer' : ''}`);

    const content = createElement('div', 'flex items-center justify-between');
    const left = createElement('div', 'min-w-0 flex-1');
    const symbol = createElement('p', 'text-white font-medium text-sm truncate',
        clickable ? `${item.symbol}/USD` : item.symbol);
    const name = createElement('p', 'text-slate-400 text-xs truncate', item.name);
    left.appendChild(symbol);
    left.appendChild(name);

    const right = createElement('div', 'text-right min-w-0');
    const price = createElement('p', 'text-white text-sm font-medium truncate', `$${item.price.toFixed(2)}`);
    const change = createElement('p', `text-xs truncate ${changeColor}`,
        `${changeSign}${item.changePercent.toFixed(2)}%`);
    right.appendChild(price);
    right.appendChild(change);

    content.appendChild(left);
    content.appendChild(right);
    card.appendChild(content);

    if (clickable) {
        card.addEventListener('click', () => {
            selectPair(item.symbol);
            showTab('trades');
        });
    }

    return card;
}

// Load market data
async function loadMarketData() {
    const cacheKey = 'market';
    if (isCacheValid(cacheKey)) {
        const cached = getCached(cacheKey);
        renderMarketData(cached.data);
        return;
    }

    const [watchlist, movers] = await Promise.all([
        safeExecute(async () => {
            const response = await fetch('/api/investment/watchlist');
            if (!response.ok) throw new Error(`HTTP error! status: ${response.status}`);
            return await response.json();
        }, 'Error loading watchlist'),
        safeExecute(async () => {
            const response = await fetch('/api/investment/top-movers');
            if (!response.ok) throw new Error(`HTTP error! status: ${response.status}`);
            return await response.json();
        }, 'Error loading top movers')
    ]);

    if (watchlist && movers) {
        setCache(cacheKey, { watchlist, movers }, 10000);
        renderMarketData({ watchlist, movers });
    }
}

function renderMarketData({ watchlist, movers }) {
    const pairsContainer = $('marketPairs');
    const moversContainer = $('topMoversList');

    if (pairsContainer) {
        pairsContainer.innerHTML = '';
        watchlist.forEach(item => {
            pairsContainer.appendChild(createMarketCard(item, true));
        });
    }

    if (moversContainer) {
        moversContainer.innerHTML = '';
        movers.forEach(mover => {
            moversContainer.appendChild(createMarketCard(mover, false));
        });
    }
}

