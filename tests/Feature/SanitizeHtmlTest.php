<?php

use Livewire\Livewire;
use Statikbe\FilamentTranslationManager\Http\Livewire\TranslationEditForm;
use Statikbe\LaravelChainedTranslator\Sanitizing\TranslationHtmlSanitizer;

function saveTranslation(string $value, string $locale = 'nl'): mixed
{
    return Livewire::test(TranslationEditForm::class, [
        'group' => 'test',
        'translationKey' => 'hello',
        'translations' => ['en' => 'Hello', 'nl' => 'Hallo'],
        'locales' => ['en', 'nl'],
    ])
        ->set("translations.{$locale}", $value)
        ->call('save', $locale)
        ->assertOk();
}

it('strips script on save', function () {
    $this->actingAsTranslator();

    saveTranslation('KIK<script>alert(1)</script>')
        ->assertSet('translations.nl', 'KIK')
        ->assertSet('initialTranslations.nl', 'KIK');

    $contents = file_get_contents($this->customTranslationFile('nl', 'test'));

    expect($contents)->not->toContain('<script')
        ->and($contents)->not->toContain('alert(')
        ->and(require $this->customTranslationFile('nl', 'test'))->toBe(['hello' => 'KIK']);
});

it('strips event handlers and dangerous link schemes on save', function (string $value, string $forbidden) {
    $this->actingAsTranslator();

    saveTranslation($value);

    $stored = (require $this->customTranslationFile('nl', 'test'))['hello'];

    expect(strtolower($stored))->not->toContain($forbidden);
})->with([
    'event handler' => ['<img src=x onerror="x()">', 'onerror'],
    'javascript link' => ['<a href="javascript:x()">x</a>', 'javascript:'],
    'obfuscated javascript link' => ['<a href="  JaVaScRiPt:x()">x</a>', 'javascript:'],
    'data link' => ['<a href="data:text/html,<script>x()</script>">x</a>', 'data:'],
    'style attribute' => ['<span style="background:url(x)">x</span>', 'style'],
    'iframe' => ['<iframe src="https://evil.test"></iframe>', 'iframe'],
    'svg' => ['<svg onload="x()"></svg>', 'onload'],
]);

it('encodes a less-than sign before a placeholder, so the replacement cannot start a tag', function () {
    $this->actingAsTranslator();

    saveTranslation('Hi <:name> and </:tag>');

    $stored = (require $this->customTranslationFile('nl', 'test'))['hello'];

    expect($stored)->not->toContain('<:')
        ->not->toContain('</:')
        ->and(__('test.hello', ['name' => 'img src=x onerror=alert(1)'], 'nl'))->not->toContain('<img');
});

it('keeps the allowed markup and forces rel on links', function () {
    $this->actingAsTranslator();

    saveTranslation('<a href="https://statik.be">ok</a> <strong>b</strong> <a href="/privacy">privacy</a>');

    $stored = (require $this->customTranslationFile('nl', 'test'))['hello'];

    expect($stored)->toContain('href="https://statik.be"')
        ->toContain('href="/privacy"')
        ->toContain('rel="noopener noreferrer"')
        ->toContain('>ok</a>')
        ->toContain('<strong>b</strong>');
});

it('leaves plain text and placeholders intact', function (string $value) {
    $this->actingAsTranslator();

    saveTranslation($value);

    expect((require $this->customTranslationFile('nl', 'test'))['hello'])->toBe($value);
})->with([
    'placeholder' => 'Hallo :name',
    'special characters' => "Tom & Jerry's \"show\" @ 1+1=2 :count",
    'less than sign' => 'a < b > c',
]);

it('warns the user when HTML was removed', function () {
    $this->actingAsTranslator();

    saveTranslation('KIK<script>alert(1)</script>')
        ->assertDispatched(TranslationEditForm::EVENT_TRANSLATIONS_SAVED)
        ->assertNotified(trans('filament-translation-manager::messages.saved_translation_html_removed'));
});

it('does not warn the user when the sanitizer only normalized the HTML', function (string $value) {
    $this->actingAsTranslator();

    saveTranslation($value)
        ->assertNotified(trans('filament-translation-manager::messages.saved_translation'));
})->with([
    'plain text' => 'Hallo :name',
    'encoded characters' => "<b>it's @ 1=1 &amp; é</b>",
    'link without rel' => "<a href='https://statik.be' target=_blank>ok</a>",
    'link with another rel' => '<a href="/privacy" rel="opener">privacy</a>',
    'void and unclosed tags' => '<UL><li>a<br><li>b<br/></UL><b>c',
]);

it('stores the raw value when sanitizing is disabled', function () {
    $this->actingAsTranslator();
    config()->set('filament-translation-manager.sanitize_html.enabled', false);

    saveTranslation('KIK<script>alert(1)</script>');

    expect((require $this->customTranslationFile('nl', 'test'))['hello'])->toBe('KIK<script>alert(1)</script>');
});

it('does not warn when a sanitized translation is saved again', function () {
    $this->actingAsTranslator();

    $sanitized = app(TranslationHtmlSanitizer::class)->sanitize("<a href='https://statik.be'>it's</a> <:name");

    saveTranslation($sanitized)
        ->assertNotified(trans('filament-translation-manager::messages.saved_translation'));

    expect((require $this->customTranslationFile('nl', 'test'))['hello'])->toBe($sanitized);
});

it('sanitizes JSON translations on save', function () {
    $this->actingAsTranslator();
    file_put_contents($this->langPath.'/en.json', '{"Welcome": "Welcome"}');

    Livewire::test(TranslationEditForm::class, [
        'group' => 'json-file',
        'translationKey' => 'Welcome',
        'translations' => ['en' => null, 'nl' => null],
        'locales' => ['en', 'nl'],
    ])
        ->set('translations.en', '<b>Welcome</b><img src=x onerror=x()>')
        ->call('save', 'en')
        ->assertOk();

    expect(json_decode(file_get_contents($this->customLangPath.'/en.json'), true))->toBe(['Welcome' => '<b>Welcome</b>']);
});

it('uses the allowed HTML of the Laravel Chained Translator', function () {
    config()->set('laravel-chained-translator.sanitize_html.allowed_elements', ['strong' => []]);
    $this->actingAsTranslator();

    saveTranslation('<strong>a</strong><em>b</em>');

    expect((require $this->customTranslationFile('nl', 'test'))['hello'])->toBe('<strong>a</strong>');
});

it('still uses the allowed HTML of a config published before v4.7', function () {
    config()->set('filament-translation-manager.sanitize_html.allowed_elements', ['strong' => [], 'a' => ['href']]);
    config()->set('laravel-chained-translator.sanitize_html.allowed_link_schemes', ['mailto']);

    $sanitizer = app(TranslationHtmlSanitizer::class);

    expect($sanitizer->sanitize('<strong>a</strong><em>b</em>'))->toBe('<strong>a</strong>')
        // Settings that the published config does not set come from the Laravel Chained Translator.
        ->and($sanitizer->sanitize('<a href="https://statik.be">x</a>'))->toBe('<a rel="noopener noreferrer">x</a>');
});

it('sanitizes the stored translations with the allowed HTML of a config published before v4.7', function () {
    config()->set('filament-translation-manager.sanitize_html.allowed_elements', ['strong' => []]);
    $file = $this->customTranslationFile('nl', 'test');
    file_put_contents($file, "<?php return ['hello' => '<strong>a</strong><em>b</em>'];");

    $this->artisan('chainedtranslator:sanitize')->assertSuccessful();

    expect(require $file)->toBe(['hello' => '<strong>a</strong>']);
});

it('keeps the deprecated sanitize command as an alias', function () {
    $file = $this->customTranslationFile('nl', 'test');
    file_put_contents($file, "<?php return ['hello' => 'KIK<script>alert(1)</script>'];");

    $this->artisan('filament-translation-manager:sanitize')
        ->expectsOutputToContain('deprecated')
        ->expectsOutputToContain('[nl] test.hello')
        ->expectsOutputToContain('1 translation(s) sanitized.')
        ->assertSuccessful();

    expect(require $file)->toBe(['hello' => 'KIK']);
});

it('passes --dry-run to the sanitize command', function () {
    $file = $this->customTranslationFile('nl', 'test');
    $contents = "<?php return ['hello' => 'KIK<script>alert(1)</script>'];";
    file_put_contents($file, $contents);

    $this->artisan('filament-translation-manager:sanitize', ['--dry-run' => true])
        ->expectsOutputToContain('1 translation(s) would be sanitized.')
        ->assertSuccessful();

    expect(file_get_contents($file))->toBe($contents);
});
