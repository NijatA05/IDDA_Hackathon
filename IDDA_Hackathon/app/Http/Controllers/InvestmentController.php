<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Exception;

class InvestmentController extends Controller
{
    /**
     * Get stock data from API
     * Uses Alpha Vantage API (free tier available)
     * Fallback to mock data if API key not configured
     */
    public function getStockData(Request $request, $symbol = null)
    {
        $symbol = $symbol ?? $request->input('symbol', 'AAPL');
        $apiKey = env('ALPHA_VANTAGE_API_KEY');

        if ($apiKey) {
            try {
                // Check cache first (30 seconds for real-time updates)
                $cacheKey = "stock_data_{$symbol}";
                $cached = Cache::get($cacheKey);

                if ($cached) {
                    return response()->json($cached);
                }

                // Fetch from Alpha Vantage API
                $response = Http::timeout(10)->get('https://www.alphavantage.co/query', [
                    'function' => 'GLOBAL_QUOTE',
                    'symbol' => $symbol,
                    'apikey' => $apiKey
                ]);

                if ($response->successful() && isset($response->json()['Global Quote'])) {
                    $quote = $response->json()['Global Quote'];

                    $price = (float) $quote['05. price'];
                    $previousClose = (float) $quote['08. previous close'];
                    $change = $price - $previousClose;
                    $changePercent = ($change / $previousClose) * 100;

                    // Get intraday data for chart
                    $chartData = $this->getIntradayData($symbol, $apiKey);

                    $data = [
                        'price' => $price,
                        'change' => round($change, 2),
                        'changePercent' => round($changePercent, 2),
                        'volume' => (int) $quote['06. volume'],
                        'chartData' => $chartData
                    ];

                    // Cache for 30 seconds for real-time updates
                    Cache::put($cacheKey, $data, 30);

                    return response()->json($data);
                }
            } catch (\Exception $e) {
                Log::error('Alpha Vantage API Error: ' . $e->getMessage());
            }
        }

        // Fallback to mock data
        return response()->json($this->getMockStockData($symbol));
    }

    /**
     * Get intraday data for chart
     */
    private function getIntradayData($symbol, $apiKey)
    {
        try {
            $cacheKey = "intraday_{$symbol}";
            $cached = Cache::get($cacheKey);

            if ($cached) {
                return $cached;
            }

            $response = Http::timeout(10)->get('https://www.alphavantage.co/query', [
                'function' => 'TIME_SERIES_INTRADAY',
                'symbol' => $symbol,
                'interval' => '5min',
                'apikey' => $apiKey,
                'outputsize' => 'compact'
            ]);

            if ($response->successful() && isset($response->json()['Time Series (5min)'])) {
                $timeSeries = $response->json()['Time Series (5min)'];
                $data = [];

                // Get last 20 data points
                $count = 0;
                foreach (array_reverse($timeSeries) as $time => $values) {
                    if ($count >= 20) break;
                    $data[] = (float) $values['4. close'];
                    $count++;
                }

                // Cache for 30 seconds for real-time updates
                Cache::put($cacheKey, $data, 30);
                return $data;
            }
        } catch (\Exception $e) {
            Log::error('Intraday API Error: ' . $e->getMessage());
        }

        // Fallback to mock data
        $price = $this->getMockStockData($symbol)['price'];
        return $this->generateMockChartData($price, 0);
    }

    /**
     * Get mock stock data (fallback)
     */
    private function getMockStockData($symbol)
    {
        $mockData = [
            'AAPL' => ['price' => 153.33, 'change' => 0.51, 'changePercent' => 0.51, 'volume' => 45230000],
            'META' => ['price' => 177.16, 'change' => 0.46, 'changePercent' => 0.26, 'volume' => 12800000],
            'TSLA' => ['price' => 214.24, 'change' => -0.73, 'changePercent' => -0.34, 'volume' => 89200000],
            'NFLX' => ['price' => 361.42, 'change' => 1.52, 'changePercent' => 0.42, 'volume' => 5600000],
            'GOOGL' => ['price' => 96.81, 'change' => 0.13, 'changePercent' => 0.13, 'volume' => 23400000],
            'AMZN' => ['price' => 101.16, 'change' => 1.48, 'changePercent' => 1.46, 'volume' => 34500000],
            'ADBE' => ['price' => 371.97, 'change' => 1.90, 'changePercent' => 0.51, 'volume' => 2100000],
            'ABNB' => ['price' => 137.01, 'change' => -0.92, 'changePercent' => -0.67, 'volume' => 3200000],
            'LCID' => ['price' => 11.01, 'change' => -0.72, 'changePercent' => -6.58, 'volume' => 8900000],
        ];

        $data = $mockData[$symbol] ?? $mockData['AAPL'];
        $data['chartData'] = $this->generateMockChartData($data['price'], $data['changePercent']);

        return $data;
    }

    /**
     * Get portfolio data - cached for performance
     */
    public function getPortfolioData()
    {
        // Cache portfolio data for 15 seconds
        return Cache::remember('portfolio_data', 15, function () {
            return response()->json([
                'unrealizedProfit' => 80.00,
                'unrealizedProfitChange' => -13.5,
                'realizedProfit' => 750.00,
                'realizedProfitChange' => 4.3,
                'balance' => 125450.80,
                'availableMargin' => 6500.00,
                'totalIncome' => 4750.00,
                'totalExpense' => 243.69,
                'incomeChange' => 8.2,
                'expenseChange' => -3.1,
            ]);
        });
    }

    /**
     * Get my trades - optimized with caching
     */
    public function getMyTrades()
    {
        // Cache trades data for 15 seconds to reduce API calls
        return Cache::remember('my_trades_data', 15, function () {
            $symbols = ['AAPL', 'META', 'TSLA', 'NFLX', 'LCID'];
            $names = [
                'AAPL' => 'Apple, Inc',
                'META' => 'Meta Platforms, Inc',
                'TSLA' => 'Tesla, Inc',
                'NFLX' => 'Netflix, Inc',
                'LCID' => 'Lucid Group, Inc'
            ];
            $profits = [
                'AAPL' => 1243.00,
                'META' => 435.00,
                'TSLA' => -410.00,
                'NFLX' => 269.00,
                'LCID' => 467.00
            ];

            $trades = [];
            foreach ($symbols as $symbol) {
                // Use cached stock data (already cached in getStockData)
                $stockData = $this->getStockData(new Request(), $symbol);
                $data = json_decode($stockData->getContent(), true);

                $trades[] = [
                    'symbol' => $symbol,
                    'name' => $names[$symbol],
                    'price' => $data['price'],
                    'change' => $data['change'],
                    'changePercent' => $data['changePercent'],
                    'totalProfit' => $profits[$symbol],
                    'quantity' => [10, 5, 3, 8, 20][array_search($symbol, $symbols)],
                    'protected' => $symbol === 'TSLA',
                    'chartData' => $data['chartData']
                ];
            }

            return response()->json($trades);
        });
    }

    /**
     * Get watchlist - optimized with caching
     */
    public function getWatchlist()
    {
        // Cache watchlist data for 15 seconds
        return Cache::remember('watchlist_data', 15, function () {
            $symbols = ['AMZN', 'ABNB', 'GOOGL', 'AAPL', 'TSLA'];
            $names = [
                'AMZN' => 'Amazon.com, Inc',
                'ABNB' => 'Airbnb, Inc',
                'GOOGL' => 'Alphabet, Inc',
                'AAPL' => 'Apple, Inc',
                'TSLA' => 'Tesla, Inc'
            ];

            $watchlist = [];
            foreach ($symbols as $symbol) {
                // Use cached stock data
                $stockData = $this->getStockData(new Request(), $symbol);
                $data = json_decode($stockData->getContent(), true);

                $watchlist[] = [
                    'symbol' => $symbol,
                    'name' => $names[$symbol],
                    'price' => $data['price'],
                    'change' => $data['change'],
                    'changePercent' => $data['changePercent'],
                    'chartData' => $data['chartData']
                ];
            }

            return response()->json($watchlist);
        });
    }

    /**
     * Get top movers - optimized with caching
     */
    public function getTopMovers()
    {
        // Cache top movers data for 15 seconds
        return Cache::remember('top_movers_data', 15, function () {
            $symbols = ['ADBE', 'ABNB', 'AAPL'];
            $names = [
                'ADBE' => 'Adobe, Inc',
                'ABNB' => 'Airbnb, Inc',
                'AAPL' => 'Apple, Inc'
            ];

            $movers = [];
            foreach ($symbols as $symbol) {
                // Use cached stock data
                $stockData = $this->getStockData(new Request(), $symbol);
                $data = json_decode($stockData->getContent(), true);

                $movers[] = [
                    'symbol' => $symbol,
                    'name' => $names[$symbol],
                    'price' => $data['price'],
                    'change' => $data['change'],
                    'changePercent' => $data['changePercent'],
                    'chartData' => $data['chartData']
                ];
            }

            // Sort by absolute change percent
            usort($movers, function ($a, $b) {
                return abs($b['changePercent']) <=> abs($a['changePercent']);
            });

            return response()->json($movers);
        });
    }

    /**
     * Generate mock chart data (for trading chart - more points)
     */
    private function generateMockChartData($basePrice, $changePercent)
    {
        $data = [];
        $points = 100; // More points for trading chart
        $variation = $basePrice * 0.03; // 3% variation

        // Generate realistic price movement
        $trend = $changePercent / 100;
        $volatility = $basePrice * 0.01;

        for ($i = 0; $i < $points; $i++) {
            // Add trend
            $trendValue = $basePrice + ($trend * $basePrice * ($i / $points));

            // Add random walk
            $randomWalk = (rand(-100, 100) / 100) * $volatility * sin($i / 10);

            // Add noise
            $noise = (rand(-50, 50) / 100) * $variation;

            $price = $trendValue + $randomWalk + $noise;
            $data[] = round(max($price, $basePrice * 0.9), 2); // Ensure price doesn't drop too much
        }

        return $data;
    }
}
