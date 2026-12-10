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
        $subscriber = Subscriber::withTrashed()->firstOrCreate(['email' => strtolower($data['newsletter_email'])]);
        if ($subscriber->trashed()) {
            $subscriber->restore();
        }

        return back()->with('newsletter_status', 'Thanks for subscribing!');
    }
}
