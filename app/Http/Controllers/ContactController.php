<?php

namespace App\Http\Controllers;

use App\Mail\ContactMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail; // opzionale

class ContactController extends Controller
{
    public function send(Request $request)
    {
        // Validazione dei dati
        $request->validate([
            'name' => 'required|string|max:255',
            'surname' => 'required|string|max:255',
            'email' => 'required|email',
            'message' => 'required|string',
        ]);

        // Se vuoi, puoi inviare direttamente una mail
         Mail::to('dariomiceli01@gmail.com')->send(new ContactMail($request->all()));

        // Risposta JSON
        return response()->json([
            'message' => 'Messaggio inviato con successo!'
        ]);
    }
}
