<?php

namespace App\Http\Controllers;

use App\Models\Subscriber;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class NewsletterController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validateWithBag('newsletter', ['newsletter_email' => ['required', 'email', 'max:120']]);
        Subscriber::firstOrCreate(['email' => strtolower($data['newsletter_email'])]);

        return back()->with('newsletter_status', 'Thanks for subscribing!');
    }
}
