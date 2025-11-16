@extends('layouts.app')

@section('content')
<div class="card">
    <div class="card-header bg-success text-white">
        <h4>Novo Ônibus</h4>
    </div>
    <div class="card-body">
        <form action="{{ route('buses.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label">Placa</label>
                <input type="text" name="placa" class="form-control" value="{{ old('placa') }}">
                @error('placa') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Modelo</label>
                <input type="text" name="modelo" class="form-control" value="{{ old('modelo') }}">
                @error('modelo') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Ano</label>
                <input type="number" name="ano" class="form-control" value="{{ old('ano') }}">
                @error('ano') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            <button class="btn btn-success">Salvar</button>
            <a href="{{ route('buses.index') }}" class="btn btn-secondary">Cancelar</a>
        </form>
    </div>
</div>
@endsection
