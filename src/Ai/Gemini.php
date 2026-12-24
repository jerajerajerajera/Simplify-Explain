<?php

declare(strict_types=1);

namespace Simplify\Explain\Ai;

/** Gemini through the Gemini API generateContent call, with a JSON schema for the answer. */
final class Gemini extends Provider
{
    public const ENDPOINT = 'https://generativelanguage.googleapis.com/v1beta/models/';

    private const BLOCKED = ['SAFETY', 'RECITATION', 'BLOCKLIST', 'PROHIBITED_CONTENT', 'SPII'];

    public static function company(): string
    {
        return 'Google';
    }

    public static function label(): string
    {
        return 'Gemini by Google';
    }

    public static function models(): array
    {
        return [
            'gemini-3.8-flash' => 'balanced',
            'gemini-3.5-flash-lite' => 'cheapest',
        ];
    }

    public static function modelName(string $model): string
    {
        return match ($model) {
            'gemini-3.8-flash' => 'Gemini 3.8 Flash',
            'gemini-3.5-flash-lite' => 'Gemini 3.5 Flash-Lite',
            default => $model,
        };
    }

    public static function keyPlaceholder(): string
    {
        return 'AIza…';
    }

    public static function keyPage(): string
    {
        return 'aistudio.google.com';
    }

    public static function request(string $key, string $model, string $instructions, array $schema, string $question, array $earlier = []): array
    {
        return [
            'url' => self::ENDPOINT.rawurlencode($model).':generateContent',
            'headers' => ['x-goog-api-key' => $key],
            'body' => [
                'systemInstruction' => ['parts' => [['text' => $instructions]]],
                'contents' => array_map(
                    fn (array $message) => ['role' => $message['role'] === 'assistant' ? 'model' : 'user', 'parts' => [['text' => $message['content']]]],
                    self::messages($question, $earlier),
                ),
                'generationConfig' => [
                    'responseMimeType' => 'application/json',
                    'responseJsonSchema' => self::withoutAdditionalProperties($schema),
                    'maxOutputTokens' => 8000,
                ],
            ],
        ];
    }

    public static function testRequest(string $key, string $model): array
    {
        return [
            'url' => self::ENDPOINT.rawurlencode($model).':generateContent',
            'headers' => ['x-goog-api-key' => $key],
            'body' => [
                'contents' => [['role' => 'user', 'parts' => [['text' => 'Reply with OK.']]]],
                'generationConfig' => ['maxOutputTokens' => 64],
            ],
        ];
    }

    public static function text(array $body): ?string
    {
        if (! empty($body['promptFeedback']['blockReason'])) {
            return null;
        }
        $candidate = $body['candidates'][0] ?? null;
        if (! is_array($candidate) || in_array($candidate['finishReason'] ?? null, self::BLOCKED, true)) {
            return null;
        }
        $text = '';
        foreach ((array) ($candidate['content']['parts'] ?? []) as $part) {
            if (is_array($part) && empty($part['thought'])) {
                $text .= (string) ($part['text'] ?? '');
            }
        }

        return $text !== '' ? $text : null;
    }

    /**
     * Gemini's schema support does not need additionalProperties.
     *
     * @param  array<string, mixed>  $schema
     * @return array<string, mixed>
     */
    private static function withoutAdditionalProperties(array $schema): array
    {
        unset($schema['additionalProperties']);
        foreach ($schema as $name => $value) {
            if (is_array($value)) {
                $schema[$name] = self::withoutAdditionalProperties($value);
            }
        }

        return $schema;
    }
}
