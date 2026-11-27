<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'name', 'tagline', 'npsn', 'principal_name', 'principal_nip',
    'address', 'phone', 'email', 'website',
    'latitude', 'longitude', 'attendance_radius',
    'description', 'vision', 'mission', 'history',
    'logo', 'stamp', 'about_photo', 'founded_year', 'profile_badge',
    'hero_welcome', 'hero_tentang', 'hero_galeri', 'hero_ekskul',
    'primary_color',
])]
class SchoolSetting extends Model
{
    public function publicWebsite(): ?string
    {
        $value = $this->website;
        if (! $value) {
            return null;
        }

        $url = str_contains($value, '://') ? trim($value) : 'https://'.trim($value);
        $host = strtolower((string) parse_url($url, PHP_URL_HOST));
        if (! filter_var($url, FILTER_VALIDATE_URL) || ! in_array(parse_url($url, PHP_URL_SCHEME), ['http', 'https'], true)
            || ! str_contains($host, '.') || preg_match('/\.(test|local|localhost|invalid)$/', rtrim($host, '.'))
            || filter_var($host, FILTER_VALIDATE_IP) || parse_url($url, PHP_URL_USER) !== null) {
            return null;
        }

        return $url;
    }

    public static function current(): ?self
    {
        return static::first();
    }
}
