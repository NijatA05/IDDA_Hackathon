# Investment API Setup

Investment səhifəsi real stock market API ilə işləyir. Alpha Vantage API istifadə olunur.

## Alpha Vantage API Key Əlavə Etmək

1. **API Key Alın:**
   - https://www.alphavantage.co/support/#api-key saytına gedin
   - Pulsuz API key alın (email ilə qeydiyyatdan keçin)

2. **API Key-i .env Faylına Əlavə Edin:**
   
   `.env` faylını açın və əlavə edin:
   ```
   ALPHA_VANTAGE_API_KEY=your_api_key_here
   ```

3. **Cache Təmizləyin:**
   ```bash
   php artisan cache:clear
   php artisan config:clear
   ```

## API Xüsusiyyətləri

- **Real-time Stock Data:** Alpha Vantage API-dən real stock məlumatları gətirilir
- **Intraday Charts:** 5 dəqiqəlik interval ilə chart məlumatları
- **Caching:** Məlumatlar 5 dəqiqə cache-də saxlanılır (API limit-ləri üçün)
- **Fallback:** API key yoxdursa və ya xəta baş verərsə, mock data istifadə olunur

## API Endpoints

- `GET /api/investment/portfolio` - Portfolio statistikaları
- `GET /api/investment/trades` - My Trades siyahısı
- `GET /api/investment/watchlist` - Watchlist
- `GET /api/investment/top-movers` - Top movers
- `GET /api/investment/stock/{symbol}` - Müəyyən stock məlumatı

## Qeydlər

- Alpha Vantage free tier: 5 API calls/dəqiqə, 500 calls/gün limiti var
- Cache istifadəsi API limit-lərini azaldır
- API key olmadan da işləyir (mock data ilə)

