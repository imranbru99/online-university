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
            'q' => 'online university san jose live cohort async',
            'a' => 'Pixelcampus Online University offers live cohorts and async modules across Silicon Valley.',
        ],
        [
            'q' => 'digital admissions identity verification online',
            'a' => 'Digital admissions include online applications and identity verification on the learner record.',
        ],
        [
            'q' => 'learner tech support lms webcam proctor',
            'a' => 'Tech support covers LMS access, webcams, and proctor plugins with ticket history on the profile.',
        ],
        [
            'q' => 'credentials badges digital diploma verify',
            'a' => 'Credentials desks issue digital diplomas, badges, and employer verify links.',
        ],
        [
            'q' => 'stackable certificate micro credential degree',
            'a' => 'Stackable certificates ladder into degree maps when learners go degree-seeking.',
        ],
        [
            'q' => 'santa clara sunnyvale palo alto silicon valley',
            'a' => 'We serve San Jose, Santa Clara, Sunnyvale, Palo Alto, and nearby communities.',
        ],
        [
            'q' => 'whatsapp apply online admission',
            'a' => 'Message Pixelcampus on WhatsApp or call (408) 555-4604 to apply for online admission.',
        ],
        [
            'q' => 'live cohort seminar schedule pacific time',
            'a' => 'Live cohort calendars publish Pacific Time seminar slots with ERP attendance tracking.',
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

        return 'Thanks for reaching Pixelcampus Online University. We help Silicon Valley learners with online admissions, live cohorts, async modules, tech support, credentials, and stackable certs. Ask about admission — or call (408) 555-4604.';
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
                        'content' => 'You are the Pixelcampus Online University assistant for a San Jose, CA online university. Be concise about digital admissions, live cohorts, async modules, tech support, credentials, and stackable certificates. Never invent guaranteed employment or credential outcomes.',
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
                            ['text' => "You are the Pixelcampus Online University assistant for a San Jose, CA online university. Be concise about digital admissions, live cohorts, async modules, tech support, credentials, and stackable certificates. Never invent guaranteed employment or credential outcomes.
{$message}"],
                        ],
                    ],
                ],
            ]);

        $response->throw();

        return (string) data_get($response->json(), 'candidates.0.content.parts.0.text', 'Unable to generate a response.');
    }
}
