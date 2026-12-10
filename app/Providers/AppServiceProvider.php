<?php

namespace App\Providers;

use App\Models\Option;
use App\Models\Setting;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // t(), th(), trich() page-text helpers. Loaded here too so the site works even if
        // `composer dump-autoload` was not run on the server after uploading.
        require_once app_path('Support/helpers.php');
    }

    public function boot(): void
    {
        $this->applySiteSettings();
        $this->applyDropdownOptions();
    }

    /** Dropdown choices managed in the admin (story categories …) replace the defaults in config. */
    private function applyDropdownOptions(): void
    {
        try {
            $options = Cache::rememberForever('site_options', fn () => Schema::hasTable('options')
                ? Option::where('is_active', true)->orderBy('sort')->orderBy('id')->get(['group', 'key', 'label'])
                    ->groupBy('group')->map(fn ($g) => $g->pluck('label', 'key')->all())->all()
                : []);
        } catch (\Throwable) {
            return;
        }

        foreach (Option::GROUPS as $group => [$configKey]) {
            if (! empty($options[$group])) {
                config(["agroharvest.{$configKey}" => $options[$group]]);
            }
        }
    }

    /** Settings saved in the admin panel override config/agroharvest.php. */
    private function applySiteSettings(): void
    {
        try {
            $settings = Cache::rememberForever('site_settings', fn () => Schema::hasTable('settings')
                ? Setting::pluck('value', 'key')->all()
                : []);
        } catch (\Throwable) {
            return;
        }

        foreach ($settings as $key => $value) {
            if ($value !== null && $value !== '') {
                config(["agroharvest.{$key}" => $value]);
            }
        }
    }
}
