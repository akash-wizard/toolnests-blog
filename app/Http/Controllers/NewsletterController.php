<?php

namespace App\Http\Controllers;

use App\Models\NewsletterSubscriber;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class NewsletterController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'email', 'max:190'],
        ]);

        NewsletterSubscriber::query()->firstOrCreate(
            ['email' => strtolower($validated['email'])],
            ['source' => 'journal']
        );

        return back()->with('newsletter', 'You are on the list. We will write when there is something worth reading.');
    }
}
