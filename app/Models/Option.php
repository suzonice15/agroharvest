<?php

namespace App\Models;

use App\Models\Concerns\Trackable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/** Admin-editable dropdown choices (story / news / product categories). */
class Option extends Model
{
    use Trackable;

    protected $guarded = [];

    /** group => [config key overridden on the site, table, column that stores the key] */
    public const GROUPS = [
        'story_category' => ['story_categories', 'stories', 'category'],
        'news_category' => ['news_categories', 'news_articles', 'category'],
        'product_category' => ['product_categories', 'products', 'category'],
    ];

    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }

    protected static function booted(): void
    {
        $flush = fn () => Cache::forget('site_options');
        static::saved($flush);
        static::deleted($flush);
        static::restored($flush);
    }

    public function adminDefaults(array $data): array
    {
        $base = Str::slug($data['label']) ?: 'option';
        $c = $base;
        for ($i = 2; static::withTrashed()->where('group', $this->group)->where('key', $c)->exists(); $i++) {
            $c = $base.'-'.$i;
        }

        return ['key' => $c];
    }

    public function deletionBlocker(): ?string
    {
        [, $table, $col] = self::GROUPS[$this->group];
        $n = DB::table($table)->whereNull('deleted_at')->where($col, $this->key)->count();

        return $n ? "{$n} record(s) still use \"{$this->label}\". Change them first, or just switch this option off instead of deleting." : null;
    }
}
