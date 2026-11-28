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

        $isId = app()->getLocale() === 'id';

        if ($isId) {
            $customMsg = "Halo ANNETA Technologies,\n\n"
                ."Nama: {$validated['name']}\n"
                .(! empty($validated['company']) ? "Perusahaan: {$validated['company']}\n" : '')
                .(! empty($validated['service']) ? "Solusi Diminati: {$validated['service']}\n" : '')
                .(! empty($validated['budget']) ? "Target Waktu: {$validated['budget']}\n" : '')
                ."No. WhatsApp: {$validated['whatsapp']}\n"
                ."Catatan Kebutuhan: {$validated['message']}";

            $successMsg = 'Terima kasih! Permintaan konsultasi proyek Anda telah diterima. Tim teknis kami akan segera menghubungi Anda.';
        } else {
            $customMsg = "Hello ANNETA Technologies,\n\n"
                ."Name: {$validated['name']}\n"
                .(! empty($validated['company']) ? "Company: {$validated['company']}\n" : '')
                .(! empty($validated['service']) ? "Interested In: {$validated['service']}\n" : '')
                .(! empty($validated['budget']) ? "Estimated Timeline: {$validated['budget']}\n" : '')
                ."Phone: {$validated['whatsapp']}\n"
                ."Project Notes: {$validated['message']}";

            $successMsg = 'Thank you! Your project inquiry has been received. Our technical team will get back to you shortly.';
        }

        $directWaUrl = Anneta::whatsappUrl($customMsg);

        return redirect()->to(url()->previous().'#contact')->with([
            'inquiry_success' => $successMsg,
            'inquiry_whatsapp_url' => $directWaUrl,
        ]);
    }
}
