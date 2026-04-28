<?php
require_once 'session.php';
requireLogin();

header('Content-Type: application/json');

// Get request data
$input = json_decode(file_get_contents('php://input'), true);
$messages = $input['messages'] ?? [];

if (empty($messages)) {
    echo json_encode(['success' => false, 'error' => 'No messages provided']);
    exit();
}

// Your Anthropic API key - REPLACE THIS WITH YOUR ACTUAL KEY
// Get your key from: https://console.anthropic.com/
$apiKey = 'YOUR_ANTHROPIC_API_KEY_HERE';

// If you don't have an API key yet, this is a fallback demo response
if ($apiKey === 'YOUR_ANTHROPIC_API_KEY_HERE') {
    // Demo mode - return helpful message
    echo json_encode([
        'success' => true,
        'message' => "**Demo Mode Active**\n\nTo use the real AI Resume Builder, you need to add your Anthropic API key.\n\n**How to get started:**\n\n1. Go to https://console.anthropic.com/\n2. Sign up for an account (free credits available)\n3. Create an API key\n4. Open `ai_chat.php` and replace `YOUR_ANTHROPIC_API_KEY_HERE` with your actual key\n\n**Example of what I can do:**\n\n**Resume Optimization:**\n• Rewrite bullet points for stronger impact\n• Add quantifiable achievements\n• Optimize for ATS systems\n• Tailor content for specific roles\n\n**Career Counseling:**\n• Career path recommendations\n• Skill gap analysis\n• Interview preparation\n• Job search strategies\n\n*Note: This is a demo response. Add your API key to unlock full AI capabilities!*"
    ]);
    exit();
}

try {
    // Prepare messages for Claude API
    $apiMessages = [];
    $systemPrompt = '';
    
    foreach ($messages as $msg) {
        // Extract system prompt from first user message if it's a system instruction
        if ($msg['role'] === 'user' && strpos($msg['content'], 'You are an expert resume writer') !== false) {
            $systemPrompt = $msg['content'];
        } else {
            $apiMessages[] = [
                'role' => $msg['role'],
                'content' => $msg['content']
            ];
        }
    }
    
    // Call Anthropic Claude API
    $response = callAnthropicAPI($apiKey, $apiMessages, $systemPrompt);
    
    echo json_encode([
        'success' => true,
        'message' => $response
    ]);
    
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'error' => $e->getMessage()
    ]);
}

function callAnthropicAPI($apiKey, $messages, $systemPrompt = '') {
    $url = 'https://api.anthropic.com/v1/messages';
    
    $data = [
        'model' => 'claude-sonnet-4-20250514',
        'max_tokens' => 4096,
        'messages' => $messages
    ];
    
    if (!empty($systemPrompt)) {
        $data['system'] = $systemPrompt;
    }
    
    $ch = curl_init($url);
    
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Content-Type: application/json',
        'x-api-key: ' . $apiKey,
        'anthropic-version: 2023-06-01'
    ]);
    
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    
    if (curl_errno($ch)) {
        throw new Exception('API request failed: ' . curl_error($ch));
    }
    
    curl_close($ch);
    
    if ($httpCode !== 200) {
        $errorData = json_decode($response, true);
        $errorMessage = $errorData['error']['message'] ?? 'Unknown API error';
        throw new Exception('API Error: ' . $errorMessage);
    }
    
    $result = json_decode($response, true);
    
    if (!isset($result['content'][0]['text'])) {
        throw new Exception('Invalid API response format');
    }
    
    return $result['content'][0]['text'];
}
?>
