<?php

namespace App\Providers;

use App\Models\Article;
use App\Models\Category;
use App\Models\CompanyProfile;
use App\Models\Gallery;
use App\Models\Product;
use App\Models\UiText;
use App\Services\TranslationService;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Mail;
use Symfony\Component\Mailer\Bridge\Brevo\Transport\BrevoTransportFactory;
use Symfony\Component\Mailer\Transport\Dsn;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
    }

    public function boot(): void
    
    {
        Mail::extend('brevo', function () {
    return (new BrevoTransportFactory)->create(
        new Dsn(
            'brevo+api',
            'default',
            config('services.brevo.key')
        )
    );
});
        $this->registerAutoTranslation(
            UiText::class,
            [
                'text',
            ]
        );

        $this->registerAutoTranslation(
            CompanyProfile::class,
            [
                'tagline',
                'hero_title',
                'hero_subtitle',
                'about',
                'vision',
                'mission',
            ]
        );

        $this->registerAutoTranslation(
            Category::class,
            [
                'name',
                'description',
            ]
        );

        $this->registerAutoTranslation(
            Product::class,
            [
                'name',
                'description',
                'specification',
            ]
        );

        $this->registerAutoTranslation(
            Gallery::class,
            [
                'title',
                'description',
            ]
        );

        $this->registerAutoTranslation(
            Article::class,
            [
                'title',
                'content',
            ]
        );
    }

    private function registerAutoTranslation(
        string $modelClass,
        array $fields
    ): void {
        $modelClass::saving(
            function (Model $model) use ($fields): void {
                if (
                    config(
                        'translation.driver',
                        'disabled'
                    ) === 'disabled'
                ) {
                    return;
                }

                if (
                    $model->exists
                    && ! $model->isDirty($fields)
                ) {
                    return;
                }

                $sourceFields = [];

                foreach ($fields as $field) {
                    $value = $model->getAttribute($field);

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

                if ($sourceFields === []) {
                    return;
                }

                $model->translations = app(
                    TranslationService::class
                )->translateFields(
                    $sourceFields
                );
            }
        );
    }
}