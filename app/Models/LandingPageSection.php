<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LandingPageSection extends Model
{
    public const HOME_REGISTRATION = 'registration';

    public const HOME_VOTING = 'voting';

    public const HOME_RESULTS = 'results';

    public const HOME_MODES = [
        self::HOME_REGISTRATION,
        self::HOME_VOTING,
        self::HOME_RESULTS,
    ];

    protected $fillable = [
        'key',
        'title',
        'content',
        'image',
        'document_path',
        'video_url',
        'metadata',
        'order',
        'is_active',
    ];

    protected $casts = [
        'metadata' => 'array',
        'is_active' => 'boolean',
    ];

    public static function getByKey(string $key): ?self
    {
        return static::where('key', $key)->where('is_active', true)->first();
    }

    public static function homeMode(): string
    {
        $mode = static::getByKey('campaign')?->metadata['home_mode'] ?? self::HOME_REGISTRATION;

        return in_array($mode, self::HOME_MODES, true) ? $mode : self::HOME_REGISTRATION;
    }

    public static function isHomeMode(string $mode): bool
    {
        return static::homeMode() === $mode;
    }

    public static function logoUrl(): string
    {
        $image = static::getByKey('campaign')?->image ?? static::getByKey('logo')?->image ?? static::getByKey('hero')?->image;

        return $image ? asset('storage/'.$image) : static::lightLogoUrl();
    }

    /** Logo preta — fundo claro. */
    public static function lightLogoUrl(): string
    {
        return asset('img/LOGOMARCA-MELHORES-DO-ANO-2026-PRETO.png');
    }

    /** Logo branca — fundo escuro. */
    public static function darkLogoUrl(): string
    {
        return asset('img/logo-melhores-do-ano-branca.png');
    }

    public static function votingEndsAt(): ?\Illuminate\Support\Carbon
    {
        $campaign = static::getByKey('campaign');
        $date = $campaign ? ($campaign->metadata['end_date'] ?? null) : (static::getByKey('countdown')?->metadata['end_date'] ?? null);

        return $date ? \Illuminate\Support\Carbon::parse($date) : null;
    }

    public static function regulationUrl(): ?string
    {
        $path = static::getByKey('campaign')?->document_path ?? static::getByKey('regulation')?->document_path;
        if ($path) {
            return asset('storage/'.$path);
        }

        $footerUrl = static::getByKey('footer')?->metadata['regulation_url'] ?? null;

        return is_string($footerUrl) && $footerUrl !== '' ? $footerUrl : null;
    }

    public static function campaignYear(): int
    {
        return (int) (static::getByKey('campaign')?->metadata['year'] ?? now()->year);
    }

    public static function campaignOption(string $key, bool $default = true): bool
    {
        return (bool) (static::getByKey('campaign')?->metadata[$key] ?? $default);
    }

    public static function companyRegistrationEndsAt(): \Illuminate\Support\Carbon
    {
        $date = static::getByKey('campaign')?->metadata['company_registration_ends_at'] ?? null;

        return $date
            ? \Illuminate\Support\Carbon::parse($date)
            : \Illuminate\Support\Carbon::parse('2026-12-31 23:59:00');
    }

    public static function isCompanyRegistrationOpen(): bool
    {
        if (! static::campaignOption('company_registration_enabled')) {
            return false;
        }

        return now()->lte(static::companyRegistrationEndsAt());
    }
}
