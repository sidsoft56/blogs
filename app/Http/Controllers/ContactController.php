<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreContactMessageRequest;
use App\Models\ContactMessage;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ContactController extends Controller
{
    public function show(): View
    {
        return view('contact.show');
    }

    public function store(StoreContactMessageRequest $request): RedirectResponse
    {
        if (filled($request->input('website'))) {
            return back()->with('success', __('ui.flash.contact_success'));
        }

        $validated = $request->validated();
        unset($validated['website']);

        ContactMessage::create($validated);

        return back()->with('success', __('ui.flash.contact_success'));
    }
}
