<?php

namespace App\Models\Ngo;

use Illuminate\Database\Eloquent\Model;

class NgoSetting extends Model
{
    protected $table = 'ngo_settings';
    protected $fillable = [
        'org_name', 'org_short_name', 'currency_symbol', 'currency_code',
        'timezone', 'financial_year_start', 'financial_year_end',
        'reg_number', 'address', 'phone', 'email', 'logo', 'favicon',
        'sms_api_key', 'sms_api_url', 'sms_sender_id', 'sms_enabled',
        'google_map_api_key', 'live_tracking_enabled',
        'auto_logout_minutes',
    ];

    public static function current(): self
    {
        return static::firstOrCreate([], ['currency_symbol' => '৳', 'currency_code' => 'BDT']);
    }

    public function logoUrl(): ?string
    {
        return $this->publicFileUrl($this->logo);
    }

    public function faviconUrl(): ?string
    {
        return $this->publicFileUrl($this->favicon);
    }

    private function publicFileUrl(?string $path): ?string
    {
        if (empty($path)) {
            return null;
        }

        $path = ltrim(str_replace('\\', '/', $path), '/');

        // New uploads live under public web assets
        if (str_starts_with($path, 'assets/')) {
            return '/'.$path;
        }

        // Older uploads on the public disk (storage/app/public/...)
        if (is_file(storage_path('app/public/'.$path))) {
            return '/storage/'.$path;
        }

        if (is_file(public_path($path))) {
            return '/'.$path;
        }

        return '/storage/'.$path;
    }
}
