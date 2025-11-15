<?php

namespace App\Http\Controllers;

use App\Services\JsonStorageService;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    protected $jsonStorage;

    public function __construct(JsonStorageService $jsonStorage)
    {
        $this->jsonStorage = $jsonStorage;
    }

    /**
     * Check if user is authenticated
     */
    private function checkAuth()
    {
        if (!session()->has('is_authenticated')) {
            return redirect()->route('login');
        }
        return null;
    }

    public function business()
    {
        $redirect = $this->checkAuth();
        if ($redirect) {
            return $redirect;
        }

        // Initialize data from JSON storage
        // If files don't exist, seed them
        $this->initializeBusinessData();

        // Load data from JSON files
        $b2bCompanies = $this->jsonStorage->all('b2b_companies');
        $products = $this->jsonStorage->all('products');
        $orders = $this->jsonStorage->all('orders');
        $messages = $this->jsonStorage->all('messages');
        $requests = $this->jsonStorage->all('requests');
        $productAnnouncements = $this->jsonStorage->all('product_announcements');
        $feedbacks = $this->jsonStorage->all('feedbacks');

        // For conversations and chat messages, we'll keep them in the view for now
        // as they have a more complex structure
        $conversations = [];
        $allChatMessages = [];

        return view('dashboard.business', [
            'activeTab' => 'business',
            'b2bCompanies' => $b2bCompanies,
            'products' => $products,
            'orders' => $orders,
            'messages' => $messages,
            'requests' => $requests,
            'productAnnouncements' => $productAnnouncements,
            'feedbacks' => $feedbacks,
            'conversations' => $conversations,
            'allChatMessages' => $allChatMessages,
        ]);
    }

    /**
     * Initialize business data if JSON files don't exist
     */
    protected function initializeBusinessData()
    {
        if (!$this->jsonStorage->exists('b2b_companies')) {
            $seeder = new \Database\Seeders\BusinessDataSeeder();
            $seeder->run();
        }
    }
}

