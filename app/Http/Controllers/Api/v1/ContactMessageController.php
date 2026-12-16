<?php

namespace App\Http\Controllers\Api\v1;

use App\Http\Controllers\Controller;
use App\Mail\SendContact;
use App\Models\ContactMessage;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Throwable;

class ContactMessageController extends Controller
{
    public function store(Request $request): JsonResponse
    {
        // Campo trampa, oculto en el formulario: si viene completo es un bot.
        // Se responde igual que siempre para que no lo note.
        if ($request->filled('url')) {
            return response()->json(['message' => 'created'], 201);
        }

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'message' => ['required', 'string', 'max:5000'],
        ]);

        $contactMessage = ContactMessage::create($data);

        // El mensaje ya quedó guardado: si falla el mail se registra en el log,
        // pero no se le muestra un error al visitante para que no lo reenvíe.
        try {
            Mail::to(config('mail.contact_to'))->send(new SendContact($contactMessage));
        } catch (Throwable $e) {
            report($e);
        }

        return response()->json(['message' => 'created'], 201);
    }
}
