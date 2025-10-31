<?php

namespace App\Http\Controllers;

use App\Models\Quote;
use Illuminate\Http\Request;

class AdminQuoteController extends Controller
{
    public function index()
    {
        $quotes = Quote::latest()->paginate(15);
        return view('admin.cotizaciones.index', compact('quotes'));
    }

    public function create()
    {
        return view('admin.cotizaciones.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'customer_name' => ['required','string','max:255'],
            'customer_email' => ['nullable','email','max:255'],
            'customer_phone' => ['nullable','string','max:50'],
            'company' => ['nullable','string','max:255'],
            'notes' => ['nullable','string'],
            'status' => ['required','in:pending,approved,rejected'],
            'total_estimate' => ['nullable','numeric','min:0'],
        ]);

        $quote = Quote::create($data);

        return redirect()->route('admin.cotizaciones.index')
            ->with('status', 'Cotización creada correctamente.');
    }

    public function edit(Quote $cotizacione)
    {
        // Nota: al usar resource 'cotizaciones', el parámetro se llama 'cotizacione' por singularización
        return view('admin.cotizaciones.edit', ['quote' => $cotizacione]);
    }

    public function update(Request $request, Quote $cotizacione)
    {
        $data = $request->validate([
            'customer_name' => ['required','string','max:255'],
            'customer_email' => ['nullable','email','max:255'],
            'customer_phone' => ['nullable','string','max:50'],
            'company' => ['nullable','string','max:255'],
            'notes' => ['nullable','string'],
            'status' => ['required','in:pending,approved,rejected'],
            'total_estimate' => ['nullable','numeric','min:0'],
        ]);

        $cotizacione->update($data);

        return redirect()->route('admin.cotizaciones.index')
            ->with('status', 'Cotización actualizada correctamente.');
    }

    public function destroy(Quote $cotizacione)
    {
        $cotizacione->delete();
        return redirect()->route('admin.cotizaciones.index')
            ->with('status', 'Cotización eliminada.');
    }
}

