<?php

use App\Models\UiText;

if (! function_exists('translate_field')) {
    function translate_field(?object $model, string $field, ?string $locale = null, ?string $fallback = null): string
    {
        if (! $model) {
            return $fallback ?? '';
        }

        $locale = $locale ?? app()->getLocale();

        $defaultValue = data_get($model, $field, $fallback ?? '');

        if ($locale === 'id') {
            return (string) ($defaultValue ?? '');
        }

        $translations = data_get($model, 'translations', []);

        if (! is_array($translations)) {
            return (string) ($defaultValue ?? '');
        }

        $translatedValue = data_get($translations, "{$locale}.{$field}");

        if (! empty($translatedValue)) {
            return (string) $translatedValue;
        }

        return (string) ($defaultValue ?? '');
    }
}

if (! function_exists('ui_text')) {
    function ui_text(string $key, ?string $fallback = null, ?string $locale = null): string
    {
        $uiText = UiText::where('text_key', $key)->first();

        if (! $uiText) {
            return $fallback ?? $key;
        }

        return translate_field($uiText, 'text', $locale, $fallback ?? $uiText->text);
    }
}