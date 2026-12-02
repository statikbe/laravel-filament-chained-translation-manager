<?php

namespace Statikbe\FilamentTranslationManager;

use Livewire\Livewire;
use Spatie\LaravelPackageTools\Package;
use Spatie\LaravelPackageTools\PackageServiceProvider;
use Statikbe\FilamentTranslationManager\Commands\SanitizeTranslationsCommand;
use Statikbe\FilamentTranslationManager\Http\Livewire\TranslationEditForm;
use Statikbe\FilamentTranslationManager\Pages\TranslationManagerPage;
use Statikbe\FilamentTranslationManager\Widgets\TranslationStatusWidget;
use Statikbe\LaravelChainedTranslator\ChainedTranslatorConfig;
use Statikbe\LaravelChainedTranslator\Sanitizing\TranslationHtmlSanitizer;

class FilamentTranslationManagerServiceProvider extends PackageServiceProvider
{
    public static string $name = 'filament-translation-manager';

    public function configurePackage(Package $package): void
    {
        $package
            ->name(static::$name)
            ->hasViews()
            ->hasTranslations()
            ->hasConfigFile()
            // @phpstan-ignore classConstant.deprecatedClass (the deprecated command stays available until it is removed)
            ->hasCommand(SanitizeTranslationsCommand::class);
    }

    public function packageRegistered(): void
    {
        // The Laravel Chained Translator binds the sanitizer, so the translation manager and its sanitize
        // command use the same allowed HTML.
        $this->app->extend(TranslationHtmlSanitizer::class, fn (TranslationHtmlSanitizer $sanitizer) => self::withDeprecatedConfig($sanitizer));
    }

    /**
     * Before v4.7, the allowed HTML was set in this package's config. A published config that still sets it, is used
     * instead of the config of the Laravel Chained Translator, per setting.
     */
    private static function withDeprecatedConfig(TranslationHtmlSanitizer $sanitizer): TranslationHtmlSanitizer
    {
        $config = config('filament-translation-manager.sanitize_html');
        $deprecatedKeys = ['allowed_elements', 'allowed_link_schemes', 'allow_relative_links'];

        if (! is_array($config) || array_intersect_key($config, array_flip($deprecatedKeys)) === []) {
            return $sanitizer;
        }

        $coreConfig = new ChainedTranslatorConfig;

        return new TranslationHtmlSanitizer(
            $config['allowed_elements'] ?? $coreConfig->getSanitizeAllowedElements(),
            $config['allowed_link_schemes'] ?? $coreConfig->getSanitizeAllowedLinkSchemes(),
            (bool) ($config['allow_relative_links'] ?? $coreConfig->shouldSanitizeAllowRelativeLinks()),
        );
    }

    public function packageBooted(): void
    {
        $this->mergeConfigFrom(__DIR__.'/../config/filament-translation-manager.php', 'filament-translation-manager');

        $supportedLocales = config('filament-translation-manager.locales', config('filament-translation-manager.supported_locales'));

        if (empty($supportedLocales)) {
            $supportedLocales = [
                config('app.locale'),
                config('app.fallback_locale'),
            ];
        }

        FilamentTranslationManager::setLocales($supportedLocales);

        Livewire::component('translation-manager-page', TranslationManagerPage::class);
        Livewire::component('translation-edit-form', TranslationEditForm::class);
        Livewire::component('translation-status', TranslationStatusWidget::class);
    }
}
