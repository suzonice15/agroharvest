<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function show(): View
    {
        return view('pages.contact');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:80'],
            'email' => ['required', 'email', 'max:120'],
            'phone' => ['nullable', 'string', 'max:30', 'regex:/^[+\d][\d\s()-]{6,}$/'],
            'subject' => ['nullable', 'string', 'max:120'],
            'message' => ['required', 'string', 'min:10', 'max:3000'],
        ]);

        ContactMessage::create(array_merge($data, ['subject' => $data['subject'] ?? 'Website enquiry', 'ip_address' => $request->ip()]));

        return redirect()->to(route('contact').'#contact-form')->with('status', 'Thank you — your message has been sent. We will be in touch soon.');
    }
}
