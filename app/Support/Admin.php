<?php

namespace App\Support;

use App\Models\Role;
use Illuminate\Support\Str;

/** Small helpers shared by the admin controllers and views. */
class Admin
{
    /** Permission verb for a resource screen. */
    public static function verb(string $action): string
    {
        return match ($action) {
            'index', 'show', 'export' => 'view',
            'create', 'store' => 'create',
            'edit', 'update' => 'edit',
            default => 'delete', // delete, restore
        };
    }

    /** Dropdown choices for a select field: inline array, "config:path" or "model:roles". */
    public static function options(array $field): array
    {
        $o = $field['options'] ?? [];
        if (is_array($o)) {
            return $o;
        }
        if (str_starts_with($o, 'config:')) {
            return config(Str::after($o, 'config:'), []);
        }
        if ($o === 'model:roles') {
            return Role::orderBy('name')->pluck('name', 'id')->all();
        }

        return [];
    }

    /** Every menu that can be switched on for a role: [key => [label, group, verbs[]]]. */
    public static function menus(): array
    {
        $res = config('admin.resources');
        $out = [];
        foreach (config('admin.groups') as $group => $keys) {
            foreach ($keys as $k) {
                $a = $res[$k]['actions'];
                $verbs = ['view'];
                foreach (['create', 'edit', 'delete'] as $v) {
                    if (in_array($v, $a, true)) {
                        $verbs[] = $v;
                    }
                }
                $out[$k] = ['label' => $res[$k]['label'], 'group' => $group, 'verbs' => $verbs];
            }
        }
        $out['settings'] = ['label' => 'Site settings', 'group' => 'Site', 'verbs' => ['view', 'edit']];
        $out['content'] = ['label' => 'Page content', 'group' => 'Site', 'verbs' => ['view', 'edit']];
        $out['inode'] = ['label' => 'Inode Manager', 'group' => 'Site', 'verbs' => ['view', 'edit', 'delete']];
        $out['visitors'] = ['label' => 'Visitors report', 'group' => 'Site', 'verbs' => ['view']];

        return $out;
    }

    /** Keep only known menu/verb pairs from submitted form data. */
    public static function cleanPermissions(mixed $input): array
    {
        $clean = [];
        foreach (self::menus() as $key => $m) {
            $picked = array_values(array_intersect((array) ($input[$key] ?? []), $m['verbs']));
            if ($picked) {
                // having create/edit/delete without view makes no sense
                $clean[$key] = array_values(array_unique(array_merge(['view'], $picked)));
            }
        }

        return $clean;
    }
}
