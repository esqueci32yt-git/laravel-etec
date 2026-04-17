<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    public function index()
    {
        return view('contact');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:20',
            'subject' => 'required|string|max:255',
            'message' => 'required|string|min:10',
        ]);

        // Enviar email
        try {
            Mail::send('emails.contact', $validated, function ($message) use ($validated) {
                $message->to('contato@eteczl.edu.br')
                        ->subject('Novo Contato: ' . $validated['subject'])
                        ->replyTo($validated['email']);
            });

            return redirect()->back()->with('success', 'Mensagem enviada com sucesso! Entraremos em contato em breve.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Erro ao enviar mensagem. Tente novamente.');
        }
    }
}
