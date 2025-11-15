<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class ChatController extends Controller
{
    /**
     * Send message to chatbot and get response
     */
    public function sendMessage(Request $request)
    {
        $request->validate([
            'message' => 'required|string|max:1000',
            'conversation_id' => 'nullable|integer',
        ]);

        $userMessage = $request->input('message');
        $conversationId = $request->input('conversation_id', 1);

        // Simple chatbot response logic
        // You can replace this with actual AI API integration (OpenAI, Anthropic, etc.)
        $response = $this->generateChatbotResponse($userMessage, $conversationId);

        return response()->json([
            'success' => true,
            'message' => $response,
            'conversation_id' => $conversationId,
        ]);
    }

    /**
     * Generate chatbot response
     * This is a simple rule-based chatbot. Replace with AI API integration.
     */
    private function generateChatbotResponse($userMessage, $conversationId)
    {
        $message = strtolower(trim($userMessage));

        // Greeting responses
        if (preg_match('/\b(hi|hello|hey|salam|salamlar)\b/', $message)) {
            return "Hello! How can I help you today?";
        }

        // Business related responses
        if (preg_match('/\b(business|biznes|şirkət|company|partnership|collaboration)\b/', $message)) {
            return "I can help you with business-related questions. What information would you like to know?";
        }

        // Order related responses
        if (preg_match('/\b(order|sifariş|sifarişlər|orders)\b/', $message)) {
            return "You can check the 'Orders' section for information about your orders. Which order would you like information about?";
        }

        // Product related responses
        if (preg_match('/\b(product|məhsul|məhsullar|products|item|items)\b/', $message)) {
            return "You can check the 'Products' section for information about our products. What would you like to know about our products?";
        }

        // Price related responses
        if (preg_match('/\b(price|qiymət|cost|məbləğ|pricing|quote)\b/', $message)) {
            return "For pricing information, please select the relevant product or service. For more detailed information, please contact us.";
        }

        // Help responses
        if (preg_match('/\b(help|kömək|yardım|necə|assistance|support)\b/', $message)) {
            return "I'm here to help! What topic do you need assistance with?";
        }

        // Thank you responses
        if (preg_match('/\b(thanks|thank you|təşəkkür|sağ ol|appreciate)\b/', $message)) {
            return "You're welcome! Is there anything else I can help you with?";
        }

        // Meeting/schedule related responses
        if (preg_match('/\b(meeting|görüş|schedule|appointment|time|date)\b/', $message)) {
            return "I can help you schedule a meeting. What date and time would work best for you?";
        }

        // Default response
        return "I understand. You can check the relevant sections for more detailed information, or feel free to ask your question in a more specific way. How can I assist you?";
    }
}

