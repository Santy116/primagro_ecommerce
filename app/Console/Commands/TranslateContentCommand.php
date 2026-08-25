<?php

namespace App\Console\Commands;

use App\Models\Article;
use App\Models\Category;
use App\Models\CompanyProfile;
use App\Models\Gallery;
use App\Models\Product;
use App\Models\UiText;
use App\Services\TranslationService;
use Illuminate\Console\Command;
use Illuminate\Database\Eloquent\Model;

class TranslateContentCommand extends Command
{
    protected $signature = 'content:translate
        {--force : Regenerate translations even if translations already exist}';

    protected $description = 'Translate application content into supported languages.';

    public function handle(
        TranslationService $translationService
    ): int {
        if (config('translation.driver') === 'disabled') {
            $this->error('Translation driver is disabled.');

            return self::FAILURE;
        }

        $force = (bool) $this->option('force');
        $total = 0;

        $total += $this->translateRecords(
            UiText::class,
            ['text'],
            $translationService,
            $force,
            'UI Texts'
        );

        $total += $this->translateRecords(
            CompanyProfile::class,
            [
                'tagline',
                'hero_title',
                'hero_subtitle',
                'about',
                'vision',
                'mission',
            ],
            $translationService,
            $force,
            'Company Profiles'
        );

        $total += $this->translateRecords(
            Category::class,
            [
                'name',
                'description',
            ],
            $translationService,
            $force,
            'Categories'
        );

        $total += $this->translateRecords(
            Product::class,
            [
                'name',
                'description',
                'specification',
            ],
            $translationService,
            $force,
            'Products'
        );

        $total += $this->translateRecords(
            Gallery::class,
            [
                'title',
                'description',
            ],
            $translationService,
            $force,
            'Galleries'
        );

        $total += $this->translateRecords(
            Article::class,
            [
                'title',
                'content',
            ],
            $translationService,
            $force,
            'Articles'
        );

        $this->info(
            "Translation process finished. Total updated records: {$total}"
        );

        return self::SUCCESS;
    }

    private function translateRecords(
        string $modelClass,
        array $fields,
        TranslationService $translationService,
        bool $force,
        string $label
    ): int {
        $updated = 0;

        $modelClass::query()
            ->chunkById(
                25,
                function ($records) use (
                    $fields,
                    $translationService,
                    $force,
                    &$updated
                ): void {
                    foreach ($records as $record) {
                        if (
                            ! $force
                            && $this->hasCompleteTranslations(
                                $record,
                                $fields
                            )
                        ) {
                            continue;
                        }

                        $sourceFields = $this->sourceFields(
                            $record,
                            $fields
                        );

                        if ($sourceFields === []) {
                            continue;
                        }

                        $record->translations =
                            $translationService->translateFields(
                                $sourceFields
                            );

                        $record->save();

                        $updated++;
                    }
                }
            );

        $this->line(
            "{$label}: {$updated} record(s) updated."
        );

        return $updated;
    }

    private function sourceFields(
        Model $record,
        array $fields
    ): array {
        $sourceFields = [];

        foreach ($fields as $field) {
            $value = data_get(
                $record,
                $field
            );

            if ($value === null) {
                continue;
            }

            $value = trim(
                (string) $value
            );

            if ($value === '') {
                continue;
            }

            $sourceFields[$field] = $value;
        }

        return $sourceFields;
    }

    private function hasCompleteTranslations(
        Model $record,
        array $fields
    ): bool {
        $translations = $record->translations;

        if (! is_array($translations)) {
            return false;
        }

        foreach (
            (array) config(
                'translation.target_locales',
                []
            )
            as $locale
        ) {
            foreach ($fields as $field) {
                $source = trim(
                    (string) data_get(
                        $record,
                        $field,
                        ''
                    )
                );

                if ($source === '') {
                    continue;
                }

                $translated = trim(
                    (string) data_get(
                        $translations,
                        "{$locale}.{$field}",
                        ''
                    )
                );

                if ($translated === '') {
                    return false;
                }
            }
        }

        return true;
    }
}