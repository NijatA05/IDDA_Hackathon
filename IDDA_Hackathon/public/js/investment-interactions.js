// Investment Dashboard Interactive Features

// ========== Trade Modal Functions ==========
let currentTradeType = 'buy';
let currentTradeSymbol = '';

// Cache modal elements
const tradeModalElements = {
    modal: null,
    title: null,
    submitBtn: null,
    symbolInput: null,
    _initialized: false,
};

function initTradeModalCache() {
    if (tradeModalElements._initialized) return;
    tradeModalElements.modal = document.getElementById('tradeModal');
    tradeModalElements.title = document.getElementById('tradeModalTitle');
    tradeModalElements.submitBtn = document.getElementById('tradeSubmitBtn');
    tradeModalElements.symbolInput = document.getElementById('tradeSymbol');
    tradeModalElements._initialized = true;
}

function openTradeModal(symbol, type = 'buy') {
    initTradeModalCache();
    
    currentTradeSymbol = symbol;
    currentTradeType = type;
    
    const { modal, title, submitBtn, symbolInput } = tradeModalElements;
    if (!modal || !title || !submitBtn || !symbolInput) return;
    
    symbolInput.value = symbol;
    title.textContent = `${type === 'buy' ? 'Buy' : 'Sell'} ${symbol}`;
    submitBtn.textContent = type === 'buy' ? 'Buy' : 'Sell';
    submitBtn.className = `flex-1 px-4 py-2 rounded-md text-white font-medium ${type === 'buy' ? 'bg-teal-500 hover:bg-teal-600' : 'bg-red-500 hover:bg-red-600'}`;
    
    modal.classList.remove('hidden');
    modal.classList.add('flex');
}

function closeTradeModal() {
    initTradeModalCache();
    const { modal } = tradeModalElements;
    if (!modal) return;
    
    modal.classList.add('hidden');
    modal.classList.remove('flex');
    
    const quantityInput = document.getElementById('tradeQuantity');
    const limitPriceInput = document.getElementById('tradeLimitPrice');
    if (quantityInput) quantityInput.value = 1;
    if (limitPriceInput) limitPriceInput.value = '';
}

// Handle order type change - optimized with event delegation
function initOrderTypeHandler() {
    const orderTypeSelect = document.getElementById('tradeOrderType');
    const limitPriceContainer = document.getElementById('tradeLimitPriceContainer');
    
    if (orderTypeSelect && limitPriceContainer) {
        orderTypeSelect.addEventListener('change', function() {
            if (this.value === 'limit' || this.value === 'stop') {
                limitPriceContainer.classList.remove('hidden');
            } else {
                limitPriceContainer.classList.add('hidden');
            }
        });
    }
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initOrderTypeHandler);
} else {
    initOrderTypeHandler();
}

function submitTrade() {
    const symbol = document.getElementById('tradeSymbol').value;
    const orderType = document.getElementById('tradeOrderType').value;
    const quantity = document.getElementById('tradeQuantity').value;
    const limitPrice = document.getElementById('tradeLimitPrice').value;
    
    // Here you would make an API call to submit the trade
    console.log('Submitting trade:', { symbol, type: currentTradeType, orderType, quantity, limitPrice });
    
    // Show success message
    alert(`Order placed: ${currentTradeType.toUpperCase()} ${quantity} shares of ${symbol}`);
    
    closeTradeModal();
}

// ========== Add Stock Modal Functions ==========
function openAddStockModal() {
    const modal = document.getElementById('addStockModal');
    modal.classList.remove('hidden');
    modal.classList.add('flex');
}

function closeAddStockModal() {
    const modal = document.getElementById('addStockModal');
    modal.classList.add('hidden');
    modal.classList.remove('flex');
    document.getElementById('addStockSymbol').value = '';
}

function submitAddStock() {
    const symbol = document.getElementById('addStockSymbol').value.toUpperCase().trim();
    
    if (!symbol) {
        alert('Please enter a stock symbol');
        return;
    }
    
    // Here you would make an API call to add stock to watchlist
    console.log('Adding stock to watchlist:', symbol);
    
    alert(`Added ${symbol} to watchlist`);
    closeAddStockModal();
}

// ========== Price Alert Modal Functions ==========
function openPriceAlertModal(symbol = '', mode = 'add') {
    const modal = document.getElementById('priceAlertModal');
    const title = document.getElementById('priceAlertModalTitle');
    const symbolInput = document.getElementById('alertSymbol');
    
    if (mode === 'edit') {
        title.textContent = 'Edit Price Alert';
    } else {
        title.textContent = 'Set Price Alert';
    }
    
    if (symbol) {
        symbolInput.value = symbol;
    }
    
    modal.classList.remove('hidden');
    modal.classList.add('flex');
}

function closePriceAlertModal() {
    const modal = document.getElementById('priceAlertModal');
    modal.classList.add('hidden');
    modal.classList.remove('flex');
    document.getElementById('alertSymbol').value = '';
    document.getElementById('alertPrice').value = '';
    document.getElementById('alertType').value = 'above';
}

function submitPriceAlert() {
    const symbol = document.getElementById('alertSymbol').value.toUpperCase().trim();
    const alertType = document.getElementById('alertType').value;
    const price = document.getElementById('alertPrice').value;
    
    if (!symbol || !price) {
        alert('Please fill in all fields');
        return;
    }
    
    // Here you would make an API call to set price alert
    console.log('Setting price alert:', { symbol, alertType, price });
    
    alert(`Price alert set for ${symbol}: ${alertType === 'above' ? 'above' : 'below'} $${price}`);
    closePriceAlertModal();
}

// ========== Portfolio Timeframe Functions ==========
function setPortfolioTimeframe(timeframe) {
    // Update button states
    document.querySelectorAll('.portfolio-timeframe-btn').forEach(btn => {
        if (btn.dataset.timeframe === timeframe) {
            btn.classList.remove('bg-slate-800', 'text-slate-400');
            btn.classList.add('bg-pink-500', 'text-white');
        } else {
            btn.classList.remove('bg-pink-500', 'text-white');
            btn.classList.add('bg-slate-800', 'text-slate-400');
        }
    });
    
    // Here you would fetch and update chart data based on timeframe
    console.log('Setting portfolio timeframe:', timeframe);
}

// ========== Analytics Timeframe Functions ==========
function setAnalyticsTimeframe(timeframe) {
    // Update button states
    document.querySelectorAll('.analytics-timeframe-btn').forEach(btn => {
        if (btn.dataset.timeframe === timeframe) {
            btn.classList.remove('bg-slate-800', 'text-slate-400');
            btn.classList.add('bg-pink-500', 'text-white');
        } else {
            btn.classList.remove('bg-pink-500', 'text-white');
            btn.classList.add('bg-slate-800', 'text-slate-400');
        }
    });
    
    // Here you would fetch and update chart data based on timeframe
    console.log('Setting analytics timeframe:', timeframe);
}

// ========== Trades Filter Functions ==========
let currentTradesFilter = 'all';

// Cache for filter elements
const filterCache = {
    tradesList: null,
    watchlistList: null,
    _initialized: false,
};

function initFilterCache() {
    if (filterCache._initialized) return;
    filterCache.tradesList = document.getElementById('trades-trades-list');
    filterCache.watchlistList = document.getElementById('watchlist-watchlist-list');
    filterCache._initialized = true;
}

// Debounce search for better performance
const debounceSearch = (function() {
    let timeout;
    return function(callback, delay = 300) {
        clearTimeout(timeout);
        timeout = setTimeout(callback, delay);
    };
})();

function filterTrades() {
    initFilterCache();
    const searchInput = document.getElementById('trades-search-input');
    if (!searchInput || !filterCache.tradesList) return;
    
    debounceSearch(() => {
        const searchTerm = searchInput.value.toLowerCase();
        const tradeItems = filterCache.tradesList.querySelectorAll('div:not(:first-child)');
        
        // Use DocumentFragment for batch updates
        const fragment = document.createDocumentFragment();
        tradeItems.forEach(item => {
            const symbol = item.querySelector('.text-sm.text-white')?.textContent.toLowerCase() || '';
            const name = item.querySelector('.text-xs.text-slate-400')?.textContent.toLowerCase() || '';
            
            if (symbol.includes(searchTerm) || name.includes(searchTerm)) {
                item.style.display = '';
            } else {
                item.style.display = 'none';
            }
        });
    });
}

function filterTradesByType(type) {
    currentTradesFilter = type;
    initFilterCache();
    
    // Update button states - cache buttons
    const filterButtons = document.querySelectorAll('.trades-filter-btn');
    filterButtons.forEach(btn => {
        if (btn.dataset.filter === type) {
            btn.classList.remove('bg-slate-800', 'text-slate-400');
            btn.classList.add('bg-pink-500', 'text-white');
        } else {
            btn.classList.remove('bg-pink-500', 'text-white');
            btn.classList.add('bg-slate-800', 'text-slate-400');
        }
    });
    
    if (!filterCache.tradesList) return;
    const tradeItems = filterCache.tradesList.querySelectorAll('div:not(:first-child)');
    
    tradeItems.forEach(item => {
        const profitText = item.querySelector('.text-right.text-sm')?.textContent || '';
        const changeText = item.querySelector('.text-xs.truncate')?.textContent || '';
        const isProfit = !profitText.includes('-');
        const isGainer = changeText.includes('+');
        
        let show = true;
        
        switch(type) {
            case 'profitable':
                show = isProfit;
                break;
            case 'loss':
                show = !isProfit;
                break;
            case 'gainers':
                show = isGainer;
                break;
            case 'losers':
                show = !isGainer;
                break;
            case 'all':
            default:
                show = true;
        }
        
        item.style.display = show ? '' : 'none';
    });
}

// ========== Watchlist Functions ==========
function filterWatchlist() {
    initFilterCache();
    const searchInput = document.getElementById('watchlist-search-input');
    if (!searchInput || !filterCache.watchlistList) return;
    
    debounceSearch(() => {
        const searchTerm = searchInput.value.toLowerCase();
        const watchlistItems = filterCache.watchlistList.querySelectorAll('div:not(:first-child)');
        
        watchlistItems.forEach(item => {
            const symbol = item.querySelector('.text-sm.text-white')?.textContent.toLowerCase() || '';
            const name = item.querySelector('.text-xs.text-slate-400')?.textContent.toLowerCase() || '';
            
            if (symbol.includes(searchTerm) || name.includes(searchTerm)) {
                item.style.display = '';
            } else {
                item.style.display = 'none';
            }
        });
    });
}

function toggleWatchlistFilter() {
    // Toggle filter panel (implementation depends on your design)
    console.log('Toggling watchlist filter');
    alert('Filter functionality coming soon');
}

function sortWatchlist() {
    const watchlistList = document.getElementById('watchlist-watchlist-list');
    const items = Array.from(watchlistList.querySelectorAll('div:not(:first-child)'));
    
    // Simple sort by symbol
    items.sort((a, b) => {
        const symbolA = a.querySelector('.text-sm.text-white')?.textContent || '';
        const symbolB = b.querySelector('.text-sm.text-white')?.textContent || '';
        return symbolA.localeCompare(symbolB);
    });
    
    // Re-append sorted items
    items.forEach(item => watchlistList.appendChild(item));
    
    console.log('Watchlist sorted');
}

// ========== News Filter Functions ==========
let currentNewsFilter = 'all';

function filterNews(category) {
    currentNewsFilter = category;
    
    // Update button states
    document.querySelectorAll('.news-filter-btn').forEach(btn => {
        if (btn.dataset.category === category) {
            btn.classList.remove('bg-slate-800', 'text-slate-400');
            btn.classList.add('bg-pink-500', 'text-white');
        } else {
            btn.classList.remove('bg-pink-500', 'text-white');
            btn.classList.add('bg-slate-800', 'text-slate-400');
        }
    });
    
    // Filter news items (if you have news items with data-category attributes)
    const newsItems = document.querySelectorAll('[data-news-category]');
    newsItems.forEach(item => {
        if (category === 'all' || item.dataset.newsCategory === category) {
            item.style.display = '';
        } else {
            item.style.display = 'none';
        }
    });
    
    console.log('Filtering news by category:', category);
}

// ========== Market Filter Functions ==========
function filterMarketMovers(type) {
    const moversList = document.getElementById('market-top-movers-list');
    const items = Array.from(moversList.querySelectorAll('div'));
    
    items.forEach(item => {
        const changeText = item.querySelector('.text-xs.truncate')?.textContent || '';
        const isGainer = changeText.includes('+');
        
        let show = true;
        
        if (type === 'gainers') {
            show = isGainer;
        } else if (type === 'losers') {
            show = !isGainer;
        }
        
        item.style.display = show ? '' : 'none';
    });
}

// Modal element cache
const modalCache = {
    tradeModal: null,
    addStockModal: null,
    priceAlertModal: null,
    _initialized: false,
};

// Initialize modal cache
function initModalCache() {
    if (modalCache._initialized) return;
    modalCache.tradeModal = document.getElementById('tradeModal');
    modalCache.addStockModal = document.getElementById('addStockModal');
    modalCache.priceAlertModal = document.getElementById('priceAlertModal');
    modalCache._initialized = true;
}

// Close modals when clicking outside - optimized with event delegation
function initModalHandlers() {
    initModalCache();
    
    // Use single event listener with event delegation for better performance
    document.addEventListener('click', function(e) {
        // Trade Modal
        if (modalCache.tradeModal && e.target === modalCache.tradeModal) {
            closeTradeModal();
            return;
        }
        
        // Add Stock Modal
        if (modalCache.addStockModal && e.target === modalCache.addStockModal) {
            closeAddStockModal();
            return;
        }
        
        // Price Alert Modal
        if (modalCache.priceAlertModal && e.target === modalCache.priceAlertModal) {
            closePriceAlertModal();
            return;
        }
    }, true); // Use capture phase for better performance
    
    // Close modals on Escape key - single listener
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closeTradeModal();
            closeAddStockModal();
            closePriceAlertModal();
        }
    });
}

// Initialize on DOM ready - optimized
if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initModalHandlers);
} else {
    initModalHandlers();
}

