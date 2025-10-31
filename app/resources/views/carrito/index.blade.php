@extends('layouts.site')

@section('content')
  <h1>Carrito de Compras</h1>
  @if(isset($cart) && $cart->items->count())
    <div class="grid">
      @foreach($cart->items as $item)
        <div class="card">
          <h3>{{ $item->product->name }}</h3>
          <p>Cantidad: {{ $item->quantity }}</p>
          <p>Subtotal: ${{ number_format($item->subtotal, 2) }}</p>
          <form method="POST" action="{{ route('carrito.remove', $item) }}">
            @csrf
            <button class="btn" type="submit">Eliminar</button>
          </form>
        </div>
      @endforeach
    </div>
    <p><strong>Total:</strong> ${{ number_format($cart->total, 2) }}</p>
  @else
    <p>Tu carrito está vacío.</p>
  @endif
@endsection
