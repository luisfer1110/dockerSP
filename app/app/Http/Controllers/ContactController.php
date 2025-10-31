<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;

class ContactController extends Controller
{
    /**
     * Procesa el formulario de contacto.
     */
    public function submit(Request $request)
    {
        $data = $request->validate([
            'nombre' => ['required', 'string', 'max:120'],
            'email'  => ['required', 'email', 'max:180'],
            'mensaje'=> ['required', 'string', 'max:5000'],
        ]);

        $to = config('mail.from.address') ?? env('MAIL_FROM_ADDRESS', 'admin@example.com');
        $subject = 'Nuevo mensaje de contacto';

        $content = "Mensaje de {$data['nombre']} ({$data['email']})\n\n{$data['mensaje']}";
        $status = 'Tu mensaje fue enviado correctamente.';

        try {
            // Envío rápido sin Mailable
            Mail::raw($content, function ($message) use ($to, $subject) {
                $message->to($to)->subject($subject);
            });
        } catch (\Throwable $e) {
            // Fallback: guardar y loguear
            $status = 'No se pudo enviar el correo, hemos guardado tu mensaje y te contactaremos.';
            Log::warning('Fallo al enviar correo de contacto', [
                'error' => $e->getMessage(),
            ]);
            $record = [
                'nombre' => $data['nombre'],
                'email'  => $data['email'],
                'mensaje'=> $data['mensaje'],
                'ts'     => now()->toDateTimeString(),
            ];
            Storage::append('contacts.txt', json_encode($record));
        }

        return back()->with('status', $status);
    }
}

