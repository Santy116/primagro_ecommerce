<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class TranslationService
{
    public function translateFields(array $fields): array
    {
        $translations = [];

        foreach ($this->targetLocales() as $locale) {
            foreach ($fields as $field => $value) {
                $translations[$locale][$field] = $this->translateText((string) $value, $locale);
            }
        }

        return $translations;
    }

    public function translateText(string $text, string $targetLocale): string
    {
        if (trim($text) === '') {
            return '';
        }

        if ($this->driver() === 'disabled') {
            return $text;
        }

        if ($this->driver() === 'libretranslate') {
            return $this->translateWithLibreTranslate($text, $targetLocale);
        }

        return $text;
    }

    private function translateWithLibreTranslate(string $text, string $targetLocale): string
    {
        $url = config('translation.libretranslate.url');
        $apiKey = config('translation.libretranslate.api_key');

        if (! $url) {
            return $text;
        }

        try {
            $response = Http::timeout(20)->post($url, [
                'q' => $text,
                'source' => $this->sourceLocale(),
                'target' => $targetLocale,
                'format' => 'text',
                'api_key' => $apiKey,
            ]);

            if (! $response->successful()) {
                Log::warning('Translation request failed.', [
                    'status' => $response->status(),
                    'target_locale' => $targetLocale,
                ]);

                return $text;
            }

            return (string) ($response->json('translatedText') ?? $text);
        } catch (\Throwable $exception) {
            Log::warning('Translation service error.', [
                'message' => $exception->getMessage(),
                'target_locale' => $targetLocale,
            ]);

            return $text;
        }
    }

    private function driver(): string
    {
        return (string) config('translation.driver', 'disabled');
    }

    private function sourceLocale(): string
    {
        return (string) config('translation.source_locale', 'id');
    }

    private function targetLocales(): array
    {
        return (array) config('translation.target_locales', []);
    }
}