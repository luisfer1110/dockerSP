<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Quote;
use Illuminate\Http\Request;

class QuoteController extends Controller
{
    public function create()
    {
        return view('cotizacion.form');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'customer_name' => 'required|string|max:255',
            'customer_email' => 'required|email',
            'customer_phone' => 'nullable|string|max:50',
            'company' => 'nullable|string|max:255',
            'notes' => 'nullable|string',
        ]);

        $quote = Quote::create($data + ['status' => 'pending']);

        return redirect()->route('cotizacion.form')->with('status', 'Solicitud de cotización enviada. Nos contactaremos pronto.');
    }
}
