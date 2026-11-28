<?php

namespace App\Services;

use App\Models\ChatLog;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class AiService
{
    /** @var array<int, array{q: string, a: string}> */
    protected array $faq = [
        [
            'q' => 'popcorn catering tin austin wedding',
            'a' => 'Kernelcrest builds catering tins for Austin weddings and events. Call (512) 555-0212 or use the contact form.',
        ],
        [
            'q' => 'chile lime caramel butter flavors',
            'a' => 'Daily scoop boards rotate butter, caramel, and chile lime — ask about seasonal R&D batches.',
        ],
        [
            'q' => 'wholesale popcorn bags cafes bars',
            'a' => 'Wholesale 5lb bags restock cafes and venues with ERP-tracked inventory.',
        ],
        [
            'q' => 'event cart popcorn staffing',
            'a' => 'Event carts include setup windows, power notes, and staffed scoop service.',
        ],
        [
            'q' => 'corporate gift popcorn tins',
            'a' => 'Corporate gift programs quote artwork, allergens, and ship dates before production.',
        ],
        [
            'q' => 'round rock cedar park delivery',
            'a' => 'We serve Austin, Round Rock, Cedar Park, and Hill Country venues.',
        ],
        [
            'q' => 'allergen labeling popcorn shop',
            'a' => 'Flavor R&D and gift tins log allergen notes before a batch hits the board.',
        ],
        [
            'q' => 'same day popcorn order austin',
            'a' => 'Same-day scoop retail is walk-in; catering tins need a production window — call for rush options.',
        ],
    ];

    public function chat(string $message, ?string $sessionId = null): array
    {
        $reply = null;
        $source = 'demo';

        if ($key = config('services.openai.key')) {
            try {
                $reply = $this->callOpenAi($message, $key);
                $source = 'openai';
            } catch (\Throwable) {
                $reply = null;
            }
        }

        if (! $reply && ($gemini = config('services.gemini.key'))) {
            try {
                $reply = $this->callGemini($message, $gemini);
                $source = 'gemini';
            } catch (\Throwable) {
                $reply = null;
            }
        }

        if (! $reply) {
            $reply = $this->demoReply($message);
            $source = 'demo';
        }

        ChatLog::query()->create([
            'session_id' => $sessionId,
            'message' => $message,
            'reply' => $reply,
            'source' => $source,
        ]);

        return ['reply' => $reply, 'source' => $source];
    }

    public function generate(string $type, string $prompt): string
    {
        $message = match ($type) {
            'blog' => "Write a concise SEO blog post outline and intro for an asbestos testing laboratory about: {$prompt}",
            'description' => "Write a compelling service description for asbestos testing / lab analysis: {$prompt}",
            'automation' => "Suggest 5 practical AI automations for an asbestos testing SME ERP related to: {$prompt}",
            'troubleshoot' => "Troubleshoot this asbestos testing / lab operations issue with clear steps: {$prompt}",
            default => $prompt,
        };

        $result = $this->chat($message);

        return $result['reply'];
    }

    protected function demoReply(string $message): string
    {
        $hay = Str::lower($message);
        $best = null;
        $bestScore = 0;

        foreach ($this->faq as $item) {
            $score = 0;
            foreach (explode(' ', $item['q']) as $word) {
                if ($word !== '' && str_contains($hay, $word)) {
                    $score++;
                }
            }
            if ($score > $bestScore) {
                $bestScore = $score;
                $best = $item['a'];
            }
        }

        if ($best && $bestScore > 0) {
            return $best;
        }

        return 'Thanks for reaching Kernelcrest Popcorn Co. We serve gourmet popcorn, catering tins, and wholesale across Austin. Ask about flavors or carts — or call (512) 555-0212.';
    }

    protected function callOpenAi(string $message, string $key): string
    {
        $response = Http::withToken($key)
            ->timeout(30)
            ->post('https://api.openai.com/v1/chat/completions', [
                'model' => config('services.openai.model', 'gpt-4o-mini'),
                'messages' => [
                    [
                        'role' => 'system',
                        'content' => 'You are the Kernelcrest Popcorn Co assistant for an Austin, TX popcorn shop. Be concise about flavors, catering tins, wholesale, and event carts. Never invent food-safety certifications.',
                    ],
                    ['role' => 'user', 'content' => $message],
                ],
                'temperature' => 0.4,
            ]);

        $response->throw();

        return (string) data_get($response->json(), 'choices.0.message.content', 'Unable to generate a response.');
    }

    protected function callGemini(string $message, string $key): string
    {
        $model = config('services.gemini.model', 'gemini-1.5-flash');
        $response = Http::timeout(30)
            ->post("https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent?key={$key}", [
                'contents' => [
                    [
                        'parts' => [
                            ['text' => "You are the Kernelcrest Popcorn Co assistant for an Austin, TX popcorn shop. Be concise about flavors, catering tins, wholesale, and event carts. Never invent food-safety certifications.
{$message}"],
                        ],
                    ],
                ],
            ]);

        $response->throw();

        return (string) data_get($response->json(), 'candidates.0.content.parts.0.text', 'Unable to generate a response.');
    }
}
