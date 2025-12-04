<?php

namespace App\Services;

class GithubService
{
        public function fetchUserActivity(string $username): void
    {
        $apiUrl = "https://api.github.com/users/{$username}/events";

        // Initialize cURL session
        $ch = curl_init();

        // Set cURL options
        curl_setopt($ch, CURLOPT_URL, $apiUrl);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'User-Agent: PHP-Cli-Request'
        ]);

        // Execute cURL request
        $response = curl_exec($ch);

        // Check for cURL errors
        if (curl_errno($ch)) {
            echo "Error: " . curl_error($ch) . PHP_EOL;
            curl_close($ch);
            return;
        }

        // Get HTTP response code
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

        // Close cURL session
        curl_close($ch);

        // Handle response
        if ($httpCode === 200) {
            $events = json_decode($response, true);
            if (json_last_error() === JSON_ERROR_NONE) {
                echo "User Activity for {$username}:" . PHP_EOL;
                file_put_contents(__DIR__ .'/../../data/response.json', $response);
                foreach ($events as $event) {
                    echo "- Type: " . $event['type'] . ", Repo: " . $event['repo']['name'] . PHP_EOL;
                }
            } else {
                echo "Error decoding JSON response." . PHP_EOL;
            }
        } else {
            echo "Failed to fetch user activity. HTTP Status Code: {$httpCode}" . PHP_EOL;
        }
    }
}