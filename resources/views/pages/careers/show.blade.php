@extends('layouts.app')
@section('title', $job->title.' — Careers')
@section('description', $job->summary)
@section('og_image', 'field-workers')
@if(! $job->is_open)@section('robots', 'noindex, follow')@endif
@push('schema')
<x-seo.jsonld :data="\App\Support\Seo::job($job)" />
<x-seo.jsonld :data="\App\Support\Seo::breadcrumbs(['Home' => route('home'), 'Careers' => route('careers.index'), $job->title => url()->current()])" />
@endpush

@section('content')
<section class="bg-sand-50 pb-16 pt-32 sm:pt-40">
    <div class="container-x">
        <nav aria-label="Breadcrumb" class="mb-8 text-sm text-ink/60"><a href="{{ route('careers.index') }}#openings" class="hover:text-leaf-600">← All openings</a></nav>
        <p class="eyebrow rise">{{ $job->department }}</p>
        <h1 class="display-lg rise max-w-4xl text-forest-900" style="--d:150ms">{{ $job->title }}</h1>
        <p class="rise mt-5 text-ink/65" style="--d:300ms">{{ $job->location }} · {{ $job->type }} · Posted {{ $job->posted_at->format('M j, Y') }}</p>
    </div>
</section>
<section class="section">
    <div class="container-x grid gap-14 lg:grid-cols-12">
        <div class="prose-ah lg:col-span-7">
            <p class="!text-2xl !font-semibold text-forest-900 font-display">{{ $job->summary }}</p>
            <h2>Responsibilities</h2>
            <ul class="mb-8 list-disc space-y-2 pl-5 text-lg text-ink/80">@foreach($job->responsibilities as $r)<li>{{ $r }}</li>@endforeach</ul>
            <h2>Requirements</h2>
            <ul class="list-disc space-y-2 pl-5 text-lg text-ink/80">@foreach($job->requirements as $r)<li>{{ $r }}</li>@endforeach</ul>
        </div>
        <aside id="apply" class="lg:col-span-5">
            <div class="rounded-2xl bg-sand-50 p-6 ring-1 ring-sand-200 sm:p-8 lg:sticky lg:top-28">
                <h2 class="text-3xl text-forest-900">Apply Now</h2>
                @if(session('status'))
                    <p role="status" class="mt-5 rounded-lg bg-leaf-100 p-4 text-forest-800">{{ session('status') }}</p>
                @else
                    <form method="POST" action="{{ route('careers.apply', $job) }}" enctype="multipart/form-data" data-validate novalidate class="mt-6 space-y-5">
                        @csrf
                        <x-field name="name" label="Full name" rules="required|min:2" autocomplete="name" />
                        <x-field name="email" label="Email" type="email" rules="required|email" autocomplete="email" />
                        <x-field name="phone" label="Phone" type="tel" rules="phone" autocomplete="tel" />
                        <div data-field>
                            <label for="resume" class="mb-1.5 block text-sm font-medium text-forest-900">Résumé (PDF/DOC, max 4 MB)</label>
                            <input id="resume" name="resume" type="file" accept=".pdf,.doc,.docx" class="field !p-2 text-sm">
                            <p data-error class="field-error" @unless($errors->has('resume')) hidden @endunless>{{ $errors->first('resume') }}</p>
                        </div>
                        <x-field name="cover_letter" label="Cover letter" textarea :rows="5" rules="required|min:20" />
                        <button type="submit" class="btn btn-dark w-full">Submit Application</button>
                    </form>
                @endif
            </div>
        </aside>
    </div>
</section>
@endsection
