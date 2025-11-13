<?php
$apiKey = 'AIzaSyAIo5cydkQEQFckMLmvXUSrBVcPlvkpOrs';
$response = file_get_contents("https://generativelanguage.googleapis.com/v1beta/models?key=$apiKey");
$data = json_decode($response, true);

echo "Available Gemini Models:\n";
echo "========================\n";

foreach($data['models'] as $model) {
    echo "Name: " . $model['name'] . "\n";
    echo "Display: " . $model['displayName'] . "\n";
    if (isset($model['description'])) {
        echo "Description: " . substr($model['description'], 0, 100) . "...\n";
    }
    echo "---\n";
}