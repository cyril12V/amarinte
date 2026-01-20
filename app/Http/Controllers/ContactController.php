<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class ContactController extends Controller
{
    public function submit(Request $request)
    {
        Log::info('Début du traitement du formulaire de contact', ['data' => $request->all()]);

        // --- 1. Validation des données ---
        try {
            $validated = $request->validate([
                'nom' => 'required|string|max:255',
                'prenom' => 'required|string|max:255',
                'fonction' => 'required|string|max:255',
                'entreprise' => 'required|string|max:255',
                'email' => 'required|email',
                'message' => 'required|string',
                'not_robot' => 'accepted',
            ]);
            Log::info('Validation réussie', ['validated' => $validated]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Erreurs de validation',
                    'errors' => $e->errors()
                ], 422);
            }
            throw $e;
        }

        // --- 2. Sauvegarde en base ---
        try {
            $contact = Contact::create([
                'prenom' => $validated['prenom'],
                'nom' => $validated['nom'],
                'fonction' => $validated['fonction'],
                'entreprise' => $validated['entreprise'],
                'email' => $validated['email'],
                'message' => $validated['message'],
            ]);
            Log::info('Contact sauvegardé en base de données', ['contact_id' => $contact->id]);
        } catch (\Exception $e) {
            Log::error('Erreur lors de la sauvegarde du contact en base de données', ['exception' => $e->getMessage()]);
            // On continue même si la sauvegarde échoue
        }

        // --- 3. Envoi des emails ---
// --- 3. Envoi des emails ---
$toEmail = config('mail.to.address');
$toName  = config('mail.to.name');

        try {
            // Envoi à Amarinte
            Mail::send('emails.contact', [
                'nom' => $validated['nom'],
                'prenom' => $validated['prenom'],
                'fonction' => $validated['fonction'],
                'entreprise' => $validated['entreprise'],
                'email' => $validated['email'],
                'messageContent' => $validated['message'],
            ], function ($message) use ($validated, $toEmail, $toName) {
                $message->to($toEmail, $toName)
                    ->from(config('mail.from.address'), config('mail.from.name'))
                    ->replyTo($validated['email'], $validated['prenom'].' '.$validated['nom'])
                    ->subject('✉️ Nouveau message de contact - AMARINTE');
            });

            // Envoi de confirmation à l'utilisateur
            Mail::send('emails.contact-confirmation', [
                'nom' => $validated['nom'],
                'prenom' => $validated['prenom'],
                'fonction' => $validated['fonction'],
                'entreprise' => $validated['entreprise'],
                'email' => $validated['email'],
                'messageContent' => $validated['message'],
            ], function ($message) use ($validated) {
                $message->to($validated['email'], $validated['prenom'].' '.$validated['nom'])
                    ->from(config('mail.from.address'), config('mail.from.name'))
                    ->subject('✅ Confirmation - Votre message a été reçu - AMARINTE');
            });

            Log::info('Emails envoyés avec succès');
        } catch (\Exception $e) {
            Log::error('Erreur lors de l\'envoi de l\'email de contact', ['exception' => $e->getMessage()]);

            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => "Erreur lors de l'envoi de l'email : " . $e->getMessage(),
                    'errors'  => ['email' => "Erreur lors de l'envoi de l'email : " . $e->getMessage()]
                ], 500);
            }

            return back()->withErrors(['email' => "Erreur lors de l'envoi de l'email : " . $e->getMessage()]);
        }

        // --- 4. Réponse ---
        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Votre message a bien été envoyé ! Nous vous répondrons dans les plus brefs délais.'
            ]);
        }

        return back()->with('success', 'Votre message a bien été envoyé !');
    }
}
