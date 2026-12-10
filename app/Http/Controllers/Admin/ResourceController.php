<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\JobApplication;
use App\Models\User;
use App\Support\Admin;
use App\Support\Img;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\StreamedResponse;

/** One controller powers every admin CRUD screen, driven by config/admin.php. */
class ResourceController extends Controller
{
    /** @var string[] old pictures to clean up once the record is saved */
    private array $replacedImages = [];

    private function def(string $key): array
    {
        $def = config("admin.resources.{$key}");
        abort_unless($def, 404);

        return $def + ['key' => $key];
    }

    private function can(array $def, string $action): void
    {
        abort_unless(in_array($action, $def['actions'], true), 404);
        abort_unless(auth()->user()->allows($def['key'], Admin::verb($action)), 403, 'You do not have permission to do this. Ask an administrator to update your role.');
    }

    private function query(array $def)
    {
        $q = $def['model']::query();
        if (isset($def['group'])) {
            $q->where('group', $def['group']);
        }
        if (isset($def['with'])) {
            $q->with($def['with']);
        }

        return $q;
    }

    private function find(array $def, $id): Model
    {
        return $this->query($def)->findOrFail($id);
    }

    public function index(Request $request, string $resource)
    {
        $def = $this->def($resource);
        $this->can($def, 'index');
        $q = $this->query($def);
        $trash = $request->boolean('trash') && in_array('delete', $def['actions'], true) && auth()->user()->allows($def['key'], 'delete');
        if ($trash) {
            $q->onlyTrashed()->with('deletedBy');
        }

        if ($term = trim((string) $request->query('q'))) {
            $q->where(function ($w) use ($def, $term) {
                foreach ($def['search'] ?? [] as $col) {
                    $w->orWhere($col, 'like', "%{$term}%");
                }
            });
        }
        [$col, $dir] = $trash ? ['deleted_at', 'desc'] : $def['order'];
        $items = $q->orderBy($col, $dir)->orderByDesc('id')->paginate(12)->withQueryString();
        $trashCount = in_array('delete', $def['actions'], true) ? $this->query($def)->onlyTrashed()->count() : 0;

        return view('admin.resource.index', compact('def', 'items', 'trash', 'trashCount'));
    }

    public function create(string $resource)
    {
        $def = $this->def($resource);
        $this->can($def, 'create');

        return view('admin.resource.form', ['def' => $def, 'item' => null, 'values' => $this->defaults($def)]);
    }

    public function store(Request $request, string $resource): RedirectResponse
    {
        $def = $this->def($resource);
        $this->can($def, 'create');
        $model = new $def['model'];
        $this->save($request, $def, $model);

        return redirect()->route('admin.resource.index', $resource)->with('status', "{$def['singular']} created.");
    }

    public function edit(string $resource, $id)
    {
        $def = $this->def($resource);
        $this->can($def, 'edit');
        $item = $this->find($def, $id);
        $values = [];
        foreach ($def['fields'] as $f) {
            $v = $item->{$f['name']};
            $values[$f['name']] = match ($f['type']) {
                'lines' => implode("\n", (array) $v),
                'password' => null,
                'date' => $v?->format('Y-m-d'),
                default => $v,
            };
        }

        return view('admin.resource.form', compact('def', 'item', 'values'));
    }

    public function update(Request $request, string $resource, $id): RedirectResponse
    {
        $def = $this->def($resource);
        $this->can($def, 'edit');
        $this->save($request, $def, $this->find($def, $id));

        return redirect()->route('admin.resource.index', $resource)->with('status', "{$def['singular']} updated.");
    }

    public function show(string $resource, $id)
    {
        $def = $this->def($resource);
        $this->can($def, 'show');
        $item = $this->find($def, $id);
        if (array_key_exists('read_at', $item->getAttributes()) && ! $item->read_at) {
            $item->forceFill(['read_at' => now()])->save();
        }

        return view('admin.resource.show', compact('def', 'item'));
    }

    public function destroy(string $resource, $id): RedirectResponse
    {
        $def = $this->def($resource);
        $this->can($def, 'delete');
        $item = $this->find($def, $id);
        if (method_exists($item, 'deletionBlocker') && ($why = $item->deletionBlocker())) {
            return back()->with('error', $why);
        }
        // Soft delete: the row stays in the table with deleted_at + deleted_by, files are kept so it can be restored.
        $item->delete();

        return redirect()->route('admin.resource.index', $resource)->with('status', "{$def['singular']} moved to trash. You can restore it from the Trash tab.");
    }

    /** "+" button next to a dropdown: add a new choice without leaving the form. */
    public function quick(Request $request, string $resource)
    {
        $def = $this->def($resource);
        abort_unless($def['model'] === \App\Models\Option::class, 404);
        $this->can($def, 'create');
        $label = trim($request->validate(['label' => ['required', 'string', 'max:80']])['label']);

        $exists = \App\Models\Option::where('group', $def['group'])->whereRaw('LOWER(label) = ?', [mb_strtolower($label)])->exists();
        if ($exists) {
            throw \Illuminate\Validation\ValidationException::withMessages(['label' => "\"{$label}\" already exists in this list."]);
        }
        $option = new \App\Models\Option;
        $option->forceFill(['group' => $def['group'], 'label' => $label, 'sort' => (int) \App\Models\Option::where('group', $def['group'])->max('sort') + 1, 'is_active' => true]);
        $option->forceFill($option->adminDefaults(['label' => $label]))->save();

        return response()->json(['key' => $option->key, 'label' => $option->label]);
    }

    public function restore(string $resource, $id): RedirectResponse
    {
        $def = $this->def($resource);
        $this->can($def, 'delete');
        $this->query($def)->onlyTrashed()->findOrFail($id)->restore();

        return redirect()->route('admin.resource.index', $resource)->with('status', "{$def['singular']} restored.");
    }

    public function resume($id): StreamedResponse
    {
        $app = JobApplication::findOrFail($id);
        abort_unless($app->resume_path && Storage::exists($app->resume_path), 404);

        return Storage::download($app->resume_path, Str::slug($app->name).'-resume.'.pathinfo($app->resume_path, PATHINFO_EXTENSION));
    }

    public function export(string $resource): StreamedResponse
    {
        $def = $this->def($resource);
        abort_unless($def['export'] ?? false, 404);

        return response()->streamDownload(function () use ($def) {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['email', 'subscribed_at']);
            $def['model']::orderBy('id')->each(fn ($s) => fputcsv($out, [$s->email, $s->created_at]));
            fclose($out);
        }, $resource.'-'.date('Y-m-d').'.csv');
    }

    // ---------------------------------------------------------------------

    private function defaults(array $def): array
    {
        $v = [];
        foreach ($def['fields'] as $f) {
            $d = $f['default'] ?? null;
            $v[$f['name']] = $d === 'today' ? now()->format('Y-m-d') : $d;
        }

        return $v;
    }

    private function save(Request $request, array $def, Model $model): void
    {
        $rules = [];
        foreach ($def['fields'] as $f) {
            if ($f['type'] === 'image') {
                $rules[$f['name']] = ['nullable', 'string', 'max:120'];
                $rules[$f['name'].'_file'] = ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:8192'];
            } elseif ($f['type'] === 'checkbox') {
                $rules[$f['name']] = ['nullable'];
            } elseif ($f['type'] === 'select') {
                $rules[$f['name']] = ['required', 'in:'.implode(',', array_keys(Admin::options($f)))];
            } elseif ($f['type'] === 'password') {
                $rules[$f['name']] = ($model->exists ? 'nullable|' : 'required|').$f['rules'];
            } elseif ($f['type'] === 'permissions') {
                $rules[$f['name']] = ['nullable', 'array'];
            } else {
                $rules[$f['name']] = str_replace('{id}', (string) ($model->id ?? 'NULL'), $f['rules'] ?? 'nullable');
            }
        }
        $validated = $request->validate($rules);
        $this->guardOwnAccount($request, $model);

        $data = [];
        foreach ($def['fields'] as $f) {
            $n = $f['name'];
            $data[$n] = match ($f['type']) {
                'checkbox' => $request->boolean($n),
                'lines' => collect(preg_split('/\r\n|\r|\n/', (string) ($validated[$n] ?? '')))->map('trim')->filter()->values()->all(),
                'richtext' => $this->cleanHtml((string) $validated[$n]),
                'number' => (int) ($validated[$n] ?? 0),
                'password' => $validated[$n] ?? null,
                'permissions' => Admin::cleanPermissions($request->input($n)),
                'image' => $this->resolveImage($request, $f, $model),
                default => $validated[$n] ?? null,
            };
        }
        if (isset($def['group'])) {
            $data['group'] = $def['group'];
        }
        if (array_key_exists('password', $data) && ! $data['password']) {
            unset($data['password']); // empty = keep the current one
        }
        // URL slug is never typed by hand: created once from the title/name (my-title, my-title-1 …)
        // and then kept, so links already shared or indexed keep working after edits.
        if (isset($def['slug_from']) && ! $model->exists) {
            $data['slug'] = $this->uniqueSlug($def['model'], (string) ($data[$def['slug_from']] ?? ''), $model);
        }
        if (isset($data['suffix']) === false && array_key_exists('suffix', $data)) {
            $data['suffix'] = '';
        }

        if (! $model->exists && method_exists($model, 'adminDefaults')) {
            $model->forceFill($data);
            $data += $model->adminDefaults($data);
        }

        $model->forceFill($data)->save();
        foreach (array_splice($this->replacedImages, 0) as $old) {
            Img::deleteIfUnused($old);
        }
    }

    /** Stop administrators from locking themselves out. */
    private function guardOwnAccount(Request $request, Model $model): void
    {
        if ($model instanceof User && $model->exists && $model->id === auth()->id()) {
            $roleOk = (int) $request->input('role_id') === (int) $model->role_id || ! $model->isAdmin();
            if (! $roleOk || ! $request->boolean('is_active')) {
                throw \Illuminate\Validation\ValidationException::withMessages(['role_id' => 'You cannot remove your own administrator role or switch off your own login.']);
            }
        }
    }

    private function resolveImage(Request $request, array $f, Model $model): string
    {
        $n = $f['name'];
        $old = $model->exists ? $model->{$n} : null;

        if ($file = $request->file($n.'_file')) {
            $new = Img::store($file);
        } else {
            $new = $request->input($n) ?: $old;
            abort_unless($new, 422, 'Please choose or upload an image.');
        }
        // a chosen picture must come from the library (blocks made-up paths); unchanged values stay allowed
        abort_unless($new === $old || array_key_exists($new, Img::library()), 422, 'That image is not available. Please upload it or choose from the library.');
        if ($old && $old !== $new) {
            $this->replacedImages[] = $old; // removed after saving, and only if no other record uses it
        }

        return $new;
    }

    private function cleanHtml(string $text): string
    {
        return \App\Support\Html::clean($text);
    }

    private function uniqueSlug(string $modelClass, string $base, Model $current): string
    {
        $slug = Str::slug($base) ?: 'item-'.Str::lower(Str::random(6)); // e.g. titles with no latin letters
        $candidate = $slug;
        $i = 1; // same slug already used => my-title-1, my-title-2 …
        while ($modelClass::withTrashed()->where('slug', $candidate)->when($current->exists, fn ($q) => $q->where('id', '!=', $current->id))->exists()) {
            $candidate = $slug.'-'.$i++;
        }

        return $candidate;
    }
}
