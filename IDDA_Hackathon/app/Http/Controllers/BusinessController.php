<?php

namespace App\Http\Controllers;

use App\Services\JsonStorageService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class BusinessController extends Controller
{
    protected $jsonStorage;

    public function __construct(JsonStorageService $jsonStorage)
    {
        $this->jsonStorage = $jsonStorage;
    }

    /**
     * Get all products
     */
    public function getProducts(): JsonResponse
    {
        $products = $this->jsonStorage->all('products');
        return response()->json($products);
    }

    /**
     * Create a new product
     */
    public function createProduct(Request $request): JsonResponse
    {
        $data = $request->only(['name', 'category', 'price', 'stock', 'description', 'image']);
        $this->jsonStorage->create('products', $data);
        return response()->json(['success' => true, 'message' => 'Product created successfully']);
    }

    /**
     * Update a product
     */
    public function updateProduct(Request $request, $id): JsonResponse
    {
        $data = $request->only(['name', 'category', 'price', 'stock', 'description', 'image']);
        
        // Try to find by numeric ID first, then by string ID or name
        $products = $this->jsonStorage->all('products');
        $found = null;
        
        foreach ($products as $product) {
            if ($product['id'] == $id || (isset($product['id']) && $product['id'] === $id) || 
                (isset($product['name']) && $product['name'] === $id)) {
                $found = $product;
                $actualId = $product['id'];
                break;
            }
        }
        
        if (!$found) {
            return response()->json(['success' => false, 'message' => 'Product not found'], 404);
        }
        
        $success = $this->jsonStorage->update('products', 'id', $actualId, $data);
        
        if (!$success) {
            return response()->json(['success' => false, 'message' => 'Failed to update'], 500);
        }
        
        return response()->json(['success' => true, 'message' => 'Product updated successfully']);
    }

    /**
     * Delete a product
     */
    public function deleteProduct($id): JsonResponse
    {
        // Try to find by numeric ID first, then by string ID or name
        $products = $this->jsonStorage->all('products');
        $found = null;
        
        foreach ($products as $product) {
            if ($product['id'] == $id || (isset($product['id']) && $product['id'] === $id) || 
                (isset($product['name']) && $product['name'] === $id)) {
                $found = $product;
                $actualId = $product['id'];
                break;
            }
        }
        
        if (!$found) {
            return response()->json(['success' => false, 'message' => 'Product not found'], 404);
        }
        
        $success = $this->jsonStorage->delete('products', 'id', $actualId);
        
        if (!$success) {
            return response()->json(['success' => false, 'message' => 'Failed to delete'], 500);
        }
        
        return response()->json(['success' => true, 'message' => 'Product deleted successfully']);
    }

    /**
     * Get all B2B companies
     */
    public function getB2BCompanies(): JsonResponse
    {
        $companies = $this->jsonStorage->all('b2b_companies');
        return response()->json($companies);
    }

    /**
     * Create a new B2B company
     */
    public function createB2BCompany(Request $request): JsonResponse
    {
        $data = $request->only([
            'name', 'category', 'type', 'status', 'amount', 'projects', 
            'since', 'contact', 'email', 'phone', 'address', 'website', 
            'description', 'employees', 'founded'
        ]);
        $this->jsonStorage->create('b2b_companies', $data);
        return response()->json(['success' => true, 'message' => 'B2B company created successfully']);
    }

    /**
     * Update a B2B company
     */
    public function updateB2BCompany(Request $request, $id): JsonResponse
    {
        $data = $request->only([
            'name', 'category', 'type', 'status', 'amount', 'projects', 
            'since', 'contact', 'email', 'phone', 'address', 'website', 
            'description', 'employees', 'founded'
        ]);
        
        // Try to find by numeric ID first, then by string ID or name
        $companies = $this->jsonStorage->all('b2b_companies');
        $found = null;
        
        foreach ($companies as $company) {
            if ($company['id'] == $id || (isset($company['id']) && $company['id'] === $id) || 
                (isset($company['name']) && $company['name'] === $id)) {
                $found = $company;
                $actualId = $company['id'];
                break;
            }
        }
        
        if (!$found) {
            return response()->json(['success' => false, 'message' => 'B2B company not found'], 404);
        }
        
        $success = $this->jsonStorage->update('b2b_companies', 'id', $actualId, $data);
        
        if (!$success) {
            return response()->json(['success' => false, 'message' => 'Failed to update'], 500);
        }
        
        return response()->json(['success' => true, 'message' => 'B2B company updated successfully']);
    }

    /**
     * Delete a B2B company
     */
    public function deleteB2BCompany($id): JsonResponse
    {
        // Try to find by numeric ID first, then by string ID or name
        $companies = $this->jsonStorage->all('b2b_companies');
        $found = null;
        
        foreach ($companies as $company) {
            if ($company['id'] == $id || (isset($company['id']) && $company['id'] === $id) || 
                (isset($company['name']) && $company['name'] === $id)) {
                $found = $company;
                $actualId = $company['id'];
                break;
            }
        }
        
        if (!$found) {
            return response()->json(['success' => false, 'message' => 'B2B company not found'], 404);
        }
        
        $success = $this->jsonStorage->delete('b2b_companies', 'id', $actualId);
        
        if (!$success) {
            return response()->json(['success' => false, 'message' => 'Failed to delete'], 500);
        }
        
        return response()->json(['success' => true, 'message' => 'B2B company deleted successfully']);
    }

    /**
     * Get all orders
     */
    public function getOrders(): JsonResponse
    {
        $orders = $this->jsonStorage->all('orders');
        return response()->json($orders);
    }

    /**
     * Create a new order
     */
    public function createOrder(Request $request): JsonResponse
    {
        $data = $request->only(['order_id', 'customer', 'product', 'quantity', 'amount', 'status', 'date']);
        $this->jsonStorage->create('orders', $data);
        return response()->json(['success' => true, 'message' => 'Order created successfully']);
    }

    /**
     * Update an order
     */
    public function updateOrder(Request $request, $id): JsonResponse
    {
        $data = $request->only(['order_id', 'customer', 'product', 'quantity', 'amount', 'status', 'statusColor', 'date']);
        
        // Try to find by numeric ID first, then by string ID
        $orders = $this->jsonStorage->all('orders');
        $found = null;
        
        foreach ($orders as $order) {
            if ($order['id'] == $id || (isset($order['id']) && $order['id'] === $id) || 
                (isset($order['order_id']) && $order['order_id'] === $id)) {
                $found = $order;
                $actualId = $order['id'];
                break;
            }
        }
        
        if (!$found) {
            return response()->json(['success' => false, 'message' => 'Order not found'], 404);
        }
        
        $success = $this->jsonStorage->update('orders', 'id', $actualId, $data);
        
        if (!$success) {
            return response()->json(['success' => false, 'message' => 'Failed to update'], 500);
        }
        
        return response()->json(['success' => true, 'message' => 'Order updated successfully']);
    }

    /**
     * Delete an order
     */
    public function deleteOrder($id): JsonResponse
    {
        // Try to find by numeric ID first, then by string ID
        $orders = $this->jsonStorage->all('orders');
        $found = null;
        
        foreach ($orders as $order) {
            if ($order['id'] == $id || (isset($order['id']) && $order['id'] === $id) || 
                (isset($order['order_id']) && $order['order_id'] === $id)) {
                $found = $order;
                $actualId = $order['id'];
                break;
            }
        }
        
        if (!$found) {
            return response()->json(['success' => false, 'message' => 'Order not found'], 404);
        }
        
        $success = $this->jsonStorage->delete('orders', 'id', $actualId);
        
        if (!$success) {
            return response()->json(['success' => false, 'message' => 'Failed to delete'], 500);
        }
        
        return response()->json(['success' => true, 'message' => 'Order deleted successfully']);
    }

    /**
     * Get all messages
     */
    public function getMessages(): JsonResponse
    {
        $messages = $this->jsonStorage->all('messages');
        return response()->json($messages);
    }

    /**
     * Create a new message
     */
    public function createMessage(Request $request): JsonResponse
    {
        $data = $request->only(['sender', 'subject', 'message', 'time', 'read', 'priority']);
        $this->jsonStorage->create('messages', $data);
        return response()->json(['success' => true, 'message' => 'Message created successfully']);
    }

    /**
     * Update a message
     */
    public function updateMessage(Request $request, $id): JsonResponse
    {
        $data = $request->only(['sender', 'subject', 'message', 'time', 'read', 'priority']);
        $success = $this->jsonStorage->update('messages', 'id', $id, $data);
        
        if (!$success) {
            return response()->json(['success' => false, 'message' => 'Message not found'], 404);
        }
        
        return response()->json(['success' => true, 'message' => 'Message updated successfully']);
    }

    /**
     * Delete a message
     */
    public function deleteMessage($id): JsonResponse
    {
        $success = $this->jsonStorage->delete('messages', 'id', $id);
        
        if (!$success) {
            return response()->json(['success' => false, 'message' => 'Message not found'], 404);
        }
        
        return response()->json(['success' => true, 'message' => 'Message deleted successfully']);
    }

    /**
     * Get all requests
     */
    public function getRequests(): JsonResponse
    {
        $requests = $this->jsonStorage->all('requests');
        return response()->json($requests);
    }

    /**
     * Create a new request
     */
    public function createRequest(Request $request): JsonResponse
    {
        $data = $request->only(['request_id', 'type', 'requester', 'description', 'status', 'date', 'priority']);
        $this->jsonStorage->create('requests', $data);
        return response()->json(['success' => true, 'message' => 'Request created successfully']);
    }

    /**
     * Update a request
     */
    public function updateRequest(Request $request, $id): JsonResponse
    {
        $data = $request->only(['request_id', 'type', 'requester', 'company', 'description', 'message', 'status', 'statusColor', 'date', 'priority', 'category']);
        
        // Try to find by numeric ID first, then by string ID
        $requests = $this->jsonStorage->all('requests');
        $found = null;
        
        foreach ($requests as $req) {
            if ($req['id'] == $id || (isset($req['id']) && $req['id'] === $id) || 
                (isset($req['request_id']) && $req['request_id'] === $id)) {
                $found = $req;
                $actualId = $req['id'];
                break;
            }
        }
        
        if (!$found) {
            return response()->json(['success' => false, 'message' => 'Request not found'], 404);
        }
        
        $success = $this->jsonStorage->update('requests', 'id', $actualId, $data);
        
        if (!$success) {
            return response()->json(['success' => false, 'message' => 'Failed to update'], 500);
        }
        
        return response()->json(['success' => true, 'message' => 'Request updated successfully']);
    }

    /**
     * Delete a request
     */
    public function deleteRequest($id): JsonResponse
    {
        // Try to find by numeric ID first, then by string ID
        $requests = $this->jsonStorage->all('requests');
        $found = null;
        
        foreach ($requests as $req) {
            if ($req['id'] == $id || (isset($req['id']) && $req['id'] === $id) || 
                (isset($req['request_id']) && $req['request_id'] === $id)) {
                $found = $req;
                $actualId = $req['id'];
                break;
            }
        }
        
        if (!$found) {
            return response()->json(['success' => false, 'message' => 'Request not found'], 404);
        }
        
        $success = $this->jsonStorage->delete('requests', 'id', $actualId);
        
        if (!$success) {
            return response()->json(['success' => false, 'message' => 'Failed to delete'], 500);
        }
        
        return response()->json(['success' => true, 'message' => 'Request deleted successfully']);
    }

    /**
     * Get all product announcements
     */
    public function getProductAnnouncements(): JsonResponse
    {
        $announcements = $this->jsonStorage->all('product_announcements');
        return response()->json($announcements);
    }

    /**
     * Create a new product announcement
     */
    public function createProductAnnouncement(Request $request): JsonResponse
    {
        $data = $request->only([
            'id', 'company', 'product', 'description', 'price', 'category', 
            'status', 'statusColor', 'date', 'views', 'interests'
        ]);
        $this->jsonStorage->create('product_announcements', $data);
        return response()->json(['success' => true, 'message' => 'Product announcement created successfully']);
    }

    /**
     * Update a product announcement
     */
    public function updateProductAnnouncement(Request $request, $id): JsonResponse
    {
        $data = $request->only([
            'id', 'company', 'product', 'description', 'price', 'category', 
            'status', 'statusColor', 'date', 'views', 'interests'
        ]);
        
        // Try to find by numeric ID first, then by string ID
        $announcements = $this->jsonStorage->all('product_announcements');
        $found = null;
        
        foreach ($announcements as $announcement) {
            if ($announcement['id'] == $id || (isset($announcement['id']) && $announcement['id'] === $id)) {
                $found = $announcement;
                $actualId = $announcement['id'];
                break;
            }
        }
        
        if (!$found) {
            return response()->json(['success' => false, 'message' => 'Product announcement not found'], 404);
        }
        
        $success = $this->jsonStorage->update('product_announcements', 'id', $actualId, $data);
        
        if (!$success) {
            return response()->json(['success' => false, 'message' => 'Failed to update'], 500);
        }
        
        return response()->json(['success' => true, 'message' => 'Product announcement updated successfully']);
    }

    /**
     * Delete a product announcement
     */
    public function deleteProductAnnouncement($id): JsonResponse
    {
        // Try to find by numeric ID first, then by string ID
        $announcements = $this->jsonStorage->all('product_announcements');
        $found = null;
        
        foreach ($announcements as $announcement) {
            if ($announcement['id'] == $id || (isset($announcement['id']) && $announcement['id'] === $id)) {
                $found = $announcement;
                $actualId = $announcement['id'];
                break;
            }
        }
        
        if (!$found) {
            return response()->json(['success' => false, 'message' => 'Product announcement not found'], 404);
        }
        
        $success = $this->jsonStorage->delete('product_announcements', 'id', $actualId);
        
        if (!$success) {
            return response()->json(['success' => false, 'message' => 'Failed to delete'], 500);
        }
        
        return response()->json(['success' => true, 'message' => 'Product announcement deleted successfully']);
    }

    /**
     * Get all feedbacks
     */
    public function getFeedbacks(): JsonResponse
    {
        $feedbacks = $this->jsonStorage->all('feedbacks');
        return response()->json($feedbacks);
    }

    /**
     * Create a new feedback
     */
    public function createFeedback(Request $request): JsonResponse
    {
        $data = $request->only([
            'id', 'announcement_id', 'company', 'product', 'user', 'user_company', 
            'rating', 'comment', 'date', 'verified'
        ]);
        $this->jsonStorage->create('feedbacks', $data);
        return response()->json(['success' => true, 'message' => 'Feedback created successfully']);
    }

    /**
     * Update a feedback
     */
    public function updateFeedback(Request $request, $id): JsonResponse
    {
        $data = $request->only([
            'id', 'announcement_id', 'company', 'product', 'user', 'user_company', 
            'rating', 'comment', 'date', 'verified'
        ]);
        
        // Try to find by numeric ID first, then by string ID
        $feedbacks = $this->jsonStorage->all('feedbacks');
        $found = null;
        
        foreach ($feedbacks as $feedback) {
            if ($feedback['id'] == $id || (isset($feedback['id']) && $feedback['id'] === $id)) {
                $found = $feedback;
                $actualId = $feedback['id'];
                break;
            }
        }
        
        if (!$found) {
            return response()->json(['success' => false, 'message' => 'Feedback not found'], 404);
        }
        
        $success = $this->jsonStorage->update('feedbacks', 'id', $actualId, $data);
        
        if (!$success) {
            return response()->json(['success' => false, 'message' => 'Failed to update'], 500);
        }
        
        return response()->json(['success' => true, 'message' => 'Feedback updated successfully']);
    }

    /**
     * Delete a feedback
     */
    public function deleteFeedback($id): JsonResponse
    {
        // Try to find by numeric ID first, then by string ID
        $feedbacks = $this->jsonStorage->all('feedbacks');
        $found = null;
        
        foreach ($feedbacks as $feedback) {
            if ($feedback['id'] == $id || (isset($feedback['id']) && $feedback['id'] === $id)) {
                $found = $feedback;
                $actualId = $feedback['id'];
                break;
            }
        }
        
        if (!$found) {
            return response()->json(['success' => false, 'message' => 'Feedback not found'], 404);
        }
        
        $success = $this->jsonStorage->delete('feedbacks', 'id', $actualId);
        
        if (!$success) {
            return response()->json(['success' => false, 'message' => 'Failed to delete'], 500);
        }
        
        return response()->json(['success' => true, 'message' => 'Feedback deleted successfully']);
    }

    /**
     * Analyze company with AI
     */
    public function analyzeCompany(Request $request): JsonResponse
    {
        try {
            $companyIndex = $request->input('company_index');
            $companyData = $request->input('company_data', []);
            
            if ($companyIndex === null) {
                return response()->json([
                    'success' => false,
                    'error' => 'Company index is required'
                ], 400);
            }
            
            // Get company from storage
            $companies = $this->jsonStorage->all('b2b_companies');
            
            if (!isset($companies[$companyIndex])) {
                return response()->json([
                    'success' => false,
                    'error' => 'Company not found'
                ], 404);
            }
            
            $company = $companies[$companyIndex];
            
            // Generate AI analysis based on company metrics
            $analysis = $this->generateCompanyAnalysis($company);
            
            return response()->json([
                'success' => true,
                'analysis' => $analysis,
                'is_mock' => true,
                'note' => 'This analysis was generated using algorithmic evaluation based on company metrics.'
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => 'Failed to analyze company: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Generate company analysis based on metrics
     */
    private function generateCompanyAnalysis($company): array
    {
        // Extract metrics
        $amountStr = preg_replace('/[^0-9.]/', '', $company['amount'] ?? '0');
        $amount = floatval($amountStr);
        
        $projectsStr = preg_replace('/[^0-9]/', '', $company['projects'] ?? '0');
        $projects = intval($projectsStr);
        
        $employees = $company['employees'] ?? '';
        $founded = intval($company['founded'] ?? date('Y'));
        $yearsActive = date('Y') - $founded;
        
        // Calculate success rating (0-10 scale)
        $rating = 5.0; // Base rating
        
        // Amount score (0-3 points)
        if ($amount >= 500000) {
            $rating += 3;
        } elseif ($amount >= 350000) {
            $rating += 2.5;
        } elseif ($amount >= 200000) {
            $rating += 2;
        } elseif ($amount >= 100000) {
            $rating += 1;
        }
        
        // Projects score (0-2 points)
        if ($projects >= 15) {
            $rating += 2;
        } elseif ($projects >= 10) {
            $rating += 1.5;
        } elseif ($projects >= 7) {
            $rating += 1;
        } elseif ($projects >= 5) {
            $rating += 0.5;
        }
        
        // Employee count score (0-2 points)
        if (strpos($employees, '1000') !== false || strpos($employees, '5000') !== false) {
            $rating += 2;
        } elseif (strpos($employees, '500') !== false || strpos($employees, '300') !== false) {
            $rating += 1.5;
        } elseif (strpos($employees, '200') !== false || strpos($employees, '100') !== false) {
            $rating += 1;
        } elseif (strpos($employees, '50') !== false || strpos($employees, '80') !== false) {
            $rating += 0.5;
        }
        
        // Age score (0-1.5 points)
        if ($yearsActive >= 8) {
            $rating += 1.5;
        } elseif ($yearsActive >= 5) {
            $rating += 1;
        } elseif ($yearsActive >= 3) {
            $rating += 0.5;
        }
        
        // Status score (0-0.5 points)
        if (($company['status'] ?? '') === 'Active') {
            $rating += 0.5;
        }
        
        // Normalize to 0-10 scale
        $rating = min(10, max(0, $rating));
        
        // Generate strengths
        $strengths = [];
        if ($amount >= 200000) {
            $strengths[] = "Strong financial performance with significant revenue generation";
        }
        if ($projects >= 10) {
            $strengths[] = "Established track record with multiple successful projects";
        }
        if ($yearsActive >= 5) {
            $strengths[] = "Experienced company with proven stability in the market";
        }
        if (strpos($employees, '500') !== false || strpos($employees, '1000') !== false) {
            $strengths[] = "Large team size indicating organizational capacity and scalability";
        }
        if (($company['status'] ?? '') === 'Active') {
            $strengths[] = "Active business status showing current operational capability";
        }
        if (empty($strengths)) {
            $strengths[] = "Growing company with potential for development";
        }
        
        // Generate opportunities
        $opportunities = [];
        if ($amount < 200000) {
            $opportunities[] = "Opportunity to increase revenue through expanded client base and service offerings";
        }
        if ($projects < 10) {
            $opportunities[] = "Potential to diversify project portfolio and expand market reach";
        }
        if ($yearsActive < 5) {
            $opportunities[] = "Growth opportunity to establish stronger market presence and brand recognition";
        }
        if (strpos($employees, '100') === false && strpos($employees, '200') === false) {
            $opportunities[] = "Consider strategic hiring to expand capabilities and handle larger projects";
        }
        if (empty($opportunities)) {
            $opportunities[] = "Maintain current growth trajectory and explore new market segments";
        }
        
        // Generate recommendations
        $recommendations = [];
        if ($rating >= 8) {
            $recommendations[] = "Continue maintaining high standards and consider expansion into new markets";
            $recommendations[] = "Leverage strong position to form strategic partnerships";
        } elseif ($rating >= 6) {
            $recommendations[] = "Focus on increasing project volume and client retention";
            $recommendations[] = "Invest in team development and operational efficiency";
        } else {
            $recommendations[] = "Prioritize building a stronger client base and project portfolio";
            $recommendations[] = "Consider strategic investments in marketing and business development";
        }
        $recommendations[] = "Regular monitoring of key performance indicators to track progress";
        $recommendations[] = "Maintain active communication with existing clients to ensure satisfaction";
        
        // Format success rating text
        $ratingText = "**Success Rating: {$rating}/10**\n\n";
        if ($rating >= 8) {
            $ratingText .= "This company demonstrates excellent performance across multiple metrics. ";
            $ratingText .= "With strong financial indicators, established project history, and active status, ";
            $ratingText .= "the company shows high potential for continued success.";
        } elseif ($rating >= 6) {
            $ratingText .= "This company shows good performance with room for improvement. ";
            $ratingText .= "The company has a solid foundation and is positioned well for growth.";
        } else {
            $ratingText .= "This company is in a growth phase with opportunities for development. ";
            $ratingText .= "With focused efforts on key areas, the company can achieve significant progress.";
        }
        
        return [
            'success_rating' => $ratingText,
            'strengths' => "**Strengths:**\n\n" . implode("\n\n", array_map(function($s) {
                return "• " . $s;
            }, $strengths)),
            'opportunities' => "**Opportunities for Growth:**\n\n" . implode("\n\n", array_map(function($o) {
                return "• " . $o;
            }, $opportunities)),
            'recommendations' => "**AI Recommendations:**\n\n" . implode("\n\n", array_map(function($r) {
                return "• " . $r;
            }, $recommendations))
        ];
    }
}
