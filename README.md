# BankApp - IDDA Hackathon Project

A modern banking and financial management application built with Laravel, featuring business management, investment tracking, and real-time stock market data integration.

## 🚀 Features

### Core Features
- **User Authentication** - Secure login system with session management
- **Business Management** - Complete B2B business operations management
  - Product management
  - B2B company management
  - Order processing
  - Business messaging
  - Product announcements
  - Feedback system
  - AI-powered company analysis
- **Investment Dashboard** - Real-time stock market tracking
  - Portfolio management
  - Trade history
  - Watchlist functionality
  - Top movers tracking
  - Real-time stock data via Alpha Vantage API
- **Chat System** - Real-time messaging capabilities
- **JSON Storage** - File-based data storage (no database required)

### Technical Highlights
- ✅ **No Database Required** - Uses JSON file storage for data persistence
- ✅ **File-based Sessions & Cache** - No database dependencies
- ✅ **Real-time Stock Data** - Integration with Alpha Vantage API
- ✅ **Modern UI** - Built with Tailwind CSS and Vite
- ✅ **RESTful API** - Clean API endpoints for all features

## 🛠️ Tech Stack

- **Backend:** Laravel 12.x
- **Frontend:** Blade Templates, Tailwind CSS 4.x
- **Build Tool:** Vite 7.x
- **PHP:** 8.2+
- **Node.js:** Required for frontend assets
- **Storage:** JSON files (no database)

## 📋 Requirements

- PHP >= 8.2
- Composer
- Node.js >= 18.x and npm
- Web server (Apache/Nginx) or PHP built-in server

## 🔧 Installation

### Step 1: Clone the Repository

```bash
git clone <your-repo-url>
cd IDDA_Hackathon
```

### Step 2: Install Dependencies

```bash
# Install PHP dependencies
composer install

# Install Node.js dependencies
npm install
```

### Step 3: Environment Configuration

```bash
# Copy environment file (if not exists)
cp .env.example .env

# Generate application key
php artisan key:generate
```

### Step 4: Configure Environment Variables

Edit `.env` file and ensure the following settings:

```env
SESSION_DRIVER=file
CACHE_STORE=file

# Optional: Alpha Vantage API Key for real stock data
ALPHA_VANTAGE_API_KEY=your_api_key_here
```

> **Note:** Get your free Alpha Vantage API key from [https://www.alphavantage.co/support/#api-key](https://www.alphavantage.co/support/#api-key)

### Step 5: Build Assets

```bash
# For production
npm run build

# For development (with hot reload)
npm run dev
```

### Step 6: Run the Application

**Development Mode (Two Terminals):**

Terminal 1 - Laravel Server:
```bash
php artisan serve
```

Terminal 2 - Vite Dev Server:
```bash
npm run dev
```

**Production Mode (Single Terminal):**
```bash
npm run build
php artisan serve
```

### Step 7: Access the Application

Open your browser and navigate to: **http://localhost:8000**

### Login Credentials

- **Email:** Any email (e.g., `test@example.com`)
- **Password:** Any password (e.g., `password`)

## 📁 Project Structure

```
IDDA_Hackathon/
├── app/
│   ├── Console/Commands/      # Artisan commands
│   ├── Http/Controllers/       # Application controllers
│   │   ├── AuthController.php
│   │   ├── BusinessController.php
│   │   ├── ChatController.php
│   │   ├── DashboardController.php
│   │   └── InvestmentController.php
│   ├── Models/                 # Eloquent models
│   ├── Services/               # Business logic services
│   │   └── JsonStorageService.php
│   └── Providers/             # Service providers
├── config/                     # Configuration files
├── database/                   # Database migrations (not used)
├── public/                     # Public assets
├── resources/
│   └── views/                  # Blade templates
│       ├── auth/               # Authentication views
│       ├── dashboard/          # Dashboard views
│       └── welcome.blade.php
├── routes/
│   └── web.php                 # Web routes
├── storage/
│   └── app/
│       └── json/               # JSON data storage
├── tests/                      # Test files
└── vendor/                     # Composer dependencies
```

## 🔌 API Endpoints

### Investment API

- `GET /api/investment/portfolio` - Get portfolio statistics
- `GET /api/investment/trades` - Get trade history
- `GET /api/investment/watchlist` - Get watchlist
- `GET /api/investment/top-movers` - Get top movers
- `GET /api/investment/stock/{symbol}` - Get specific stock data

### Business API

- `GET /api/business/products` - List all products
- `POST /api/business/products` - Create new product
- `PUT /api/business/products/{id}` - Update product
- `DELETE /api/business/products/{id}` - Delete product

- `GET /api/business/b2b-companies` - List B2B companies
- `POST /api/business/b2b-companies` - Create B2B company
- `PUT /api/business/b2b-companies/{id}` - Update B2B company
- `DELETE /api/business/b2b-companies/{id}` - Delete B2B company

- `GET /api/business/orders` - List orders
- `POST /api/business/orders` - Create order
- `PUT /api/business/orders/{id}` - Update order
- `DELETE /api/business/orders/{id}` - Delete order

- `GET /api/business/messages` - List messages
- `POST /api/business/messages` - Send message
- `PUT /api/business/messages/{id}` - Update message
- `DELETE /api/business/messages/{id}` - Delete message

- `GET /api/business/requests` - List requests
- `POST /api/business/requests` - Create request
- `PUT /api/business/requests/{id}` - Update request
- `DELETE /api/business/requests/{id}` - Delete request

- `GET /api/business/product-announcements` - List announcements
- `POST /api/business/product-announcements` - Create announcement
- `PUT /api/business/product-announcements/{id}` - Update announcement
- `DELETE /api/business/product-announcements/{id}` - Delete announcement

- `GET /api/business/feedbacks` - List feedbacks
- `POST /api/business/feedbacks` - Create feedback
- `PUT /api/business/feedbacks/{id}` - Update feedback
- `DELETE /api/business/feedbacks/{id}` - Delete feedback

- `POST /api/business/analyze-company` - AI company analysis

### Chat API

- `POST /api/chat/message` - Send chat message

## 💾 JSON Storage

This application uses JSON files for data storage instead of a traditional database. All data is stored in `storage/app/json/` directory.

### Benefits
- ✅ No database setup required
- ✅ Easy to backup and restore
- ✅ Human-readable data format
- ✅ Perfect for small to medium projects

### Storage Service

The `JsonStorageService` provides a simple interface for CRUD operations:

```php
use App\Services\JsonStorageService;

$storage = new JsonStorageService();

// Read data
$users = $storage->read('users', []);

// Create record
$storage->create('users', ['name' => 'John', 'email' => 'john@example.com']);

// Find record
$user = $storage->find('users', 'email', 'john@example.com');

// Update record
$storage->update('users', 'id', 1, ['name' => 'John Updated']);

// Delete record
$storage->delete('users', 'id', 1);
```

For more details, see [JSON_STORAGE_USAGE.md](./JSON_STORAGE_USAGE.md)

## 🔐 Alpha Vantage API Setup

To enable real-time stock market data:

1. Get a free API key from [Alpha Vantage](https://www.alphavantage.co/support/#api-key)
2. Add to `.env`:
   ```env
   ALPHA_VANTAGE_API_KEY=your_api_key_here
   ```
3. Clear cache:
   ```bash
   php artisan cache:clear
   php artisan config:clear
   ```

**Note:** Without an API key, the application will use mock data for demonstration purposes.

For more details, see [API_SETUP.md](./API_SETUP.md)

## 🧪 Development

### Clear Cache

```bash
php artisan optimize:clear
```

### Run Tests

```bash
php artisan test
```

### Code Formatting

```bash
./vendor/bin/pint
```

## 📚 Documentation

- [START.md](./START.md) - Quick start guide
- [API_SETUP.md](./API_SETUP.md) - Alpha Vantage API setup
- [JSON_STORAGE_USAGE.md](./JSON_STORAGE_USAGE.md) - JSON storage usage guide
- [NO_DATABASE_NEEDED.md](./NO_DATABASE_NEEDED.md) - Database-free setup guide
- [GITHUB_SETUP.md](./GITHUB_SETUP.md) - GitHub repository setup

## 🤝 Contributing

Contributions are welcome! Please feel free to submit a Pull Request.

## 📝 License

This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).

## 🙏 Acknowledgments

- Built with [Laravel](https://laravel.com)
- Stock data provided by [Alpha Vantage](https://www.alphavantage.co)
- UI powered by [Tailwind CSS](https://tailwindcss.com)

---

**Note:** This project was developed for the IDDA Hackathon and uses JSON file storage instead of a traditional database for simplicity and ease of deployment.

