<?php

namespace Statikbe\FilamentTranslationManager\Commands;

use Illuminate\Console\Command;

/**
 * Runs `chainedtranslator:sanitize` of the Laravel Chained Translator, which now sanitizes the custom translations.
 *
 * @deprecated since v4.7: use `php artisan chainedtranslator:sanitize` instead.
 */
class SanitizeTranslationsCommand extends Command
{
    protected $signature = 'filament-translation-manager:sanitize
                            {--dry-run : Only list the translations that would change, without saving them}';

    protected $description = 'Deprecated: use chainedtranslator:sanitize';

    public function handle(): int
    {
        $this->components->warn('filament-translation-manager:sanitize is deprecated. Use chainedtranslator:sanitize instead.');

        return $this->call('chainedtranslator:sanitize', ['--dry-run' => (bool) $this->option('dry-run')]);
    }
}
