@extends('admin.layout')

@section('content')
  <div class="page-title">
    <div class="pull-left">
      <h1 class="title">Editar Cotización #{{ $quote->id }}</h1>
    </div>
    <div class="clearfix"></div>
  </div>

  <div class="card border-0 shadow-sm">
    <div class="card-header bg-white border-0"><h5 class="mb-0">Datos de la cotización</h5></div>
    <div class="card-body">
      <form action="{{ route('admin.cotizaciones.update', $quote) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="form-group">
          <label for="customer_name">Cliente</label>
          <input id="customer_name" type="text" name="customer_name" class="form-control" value="{{ old('customer_name', $quote->customer_name) }}" required>
          @error('customer_name')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
        </div>

        <div class="form-group">
          <label for="customer_email">Correo</label>
          <input id="customer_email" type="email" name="customer_email" class="form-control" value="{{ old('customer_email', $quote->customer_email) }}">
          @error('customer_email')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
        </div>

        <div class="form-group">
          <label for="customer_phone">Teléfono</label>
          <input id="customer_phone" type="text" name="customer_phone" class="form-control" value="{{ old('customer_phone', $quote->customer_phone) }}">
          @error('customer_phone')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
        </div>

        <div class="form-group">
          <label for="company">Empresa</label>
          <input id="company" type="text" name="company" class="form-control" value="{{ old('company', $quote->company) }}">
          @error('company')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
        </div>

        <div class="form-row">
          <div class="form-group col-md-6">
            <label for="status">Estado</label>
            <select id="status" name="status" class="form-control" required>
              @php($statuses = ['pending'=>'Pendiente','approved'=>'Aprobada','rejected'=>'Rechazada'])
              @foreach($statuses as $val=>$label)
                <option value="{{ $val }}" {{ old('status', $quote->status)===$val ? 'selected' : '' }}>{{ $label }}</option>
              @endforeach
            </select>
            @error('status')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
          </div>
          <div class="form-group col-md-6">
            <label for="total_estimate">Total estimado</label>
            <input id="total_estimate" type="number" step="0.01" min="0" name="total_estimate" class="form-control" value="{{ old('total_estimate', $quote->total_estimate) }}">
            @error('total_estimate')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
          </div>
        </div>

        <div class="form-group">
          <label for="notes">Notas</label>
          <textarea id="notes" name="notes" class="form-control" rows="4">{{ old('notes', $quote->notes) }}</textarea>
          @error('notes')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
        </div>

        <div class="d-flex gap-2">
          <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i> Actualizar</button>
          <a href="{{ route('admin.cotizaciones.index') }}" class="btn btn-light">Cancelar</a>
        </div>
      </form>
    </div>
  </div>
@endsection
