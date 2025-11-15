/**
 * Investment Dashboard Real-time Data Update Module
 * Handles real-time updates for portfolio stats, trades, watchlist, and top movers
 */

(function () {
    "use strict";

    // Company color mapping (matches Blade template)
    const COMPANY_COLORS = {
        AAPL: "bg-gradient-to-br from-gray-600 to-gray-800",
        META: "bg-gradient-to-br from-blue-500 to-blue-700",
        TSLA: "bg-gradient-to-br from-red-500 to-red-700",
        NFLX: "bg-gradient-to-br from-red-600 to-red-800",
        LCID: "bg-gradient-to-br from-purple-500 to-purple-700",
        AMZN: "bg-gradient-to-br from-orange-500 to-orange-700",
        ABNB: "bg-gradient-to-br from-pink-500 to-pink-700",
        GOOGL: "bg-gradient-to-br from-green-500 to-green-700",
        GOOG: "bg-gradient-to-br from-green-500 to-green-700",
        ADBE: "bg-gradient-to-br from-red-400 to-red-600",
        MSFT: "bg-gradient-to-br from-blue-400 to-blue-600",
        NVDA: "bg-gradient-to-br from-green-400 to-green-600",
        AMD: "bg-gradient-to-br from-indigo-500 to-indigo-700",
        INTC: "bg-gradient-to-br from-cyan-500 to-cyan-700",
        ORCL: "bg-gradient-to-br from-red-500 to-red-700",
        IBM: "bg-gradient-to-br from-blue-600 to-blue-800",
        CSCO: "bg-gradient-to-br from-blue-500 to-blue-700",
        JPM: "bg-gradient-to-br from-blue-700 to-blue-900",
        BAC: "bg-gradient-to-br from-red-600 to-red-800",
        WMT: "bg-gradient-to-br from-blue-500 to-blue-700",
        DIS: "bg-gradient-to-br from-blue-400 to-blue-600",
        V: "bg-gradient-to-br from-blue-600 to-blue-800",
        MA: "bg-gradient-to-br from-orange-500 to-orange-700",
        JNJ: "bg-gradient-to-br from-red-500 to-red-700",
        PG: "bg-gradient-to-br from-blue-400 to-blue-600",
        KO: "bg-gradient-to-br from-red-500 to-red-700",
    };

    function getCompanyColor(symbol) {
        if (COMPANY_COLORS[symbol]) {
            return COMPANY_COLORS[symbol];
        }
        // Generate color based on symbol hash for unknown symbols
        const colors = [
            "bg-gradient-to-br from-purple-500 to-purple-700",
            "bg-gradient-to-br from-indigo-500 to-indigo-700",
            "bg-gradient-to-br from-pink-500 to-pink-700",
            "bg-gradient-to-br from-yellow-500 to-yellow-700",
            "bg-gradient-to-br from-teal-500 to-teal-700",
            "bg-gradient-to-br from-cyan-500 to-cyan-700",
            "bg-gradient-to-br from-emerald-500 to-emerald-700",
            "bg-gradient-to-br from-violet-500 to-violet-700",
        ];
        const hash = symbol
            .split("")
            .reduce((acc, char) => acc + char.charCodeAt(0), 0);
        return colors[Math.abs(hash) % colors.length];
    }

    // Configuration
    const CONFIG = {
        UPDATE_INTERVAL: 15000, // 15 seconds (real-time updates)
        CACHE_TTL: 5000, // 5 seconds cache TTL
        DEBOUNCE_DELAY: 300, // Debounce delay for updates
        API_ENDPOINTS: window.InvestmentAPI || {
            portfolio: "/api/investment/portfolio",
            trades: "/api/investment/trades",
            watchlist: "/api/investment/watchlist",
            topMovers: "/api/investment/top-movers",
            stock: "/api/investment/stock",
        },
    };

    // State
    let updateInterval = null;
    let isUpdating = false;
    const dataCache = new Map();
    const lastUpdateTime = new Map();
    // Store previous values to restore on API failure
    const previousValues = {
        portfolio: null,
        trades: null,
        watchlist: null,
        movers: null,
    };

    // DOM Element Cache - cache frequently accessed elements
    const domCache = {
        portfolio: {
            unrealized: null,
            realized: null,
            balance: null,
            income: null,
        },
        containers: {
            overviewTrades: null,
            tradesTrades: null,
            overviewWatchlist: null,
            watchlistWatchlist: null,
            overviewMovers: null,
            marketMovers: null,
        },
        _initialized: false,
    };

    /**
     * Initialize DOM cache - call once on page load
     */
    function initDOMCache() {
        if (domCache._initialized) return;

        // Cache portfolio stat elements
        const unrealizedEl = document.querySelector('[data-stat="unrealized"]');
        if (unrealizedEl) {
            domCache.portfolio.unrealized = {
                container: unrealizedEl,
                value: unrealizedEl.querySelector(".stat-value"),
                change: unrealizedEl.querySelector(".stat-change"),
            };
        }

        const realizedEl = document.querySelector('[data-stat="realized"]');
        if (realizedEl) {
            domCache.portfolio.realized = {
                container: realizedEl,
                value: realizedEl.querySelector(".stat-value"),
                change: realizedEl.querySelector(".stat-change"),
            };
        }

        const balanceEl = document.querySelector('[data-stat="balance"]');
        if (balanceEl) {
            domCache.portfolio.balance = {
                container: balanceEl,
                value: balanceEl.querySelector(".stat-value"),
                margin: balanceEl.querySelector(".stat-margin"),
            };
        }

        const incomeEl = document.querySelector('[data-stat="income"]');
        if (incomeEl) {
            domCache.portfolio.income = {
                container: incomeEl,
                value: incomeEl.querySelector(".stat-value"),
                change: incomeEl.querySelector(".stat-change"),
            };
        }

        // Cache container elements
        domCache.containers.overviewTrades = document.getElementById(
            "overview-trades-list"
        );
        domCache.containers.tradesTrades =
            document.getElementById("trades-trades-list");
        domCache.containers.overviewWatchlist = document.getElementById(
            "overview-watchlist-list"
        );
        domCache.containers.watchlistWatchlist = document.getElementById(
            "watchlist-watchlist-list"
        );
        domCache.containers.overviewMovers = document.getElementById(
            "overview-top-movers-list"
        );
        domCache.containers.marketMovers = document.getElementById(
            "market-top-movers-list"
        );

        domCache._initialized = true;
    }

    /**
     * Format currency value
     * @param {number} value - Currency value
     * @returns {string} Formatted currency string
     */
    function formatCurrency(value) {
        return new Intl.NumberFormat("en-US", {
            style: "currency",
            currency: "USD",
            minimumFractionDigits: 2,
            maximumFractionDigits: 2,
        }).format(value);
    }

    /**
     * Format percentage value
     * @param {number} value - Percentage value
     * @returns {string} Formatted percentage string
     */
    function formatPercent(value) {
        const sign = value >= 0 ? "+" : "";
        return `${sign}${value.toFixed(2)}%`;
    }

    /**
     * Generate mini chart SVG from real stock data
     * @param {Array<number>} data - Chart data points (price values)
     * @param {string} trend - Chart trend ('up' or 'down')
     * @param {string} symbol - Stock symbol for unique gradient ID
     * @returns {string} SVG HTML string
     */
    function generateMiniChart(data, trend, symbol = "") {
        const width = 60;
        const height = 20;
        const padding = 2;
        const chartHeight = height - padding * 2;
        const uniqueId = symbol
            ? `chart-${symbol.replace(/[^a-zA-Z0-9]/g, "")}`
            : `chart-${Date.now()}-${Math.random().toString(36).substr(2, 9)}`;

        // Use real data if available, otherwise generate simple trend line
        let dataPoints = [];
        if (data && data.length > 0) {
            // Use last 20 points from real data
            dataPoints = data.slice(-20);
        } else {
            // Generate simple trend visualization
            const points = 10;
            for (let i = 0; i < points; i++) {
                const progress = i / (points - 1);
                if (trend === "up") {
                    dataPoints.push(10 + progress * 8); // Upward trend
                } else {
                    dataPoints.push(18 - progress * 8); // Downward trend
                }
            }
        }

        // Calculate min/max for scaling
        const min = Math.min(...dataPoints);
        const max = Math.max(...dataPoints);
        const range = max - min || 1;

        // Generate smooth path using quadratic curves
        let path = "";
        let areaPath = "";
        dataPoints.forEach((value, index) => {
            const x =
                padding +
                (index / (dataPoints.length - 1 || 1)) * (width - padding * 2);
            const y = height - padding - ((value - min) / range) * chartHeight;

            if (index === 0) {
                path += `M ${x},${y}`;
                areaPath += `M ${x},${height - padding} L ${x},${y}`;
            } else {
                // Use smooth curves for better visualization
                const prevX =
                    padding +
                    ((index - 1) / (dataPoints.length - 1 || 1)) *
                        (width - padding * 2);
                const prevY =
                    height -
                    padding -
                    ((dataPoints[index - 1] - min) / range) * chartHeight;
                const controlX = (prevX + x) / 2;
                path += ` Q ${controlX},${prevY} ${x},${y}`;
                areaPath += ` Q ${controlX},${prevY} ${x},${y}`;
            }
        });

        // Close the area path
        const lastX =
            padding +
            ((dataPoints.length - 1) / (dataPoints.length - 1 || 1)) *
                (width - padding * 2);
        areaPath += ` L ${lastX},${height - padding} Z`;

        // Determine color based on trend
        const color = trend === "up" ? "#10b981" : "#ef4444";
        const areaColor =
            trend === "up"
                ? "rgba(16, 185, 129, 0.1)"
                : "rgba(239, 68, 68, 0.1)";

        return `<svg width="${width}" height="${height}" viewBox="0 0 ${width} ${height}" class="inline-block watchlist-chart-svg" data-symbol="${symbol}">
            <defs>
                <linearGradient id="gradient-${uniqueId}" x1="0%" y1="0%" x2="0%" y2="100%">
                    <stop offset="0%" style="stop-color:${areaColor};stop-opacity:0.3" />
                    <stop offset="100%" style="stop-color:${areaColor};stop-opacity:0" />
                </linearGradient>
            </defs>
            <path d="${areaPath}" fill="url(#gradient-${uniqueId})" class="chart-area" />
            <path d="${path}" fill="none" stroke="${color}" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="chart-line" style="animation: drawChart 0.6s ease-out;" />
            <circle cx="${
                padding +
                ((dataPoints.length - 1) / (dataPoints.length - 1 || 1)) *
                    (width - padding * 2)
            }"
                    cy="${
                        height -
                        padding -
                        ((dataPoints[dataPoints.length - 1] - min) / range) *
                            chartHeight
                    }"
                    r="1.5" fill="${color}" class="chart-dot" style="animation: fadeIn 0.6s ease-out 0.3s both;" />
        </svg>`;
    }

    /**
     * Check if data needs update based on cache
     */
    function needsUpdate(key) {
        const cached = dataCache.get(key);
        if (!cached) return true;
        const now = Date.now();
        return now - cached.timestamp > CONFIG.CACHE_TTL;
    }

    /**
     * Fetch portfolio statistics data (without UI update)
     */
    async function fetchPortfolioStats() {
        const cacheKey = "portfolio";
        if (!needsUpdate(cacheKey)) {
            const cached = dataCache.get(cacheKey);
            if (cached) {
                return cached.data;
            }
        }

        try {
            const response = await fetch(CONFIG.API_ENDPOINTS.portfolio);
            if (!response.ok) throw new Error(`HTTP ${response.status}`);

            const data = await response.json();
            dataCache.set(cacheKey, { data, timestamp: Date.now() });
            return data;
        } catch (error) {
            console.error("Error fetching portfolio stats:", error);
            return null;
        }
    }

    /**
     * Update portfolio UI with data - optimized with DOM cache
     */
    function updatePortfolioUI(data) {
        if (!data) return;

        // Ensure DOM cache is initialized
        if (!domCache._initialized) {
            initDOMCache();
        }

        // Update unrealized profit - use cached elements
        if (domCache.portfolio.unrealized) {
            const { value, change } = domCache.portfolio.unrealized;
            if (value)
                value.textContent = formatCurrency(data.unrealizedProfit);
            if (change) {
                change.textContent = formatPercent(data.unrealizedProfitChange);
                change.className = `text-xs lg:text-sm ${
                    data.unrealizedProfitChange >= 0
                        ? "text-green-500"
                        : "text-red-500"
                }`;
            }
        }

        // Update realized profit
        if (domCache.portfolio.realized) {
            const { value, change } = domCache.portfolio.realized;
            if (value) value.textContent = formatCurrency(data.realizedProfit);
            if (change) {
                change.textContent = formatPercent(data.realizedProfitChange);
                change.className = `text-xs lg:text-sm ${
                    data.realizedProfitChange >= 0
                        ? "text-green-500"
                        : "text-red-500"
                }`;
            }
        }

        // Update balance
        if (domCache.portfolio.balance) {
            const { value, margin } = domCache.portfolio.balance;
            if (value) value.textContent = formatCurrency(data.balance);
            if (margin)
                margin.textContent = formatCurrency(data.availableMargin);
        }

        // Update total income
        if (domCache.portfolio.income) {
            const { value, change } = domCache.portfolio.income;
            if (value)
                value.textContent = formatCurrency(data.totalIncome || 0);
            if (change) {
                const incomeChange = data.incomeChange || 0;
                change.textContent = formatPercent(incomeChange);
                change.className = `text-xs lg:text-sm ${
                    incomeChange >= 0 ? "text-green-500" : "text-red-500"
                }`;
            }
        }
    }

    /**
     * Render trade item HTML
     * @param {Object} trade - Trade data
     * @returns {string} HTML string
     */
    function renderTradeItem(trade) {
        const changePercent = trade.changePercent || 0;
        const isPositive = changePercent >= 0;
        const trend = isPositive ? "up" : "down";
        const profit = trade.totalProfit || 0;
        const profitIsPositive = profit >= 0;
        const price =
            typeof trade.price === "number"
                ? trade.price
                : parseFloat(trade.price) || 0;
        const colorClass = getCompanyColor(trade.symbol);
        const initial = trade.symbol
            ? trade.symbol.charAt(0).toUpperCase()
            : "?";

        return `
            <div class="grid grid-cols-4 gap-2 lg:gap-4 items-center py-2 lg:py-3 hover:bg-slate-800 rounded-lg px-2 transition-colors">
                <div class="flex items-center gap-2">
                    <div class="w-8 h-8 ${colorClass} rounded-lg flex items-center justify-center text-white text-xs font-medium">
                        ${initial}
                    </div>
                    <div class="min-w-0 flex-1">
                        <div class="text-sm text-white truncate">${
                            trade.symbol
                        }</div>
                        <div class="text-xs text-slate-400 truncate">${
                            trade.name
                        }</div>
                    </div>
                </div>
                <div class="text-center watchlist-chart">
                    ${generateMiniChart(trade.chartData, trend, trade.symbol)}
                </div>
                <div class="text-right min-w-0">
                    <div class="text-sm text-white truncate">${formatCurrency(
                        price
                    )}</div>
                    <div class="text-xs truncate ${
                        isPositive ? "text-green-500" : "text-red-500"
                    }">
                        ${formatPercent(changePercent)}
                    </div>
                </div>
                <div class="text-right text-sm truncate min-w-0 ${
                    profitIsPositive ? "text-green-500" : "text-red-500"
                }">
                    ${profitIsPositive ? "+" : ""}${formatCurrency(
            Math.abs(profit)
        )}
                </div>
            </div>
        `;
    }

    /**
     * Fetch my trades data (without UI update)
     */
    async function fetchMyTrades() {
        const cacheKey = "trades";
        if (!needsUpdate(cacheKey)) {
            const cached = dataCache.get(cacheKey);
            if (cached) {
                return cached.data;
            }
        }

        try {
            const response = await fetch(CONFIG.API_ENDPOINTS.trades);
            if (!response.ok) throw new Error(`HTTP ${response.status}`);

            const trades = await response.json();
            dataCache.set(cacheKey, { data: trades, timestamp: Date.now() });
            return trades;
        } catch (error) {
            console.error("Error fetching my trades:", error);
            return null;
        }
    }

    /**
     * Update trades UI - optimized with DOM cache
     */
    function updateTradesUI(trades) {
        // Ensure DOM cache is initialized
        if (!domCache._initialized) {
            initDOMCache();
        }

        // Update all trade lists (overview and trades tab) - use cached containers
        const containers = [
            domCache.containers.overviewTrades,
            domCache.containers.tradesTrades,
        ].filter(Boolean);

        containers.forEach((container) => {
            if (!container) return;

            // Find and preserve header row (more specific selector)
            const header =
                container.querySelector(
                    ".grid.grid-cols-4.text-xs.text-slate-400.pb-2.border-b.border-slate-800"
                ) ||
                container.querySelector(
                    ".grid.grid-cols-4.text-xs.text-slate-400"
                );

            // Clear container but preserve header
            if (header) {
                // Remove all children except header
                const children = Array.from(container.children);
                children.forEach((child) => {
                    if (child !== header) {
                        child.remove();
                    }
                });
                // Append new trade items after header
                const itemsHTML = trades.map(renderTradeItem).join("");
                container.insertAdjacentHTML("beforeend", itemsHTML);
            } else {
                // If no header found, check if container is empty or needs initial render
                const hasItems =
                    container.querySelectorAll("[data-symbol]").length > 0 ||
                    container.querySelectorAll(".grid.grid-cols-4.items-center")
                        .length > 0;

                if (!hasItems || container.children.length === 0) {
                    // Initial render - container might be empty
                    container.innerHTML = trades.map(renderTradeItem).join("");
                } else {
                    // Update existing items without header (fallback)
                    // Find all trade items and replace them
                    const existingItems = container.querySelectorAll(
                        ".grid.grid-cols-4.items-center"
                    );
                    const itemsHTML = trades.map(renderTradeItem).join("");

                    if (existingItems.length > 0) {
                        // Replace existing items
                        existingItems.forEach((item) => item.remove());
                        container.insertAdjacentHTML("beforeend", itemsHTML);
                    } else {
                        // Fallback: replace all content
                        container.innerHTML = itemsHTML;
                    }
                }
            }
        });
    }

    /**
     * Render watchlist item HTML
     * @param {Object} item - Watchlist item data
     * @returns {string} HTML string
     */
    function renderWatchlistItem(item) {
        const changePercent = item.changePercent || 0;
        const isPositive = changePercent >= 0;
        const trend = isPositive ? "up" : "down";
        const price =
            typeof item.price === "number"
                ? item.price
                : parseFloat(item.price) || 0;
        const colorClass = getCompanyColor(item.symbol);
        const initial = item.symbol ? item.symbol.charAt(0).toUpperCase() : "?";

        return `
            <div class="grid grid-cols-3 gap-2 lg:gap-4 items-center py-2 lg:py-3 hover:bg-slate-800 rounded-lg px-2 transition-colors" data-symbol="${
                item.symbol
            }">
                <div class="flex items-center gap-2">
                    <div class="w-8 h-8 ${colorClass} rounded-lg flex items-center justify-center text-white text-xs font-medium">
                        ${initial}
                    </div>
                    <div class="min-w-0 flex-1">
                        <div class="text-sm text-white truncate">${
                            item.symbol
                        }</div>
                        <div class="text-xs text-slate-400 truncate">${
                            item.name
                        }</div>
                    </div>
                </div>
                <div class="text-center watchlist-chart" data-symbol="${
                    item.symbol
                }">
                    ${generateMiniChart(item.chartData, trend, item.symbol)}
                </div>
                <div class="text-right min-w-0">
                    <div class="text-sm text-white watchlist-price truncate" data-symbol="${
                        item.symbol
                    }">${formatCurrency(price)}</div>
                    <div class="text-xs watchlist-change truncate ${
                        isPositive ? "text-green-500" : "text-red-500"
                    }" data-symbol="${item.symbol}">
                        ${formatPercent(changePercent)}
                    </div>
                </div>
            </div>
        `;
    }

    /**
     * Fetch watchlist data (without UI update)
     */
    async function fetchWatchlist() {
        const cacheKey = "watchlist";
        if (!needsUpdate(cacheKey)) {
            const cached = dataCache.get(cacheKey);
            if (cached) {
                return cached.data;
            }
        }

        try {
            const response = await fetch(CONFIG.API_ENDPOINTS.watchlist);
            if (!response.ok) throw new Error(`HTTP ${response.status}`);

            const watchlist = await response.json();
            dataCache.set(cacheKey, { data: watchlist, timestamp: Date.now() });
            return watchlist;
        } catch (error) {
            console.error("Error fetching watchlist:", error);
            return null;
        }
    }

    /**
     * Render overview watchlist item HTML (for overview tab)
     * @param {Object} item - Watchlist item data
     * @returns {string} HTML string
     */
    function renderOverviewWatchlistItem(item) {
        const changePercent = item.changePercent || 0;
        const isPositive = changePercent >= 0;
        const trend = isPositive ? "up" : "down";
        const price =
            typeof item.price === "number"
                ? item.price
                : parseFloat(item.price) || 0;
        const colorClass = getCompanyColor(item.symbol);
        const initial = item.symbol ? item.symbol.charAt(0).toUpperCase() : "?";

        return `
            <div class="grid grid-cols-3 gap-2 lg:gap-4 items-center py-2 lg:py-3 hover:bg-slate-800 rounded-lg px-2 transition-colors">
                <div class="flex items-center gap-2">
                    <div class="w-8 h-8 ${colorClass} rounded-lg flex items-center justify-center text-white text-xs font-medium">
                        ${initial}
                    </div>
                    <div class="min-w-0 flex-1">
                        <div class="text-sm text-white font-medium truncate">${
                            item.symbol
                        }</div>
                        <div class="text-xs text-slate-400 truncate">${
                            item.name
                        }</div>
                    </div>
                </div>
                <div class="text-center watchlist-chart" data-symbol="${
                    item.symbol
                }">
                    ${generateMiniChart(
                        item.chartData || [],
                        trend,
                        item.symbol
                    )}
                </div>
                <div class="text-right min-w-0">
                    <div class="text-sm text-white truncate">${formatCurrency(
                        price
                    )}</div>
                    <div class="text-xs truncate ${
                        isPositive ? "text-green-500" : "text-red-500"
                    }">
                        ${formatPercent(changePercent)}
                    </div>
                </div>
            </div>
        `;
    }

    /**
     * Update watchlist UI - optimized with DOM cache
     */
    function updateWatchlistUI(watchlist) {
        if (!watchlist || watchlist.length === 0) {
            console.warn("Watchlist data is empty");
            return;
        }

        // Ensure DOM cache is initialized
        if (!domCache._initialized) {
            initDOMCache();
        }

        // Update all watchlist containers (overview and watchlist tab) - use cached containers
        const containers = [
            {
                container: domCache.containers.overviewWatchlist,
                renderFn: renderOverviewWatchlistItem,
            },
            {
                container: domCache.containers.watchlistWatchlist,
                renderFn: renderWatchlistItem,
            },
        ];

        containers.forEach(({ container, renderFn }) => {
            if (!container) return;

            // Find and preserve header row
            const header =
                container.querySelector(
                    ".grid.grid-cols-3.text-xs.text-slate-400.pb-2.border-b.border-slate-800"
                ) ||
                container.querySelector(
                    ".grid.grid-cols-3.text-xs.text-slate-400"
                );

            // Clear container but preserve header
            if (header) {
                // Remove all children except header
                const children = Array.from(container.children);
                children.forEach((child) => {
                    if (child !== header) {
                        child.remove();
                    }
                });
                // Append new watchlist items after header
                const itemsHTML = watchlist.map(renderFn).join("");
                container.insertAdjacentHTML("beforeend", itemsHTML);
            } else {
                // If no header found, check if container is empty or needs initial render
                const hasItems =
                    container.querySelectorAll("[data-symbol]").length > 0 ||
                    container.querySelectorAll(".grid.grid-cols-3.items-center")
                        .length > 0;

                if (!hasItems || container.children.length === 0) {
                    // Initial render - container might be empty
                    container.innerHTML = watchlist.map(renderFn).join("");
                } else {
                    // Update existing items without header (fallback)
                    // Find all watchlist items and replace them
                    const existingItems = container.querySelectorAll(
                        ".grid.grid-cols-3.items-center"
                    );
                    const itemsHTML = watchlist.map(renderFn).join("");

                    if (existingItems.length > 0) {
                        // Replace existing items
                        existingItems.forEach((item) => item.remove());
                        container.insertAdjacentHTML("beforeend", itemsHTML);
                    } else {
                        // Fallback: replace all content
                        container.innerHTML = itemsHTML;
                    }
                }
            }
        });
    }

    /**
     * Render top mover item HTML
     * @param {Object} mover - Top mover data
     * @returns {string} HTML string
     */
    function renderTopMoverItem(mover) {
        const changePercent = mover.changePercent || 0;
        const isPositive = changePercent >= 0;
        const type = isPositive ? "buy" : "sell";
        const price =
            typeof mover.price === "number"
                ? mover.price
                : parseFloat(mover.price) || 0;
        const colorClass = getCompanyColor(mover.symbol);
        const initial = mover.symbol
            ? mover.symbol.charAt(0).toUpperCase()
            : "?";

        return `
            <div class="flex items-center gap-3 lg:gap-4 border border-slate-800 rounded-lg p-3 lg:p-4 hover:bg-slate-800 transition-colors">
                <div class="w-10 h-10 ${colorClass} rounded-lg flex items-center justify-center text-white text-xs font-medium shrink-0">
                    ${initial}
                </div>
                <div class="flex-1 min-w-0">
                    <div class="text-sm text-white">${mover.symbol}</div>
                    <div class="text-xs text-slate-400 truncate">${
                        mover.name
                    }</div>
                </div>
                <div class="shrink-0">
                    ${generateMiniChart(
                        mover.chartData || [],
                        type === "sell" ? "down" : "up",
                        mover.symbol
                    )}
                </div>
                <div class="text-right shrink-0 min-w-0">
                    <div class="text-sm text-white truncate">${formatCurrency(
                        price
                    )}</div>
                    <div class="text-xs truncate ${
                        isPositive ? "text-green-500" : "text-red-500"
                    }">
                        ${formatPercent(changePercent)}
                    </div>
                </div>
                <div class="flex gap-2 shrink-0">
                    <button class="px-2 py-1 text-xs rounded ${
                        type === "sell"
                            ? "bg-red-500 hover:bg-red-600 text-white"
                            : "border border-slate-700 text-slate-400 hover:bg-slate-800"
                    } transition-colors">
                        Sell
                    </button>
                    <button class="px-2 py-1 text-xs rounded ${
                        type === "buy"
                            ? "bg-teal-500 hover:bg-teal-600 text-white"
                            : "border border-slate-700 text-slate-400 hover:bg-slate-800"
                    } transition-colors">
                        Buy
                    </button>
                </div>
            </div>
        `;
    }

    /**
     * Fetch top movers data (without UI update)
     */
    async function fetchTopMovers() {
        const cacheKey = "topMovers";
        if (!needsUpdate(cacheKey)) {
            const cached = dataCache.get(cacheKey);
            if (cached) {
                return cached.data;
            }
        }

        try {
            const response = await fetch(CONFIG.API_ENDPOINTS.topMovers);
            if (!response.ok) throw new Error(`HTTP ${response.status}`);

            const movers = await response.json();
            dataCache.set(cacheKey, { data: movers, timestamp: Date.now() });
            return movers;
        } catch (error) {
            console.error("Error fetching top movers:", error);
            return null;
        }
    }

    /**
     * Update top movers UI - optimized with DOM cache
     */
    function updateTopMoversUI(movers) {
        // Ensure DOM cache is initialized
        if (!domCache._initialized) {
            initDOMCache();
        }

        // Update all top movers containers (overview and market tab) - use cached containers
        const containers = [
            domCache.containers.overviewMovers,
            domCache.containers.marketMovers,
        ].filter(Boolean);

        containers.forEach((container) => {
            if (container) {
                container.innerHTML = movers.map(renderTopMoverItem).join("");
            }
        });
    }

    /**
     * Debounced update function
     */
    let updateTimeout = null;
    const debouncedUpdate = (() => {
        return function () {
            if (updateTimeout) clearTimeout(updateTimeout);
            updateTimeout = setTimeout(() => {
                updateAllData();
            }, CONFIG.DEBOUNCE_DELAY);
        };
    })();

    /**
     * Update all data sections - fetch all data first, then update UI simultaneously
     * Restores previous values if API call fails
     */
    async function updateAllData() {
        if (isUpdating) return;

        isUpdating = true;
        try {
            // Fetch all data in parallel
            const [portfolioData, tradesData, watchlistData, moversData] =
                await Promise.allSettled([
                    fetchPortfolioStats(),
                    fetchMyTrades(),
                    fetchWatchlist(),
                    fetchTopMovers(),
                ]);

            // Extract data from settled promises (handle failures gracefully)
            // If API call fails, use previous values
            const portfolio =
                portfolioData.status === "fulfilled"
                    ? portfolioData.value
                    : previousValues.portfolio;
            const trades =
                tradesData.status === "fulfilled"
                    ? tradesData.value
                    : previousValues.trades;
            const watchlist =
                watchlistData.status === "fulfilled"
                    ? watchlistData.value
                    : previousValues.watchlist;
            const movers =
                moversData.status === "fulfilled"
                    ? moversData.value
                    : previousValues.movers;

            // Update previous values only if we got new data
            if (portfolioData.status === "fulfilled" && portfolioData.value) {
                previousValues.portfolio = portfolioData.value;
            }
            if (tradesData.status === "fulfilled" && tradesData.value) {
                previousValues.trades = tradesData.value;
            }
            if (watchlistData.status === "fulfilled" && watchlistData.value) {
                previousValues.watchlist = watchlistData.value;
            }
            if (moversData.status === "fulfilled" && moversData.value) {
                previousValues.movers = moversData.value;
            }

            // Update all UI simultaneously using requestAnimationFrame for smooth rendering
            // Batch all updates in a single frame for better performance
            requestAnimationFrame(() => {
                // Use a single frame to update all UI elements
                // Only update if we have data (either new or previous)
                // Batch DOM reads and writes for better performance
                if (portfolio) updatePortfolioUI(portfolio);
                if (trades) updateTradesUI(trades);
                if (watchlist) updateWatchlistUI(watchlist);
                if (movers) updateTopMoversUI(movers);
            });
        } finally {
            isUpdating = false;
        }
    }

    /**
     * Initialize charts for overview watchlist on page load
     * Optimized: Charts are now pre-rendered in PHP, so this only updates if needed
     */
    function initializeOverviewCharts() {
        // Charts are now pre-rendered in PHP for faster initial load
        // This function only needs to update charts if they're missing
        const overviewContainer = document.getElementById(
            "overview-watchlist-list"
        );
        if (!overviewContainer) return;

        // Find chart containers that might be empty (shouldn't happen with PHP rendering)
        const chartContainers = overviewContainer.querySelectorAll(
            ".watchlist-chart[data-symbol]"
        );
        chartContainers.forEach((container) => {
            const symbol = container.getAttribute("data-symbol");
            if (!symbol) return;

            // Check if container is empty (shouldn't happen with PHP pre-rendering)
            const hasContent =
                container.querySelector("svg") ||
                container.querySelector(".watchlist-chart-svg");
            if (!hasContent) {
                // Fallback: Generate chart based on trend from change text
                const itemRow = container.closest(".grid.grid-cols-3");
                if (itemRow) {
                    const changeEl = itemRow.querySelector(".text-xs");
                    const isPositive =
                        changeEl &&
                        (changeEl.textContent.includes("+") ||
                            changeEl.classList.contains("text-green-500"));
                    const trend = isPositive ? "up" : "down";

                    // Create chart only if missing (shouldn't happen with PHP rendering)
                    container.innerHTML = generateMiniChart([], trend, symbol);
                }
            }
        });
    }

    /**
     * Initialize real-time updates - optimized
     */
    function init() {
        // Initialize DOM cache first
        initDOMCache();

        // Initialize overview charts only if overview tab is visible - optimized
        const overviewTab = document.getElementById("content-overview");
        if (overviewTab && !overviewTab.classList.contains("hidden")) {
            // Use requestIdleCallback for non-critical initialization
            if (window.requestIdleCallback) {
                requestIdleCallback(
                    () => {
                        initializeOverviewCharts();
                    },
                    { timeout: 500 }
                );
            } else {
                setTimeout(initializeOverviewCharts, 0);
            }
        }

        // Initial load - use requestIdleCallback if available
        if (window.requestIdleCallback) {
            requestIdleCallback(
                () => {
                    updateAllData();
                },
                { timeout: 1000 }
            );
        } else {
            updateAllData();
        }

        // Set up interval for real-time updates - optimized (removed redundant RAF loop)
        updateInterval = setInterval(() => {
            if (!isUpdating && document.visibilityState === "visible") {
                updateAllData();
            }
        }, CONFIG.UPDATE_INTERVAL);
    }

    /**
     * Cleanup function
     */
    function cleanup() {
        if (updateInterval) {
            clearInterval(updateInterval);
            updateInterval = null;
        }
    }

    // Initialize on DOM ready - optimized
    if (document.readyState === "loading") {
        document.addEventListener("DOMContentLoaded", init);
    } else {
        // DOM already loaded - use requestIdleCallback for better performance
        if (window.requestIdleCallback) {
            requestIdleCallback(init, { timeout: 500 });
        } else {
            setTimeout(init, 0);
        }
    }

    // Cleanup on page unload
    window.addEventListener("beforeunload", cleanup);

    // Pause updates when tab is hidden, resume when visible
    document.addEventListener("visibilitychange", () => {
        if (document.visibilityState === "hidden") {
            if (updateInterval) {
                clearInterval(updateInterval);
                updateInterval = null;
            }
        } else {
            if (!updateInterval) {
                updateInterval = setInterval(() => {
                    if (!isUpdating) {
                        updateAllData();
                    }
                }, CONFIG.UPDATE_INTERVAL);
                // Immediate update when tab becomes visible
                updateAllData();
            }
        }
    });

    // Expose cleanup for manual control if needed
    window.InvestmentRealtime = {
        update: updateAllData,
        cleanup: cleanup,
        clearCache: () => {
            dataCache.clear();
        },
    };
})();
