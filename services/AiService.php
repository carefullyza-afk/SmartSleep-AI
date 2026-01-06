<?php

if (!file_exists(__DIR__ . '/../config/ai_config.php')) {
    die("Configuration file not found. Please create config/ai_config.php");
}

require_once __DIR__ . '/../config/ai_config.php';

class AiService
{
    private $apiKey;
    private $model;

    public function __construct()
    {
        $this->apiKey = OPENAI_API_KEY;
        $this->model = OPENAI_MODEL;
    }
    public function getSleepRecommendation($userData, $ruleBasedClassification)
    {
        $prompt = $this->constructPrompt($userData, $ruleBasedClassification);


        if ($this->apiKey === 'YOUR_OPENAI_API_KEY') {
            return $this->getMockResponse($ruleBasedClassification);
        }

        return $this->callOpenAI($prompt, $ruleBasedClassification);
    }
    private function constructPrompt($data, $classification)
    {
        return "Role: Sleep Health Expert.
        Task: Analyze the user's sleep data and provide a personalized sleep schedule and advice.
        
        User Profile:
        - Age: {$data['age']}
        - Activity: {$data['activity']}
        - Wake Up Time: {$data['wake_time']}
        - Sleep Duration: {$data['sleep_duration']} hours
        - Caffeine Intake: {$data['caffeine']}
        - Gadget Use: {$data['gadget']}
        - Fatigue Level (1-5): {$data['fatigue']}
        
        System Classification: {$classification}
        
        Output format (JSON):
        {
            \"recommended_bedtime\": \"HH:MM\",
            \"recommended_wake_time\": \"HH:MM\",
            \"sleep_duration_ideal\": \"X hours\",
            \"advice\": [\"tip 1\", \"tip 2\", \"tip 3\"],
            \"analysis\": \"Brief analysis of why they are classified as {$classification}.\"
        }";
    }

    private function callOpenAI($prompt, $classification = 'Unknown')
    {

        $baseUrl = defined('OPENAI_BASE_URL') ? OPENAI_BASE_URL : 'https://api.openai.com/v1';

        $baseUrl = rtrim($baseUrl, '/');
        $url = $baseUrl . '/chat/completions';

        $data = [
            'model' => $this->model,
            'messages' => [
                ['role' => 'system', 'content' => 'You are a helpful sleep health assistant. Respond strictly in JSON.'],
                ['role' => 'user', 'content' => $prompt]
            ],
            'temperature' => 0.7
        ];

        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Content-Type: application/json',
            'Authorization: Bearer ' . $this->apiKey,
            'HTTP-Referer: http://localhost/smartsleep-ai',
            'X-Title: SmartSleep AI'
        ]);

        // Timeout Optimizations
        curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 10); // 10 seconds to connect
        curl_setopt($ch, CURLOPT_TIMEOUT, 45);        // 45 seconds max execution

        $response = curl_exec($ch);

        if (curl_errno($ch)) {
            $error_msg = curl_error($ch);
            curl_close($ch);
            return $this->getMockResponse($classification, "Connection Timeout: " . $error_msg);
        }

        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($httpCode === 200) {
            $result = json_decode($response, true);
            $content = $result['choices'][0]['message']['content'];

            $content = str_replace(['```json', '```'], '', $content);
            return json_decode($content, true);
        } else {
            $errorMessage = $this->getErrorMessage($httpCode);
            return $this->getMockResponse($classification ?? 'Unknown', $errorMessage);
        }
    }

    private function getErrorMessage($httpCode)
    {
        switch ($httpCode) {
            case 429:
                return "Rate Limit Exceeded (429): You've made too many requests. Free tier has limited requests per minute. Please wait a few moments and try again.";
            case 401:
                return "Authentication Error (401): Invalid API key. Please check your configuration.";
            case 403:
                return "Access Forbidden (403): Your API key doesn't have permission to access this model.";
            case 500:
            case 502:
            case 503:
                return "Server Error ($httpCode): The API service is temporarily unavailable. Please try again later.";
            default:
                return "API Error ($httpCode): Unable to connect to AI service.";
        }
    }
    private function getMockResponse($classification, $error = null)
    {
        return [
            "recommended_bedtime" => "22:30",
            "recommended_wake_time" => "06:30",
            "sleep_duration_ideal" => "8 hours",
            "advice" => [
                "This is a MOCK response because the API Key is invalid or missing.",
                "Please configure a valid OpenAI API Key in config/ai_config.php.",
                "Establish a consistent sleep routine."
            ],
            "analysis" => "Logic-based classification: " . $classification . ". " . ($error ? "($error)" : "")
        ];
    }
}
?>