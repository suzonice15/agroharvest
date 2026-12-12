@props(['field', 'value' => null])
@php
    $n = $field['name']; $t = $field['type']; $r = $field['rules'] ?? '';
    $req = is_string($r) && str_contains($r, 'required');
    $client = $req ? 'required' : '';
    $invalid = $errors->has($n) || $errors->has($n.'_file');
    if ($t === 'select') {
        $opts = \App\Support\Admin::options($field);
    }
@endphp
<div data-field>
    @if($t === 'checkbox')
        <label class="inline-flex cursor-pointer items-center gap-3 text-sm font-medium text-forest-900">
            <input type="checkbox" name="{{ $n }}" value="1" @checked($value) class="h-5 w-5 rounded border-sand-400 text-leaf-600 focus:ring-leaf-500">{{ $field['label'] }}
        </label>
    @else
        <label for="{{ $n }}" class="mb-1.5 block text-sm font-semibold text-forest-900">{{ $field['label'] }}@if($req)<span class="text-red-600"> *</span>@endif</label>
        @if($t === 'richtext')
            @php $html = trim((string) $value) === '' ? '' : \App\Support\Html::clean((string) $value); @endphp
            <div data-editor class="overflow-hidden rounded-lg border border-sand-400/70 bg-white focus-within:border-leaf-500 focus-within:ring-2 focus-within:ring-leaf-500/30">
                <div class="flex flex-wrap items-center gap-1 border-b border-mist-200 bg-mist-50 p-1.5" role="toolbar" aria-label="Text formatting">
                    @foreach([['bold', 'B', 'Bold', 'font-bold'], ['italic', 'I', 'Italic', 'italic'], ['h2', 'H2', 'Heading', 'text-xs font-bold'], ['h3', 'H3', 'Sub-heading', 'text-xs font-bold'], ['ul', '• List', 'Bulleted list', 'text-xs'], ['ol', '1. List', 'Numbered list', 'text-xs'], ['quote', '“ ”', 'Quote', ''], ['link', 'Link', 'Add link', 'text-xs underline'], ['clear', 'Clear', 'Remove formatting', 'text-xs']] as [$cmd, $lbl, $tip, $cls])
                        <button type="button" data-cmd="{{ $cmd }}" title="{{ $tip }}" aria-label="{{ $tip }}" class="min-w-9 cursor-pointer rounded-md px-2.5 py-1.5 text-sm text-forest-900 hover:bg-white hover:shadow-sm {{ $cls }}">{{ $lbl }}</button>
                    @endforeach
                </div>
                <div data-editor-area contenteditable="true" role="textbox" aria-multiline="true" aria-label="{{ $field['label'] }}" class="editor-area">{!! $html !!}</div>
                <textarea id="{{ $n }}" name="{{ $n }}" hidden data-rules="{{ $client }}">{{ $html }}</textarea>
            </div>
            <p class="mt-1.5 text-xs text-ink/55">Type like in a word processor. Select text, then use the buttons above for bold, headings, lists and links.</p>
        @elseif($t === 'textarea' || $t === 'lines')
            <textarea id="{{ $n }}" name="{{ $n }}" rows="{{ $field['rows'] ?? ($t === 'richtext' ? 14 : 5) }}" data-rules="{{ $client }}" class="field @if($t === 'richtext') font-mono text-[13px] @endif" aria-invalid="{{ $invalid ? 'true' : 'false' }}">{{ $value }}</textarea>
            @if($t === 'richtext')<p class="mt-1.5 text-xs text-ink/55">Write plain text — a blank line starts a new paragraph, and a line starting with <code>## </code> becomes a heading. Basic HTML (&lt;p&gt;, &lt;h2&gt;, &lt;ul&gt;, &lt;strong&gt;, &lt;a&gt;) also works.</p>@endif
        @elseif($t === 'select')
            @php $quick = ! empty($field['quick_add']) && auth()->user()->allows($field['quick_add'], 'create'); @endphp
            <div class="flex gap-2">
                <select id="{{ $n }}" name="{{ $n }}" data-rules="{{ $client }}" class="field" aria-invalid="{{ $invalid ? 'true' : 'false' }}">
                    <option value="">Select…</option>
                    @foreach($opts as $k => $label)<option value="{{ $k }}" @selected((string) $value === (string) $k)>{{ $label }}</option>@endforeach
                </select>
                @if($quick)
                    <button type="button" data-quick-add="{{ route('admin.resource.quick', $field['quick_add']) }}" data-quick-title="Add new {{ strtolower($field['label']) }}" title="Add a new {{ strtolower($field['label']) }}" aria-label="Add a new {{ strtolower($field['label']) }}" class="grid h-[46px] w-12 shrink-0 cursor-pointer place-items-center rounded-lg bg-forest-900 text-gold-400 transition hover:bg-forest-700"><x-admin.icon name="plus" class="h-5 w-5" /></button>
                @endif
            </div>
        @elseif($t === 'password')
            <input id="{{ $n }}" name="{{ $n }}" type="password" autocomplete="new-password" data-rules="{{ $value === '__new' ? 'required' : '' }}" class="field" aria-invalid="{{ $invalid ? 'true' : 'false' }}">
        @elseif($t === 'permissions')
            @php $menus = []; foreach (\App\Support\Admin::menus() as $mk0 => $m0) { $menus[$m0['group']][$mk0] = $m0; } $labels = ['view' => 'View', 'create' => 'Add', 'edit' => 'Edit', 'delete' => 'Delete']; @endphp
            <div class="overflow-x-auto rounded-xl ring-1 ring-mist-200">
                <table class="w-full min-w-[560px] text-left text-sm">
                    <thead class="bg-mist-50 text-xs uppercase tracking-wider text-ink/55"><tr><th class="px-4 py-2.5 font-semibold">Menu</th>@foreach($labels as $l)<th class="px-2 py-2.5 text-center font-semibold">{{ $l }}</th>@endforeach<th class="px-2 py-2.5 text-center font-semibold">All</th></tr></thead>
                    @foreach($menus as $group => $items)
                        <tbody>
                            <tr><td colspan="6" class="bg-forest-900 px-4 py-1.5 text-[11px] font-bold uppercase tracking-[0.18em] text-gold-400">{{ $group }}</td></tr>
                            @foreach($items as $mk => $m)
                                @php $have = (array) ($value[$mk] ?? []); @endphp
                                <tr data-perm-row class="border-t border-mist-200 hover:bg-mist-50/70">
                                    <td class="px-4 py-2 font-medium text-forest-900">{{ $m['label'] }}</td>
                                    @foreach($labels as $verb => $l)
                                        <td class="px-2 py-2 text-center">@if(in_array($verb, $m['verbs']))<input type="checkbox" data-verb="{{ $verb }}" name="{{ $n }}[{{ $mk }}][]" value="{{ $verb }}" @checked(in_array($verb, $have)) class="h-4 w-4 rounded border-sand-400 text-leaf-600 focus:ring-leaf-500" aria-label="{{ $l }} {{ $m['label'] }}">@else<span class="text-ink/20">—</span>@endif</td>
                                    @endforeach
                                    <td class="px-2 py-2 text-center"><input type="checkbox" data-perm-all class="h-4 w-4 rounded border-sand-400 text-forest-700 focus:ring-leaf-500" aria-label="All permissions for {{ $m['label'] }}"></td>
                                </tr>
                            @endforeach
                        </tbody>
                    @endforeach
                </table>
            </div>
        @elseif($t === 'image')
            @php $lib = \App\Support\Img::library(); @endphp
            <div class="grid gap-4 sm:grid-cols-[180px_1fr]" data-image-picker data-min="{{ ($field['min'][0] ?? 0).'x'.($field['min'][1] ?? 0) }}">
                <div class="aspect-[4/3] overflow-hidden rounded-lg bg-sand-100 ring-1 ring-sand-200"><img data-preview src="{{ $value ? \App\Support\Img::url($value, true) : '' }}" alt="Preview" class="h-full w-full object-cover @unless($value) hidden @endunless"></div>
                <div class="space-y-3">
                    @if(!empty($field['size']))
                        <div class="flex items-start gap-2 rounded-lg bg-gold-300/30 px-3 py-2 text-xs text-forest-900"><x-admin.icon name="image" class="mt-0.5 h-4 w-4 shrink-0 text-gold-500" /><span><strong>Recommended size: {{ $field['size'] }}</strong><br>JPG, PNG or WebP · max 8 MB · it is resized automatically.</span></div>
                        <p data-size-note class="hidden"></p>
                    @endif
                    <div>
                        <p class="mb-1 text-xs font-medium text-ink/60">Upload a new image</p>
                        <input type="file" id="{{ $n }}_file" name="{{ $n }}_file" accept="image/*" data-file class="field !p-2 text-sm">
                        @error($n.'_file')<p class="field-error">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <p class="mb-1 text-xs font-medium text-ink/60">…or choose from the image library</p>
                        <select id="{{ $n }}" name="{{ $n }}" data-select class="field">
                            <option value="" data-url="">— keep current / none —</option>
                            @foreach($lib as $k => $label)<option value="{{ $k }}" data-url="{{ \App\Support\Img::url($k, true) }}" @selected($value === $k)>{{ $label }}</option>@endforeach
                        </select>
                    </div>
                    @if(!empty($field['removable']) && $value)
                        <label class="inline-flex cursor-pointer items-center gap-2 text-sm text-red-700"><input type="checkbox" name="{{ $n }}_remove" value="1" class="h-4 w-4 rounded border-sand-400 text-red-600">Remove this image</label>
                    @endif
                </div>
            </div>
        @else
            <input id="{{ $n }}" name="{{ $n }}" type="{{ $t === 'number' ? 'number' : ($t === 'date' ? 'date' : 'text') }}" value="{{ $value }}" data-rules="{{ $client }}" class="field" aria-invalid="{{ $invalid ? 'true' : 'false' }}">
        @endif
        @if(!empty($field['help']))<p class="mt-1.5 text-xs text-ink/55">{{ $field['help'] }}</p>@endif
    @endif
    <p data-error class="field-error" @unless($errors->has($n)) hidden @endunless>{{ $errors->first($n) }}</p>
</div>
