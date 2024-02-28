<?php

namespace App\Services;

use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;
use OpenAI;

class VisionTriage
{
    protected $client;
    protected $imageManager;

    public function __construct()
    {
        $this->client = OpenAI::client(env('OPENAI_API_KEY', 'mock'));
        $this->imageManager = new ImageManager(new Driver());
    }

    public function triageBug(string $imagePath, string $userComment): array
    {
        if (env('OPENAI_API_KEY', 'mock') === 'mock') {
            return [
                'priority' => 'Medium',
                'component' => 'UI/UX',
                'steps' => "1. Mock step\n2. Mock step",
            ];
        }

        // 1. Compress Image
        $image = $this->imageManager->read($imagePath);
        if ($image->width() > 1080) {
            $image->scaleDown(1080, 1080);
        }
        $base64Image = base64_encode((string)$image->toJpeg(70));

        // 2. Vision API
        $prompt = "You are a QA Triage AI. Look at this screenshot and the user comment: '{$userComment}'. " .
                  "1. Estimate Priority (Low, Medium, High). " .
                  "2. Guess the Component (e.g. Navigation, Form, Checkout, Unknown). " .
                  "3. Draft 'Steps to Reproduce'. " .
                  "Return valid JSON: {\"priority\": \"...\", \"component\": \"...\", \"steps\": \"...\"}";

        try {
            $result = $this->client->chat()->create([
                'model' => 'gpt-4-vision-preview',
                'messages' => [
                    [
                        'role' => 'user',
                        'content' => [
                            ['type' => 'text', 'text' => $prompt],
                            ['type' => 'image_url', 'image_url' => ['url' => "data:image/jpeg;base64,{$base64Image}", 'detail' => 'high']]
                        ]
                    ]
                ],
                'max_tokens' => 500,
            ]);

            $jsonResponse = str_replace(['```json', '```'], '', $result->choices[0]->message->content);
            return json_decode(trim($jsonResponse), true);
        } catch (\Exception $e) {
            return [
                'priority' => 'Unknown',
                'component' => 'Unknown',
                'steps' => "Failed to triage: " . $e->getMessage(),
            ];
        }
    }
}
