<?php

namespace App\Http\Controllers;

use App\Support\Anneta;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    /**
     * Handle incoming project inquiry submission from landing page.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'company' => ['nullable', 'string', 'max:100'],
            'whatsapp' => ['required', 'string', 'max:30'],
            'service' => ['nullable', 'string', 'max:100'],
            'budget' => ['nullable', 'string', 'max:100'],
            'message' => ['required', 'string', 'max:2000'],
        ]);

        $customMsg = "Hello ANNETA Technologies,\n\n"
            ."Name: {$validated['name']}\n"
            .(! empty($validated['company']) ? "Company: {$validated['company']}\n" : '')
            .(! empty($validated['service']) ? "Interested In: {$validated['service']}\n" : '')
            .(! empty($validated['budget']) ? "Estimated Budget: {$validated['budget']}\n" : '')
            ."Phone: {$validated['whatsapp']}\n"
            ."Project Notes: {$validated['message']}";

        $directWaUrl = Anneta::whatsappUrl($customMsg);

        return redirect()->to(url()->previous().'#contact')->with([
            'inquiry_success' => 'Thank you! Your project inquiry has been received. Our technical team will get back to you shortly.',
            'inquiry_whatsapp_url' => $directWaUrl,
        ]);
    }
}
