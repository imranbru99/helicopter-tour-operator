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
            'q' => 'helicopter tour operator las vegas pad canyon',
            'a' => 'Rotorvista runs heli briefs, pad desks, canyon stacks, flight itineraries, kit routing, and flight-week support for Las Vegas and Grand Canyon helicopter guests.',
        ],
        [
            'q' => 'helicopter tour brief dates party route',
            'a' => 'Rotorvista stores pad windows and the first canyon hold with the brief.',
        ],
        [
            'q' => 'pad desk slots weight notes',
            'a' => 'Pad jobs publish call times and FBO contacts.',
        ],
        [
            'q' => 'flight itinerary photo landing windows',
            'a' => 'Itinerary jobs attach photo windows and landing checks.',
        ],
        [
            'q' => 'las vegas grand canyon helicopter service area',
            'a' => 'We serve Las Vegas, Grand Canyon helicopter travelers, and Southern Nevada aerial groups.',
        ],
        [
            'q' => 'cost price helicopter tour brief estimate',
            'a' => 'Fees depend on route and party size. Rotorvista quotes after the brief.',
        ],
        [
            'q' => 'whatsapp helicopter tour status',
            'a' => 'Message Rotorvista on WhatsApp or call (702) 555-1405 for flight status.',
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
            'blog' => "Write a concise blog post outline and intro for a helicopter tour operator about: {$prompt}",
            'description' => "Write a compelling service description for a helicopter tour operator: {$prompt}",
            'automation' => "Suggest 5 practical AI automations for a helicopter tour operator ERP related to: {$prompt}",
            'troubleshoot' => "Troubleshoot this helicopter tour operator operations issue with clear steps: {$prompt}",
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

        return 'Thanks for reaching Rotorvista Helicopter Tours. We run Las Vegas pad boards and canyon stacks. Ask about planning - or call (702) 555-1405.';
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
                        'content' => 'You are the Rotorvista Helicopter Tours assistant for a Las Vegas, NV helicopter tour operator. Be concise about pads, canyon routes, and kits. Never invent weather or flight guarantees.',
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
                            ['text' => "You are the Rotorvista Helicopter Tours assistant for a Las Vegas, NV helicopter tour operator. Be concise about pads, canyon routes, and kits. Never invent weather or flight guarantees.
{$message}"],
                        ],
                    ],
                ],
            ]);

        $response->throw();

        return (string) data_get($response->json(), 'candidates.0.content.parts.0.text', 'Unable to generate a response.');
    }
}
