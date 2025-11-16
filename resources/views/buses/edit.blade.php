@extends('layouts.app')

@section('content')
<div class="card">
    <div class="card-header bg-warning text-dark">
        <h4>Editar Ônibus</h4>
    </div>
    <div class="card-body">
        <form action="{{ route('buses.update', $bus) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">Placa</label>
                <input type="text" name="placa" class="form-control" value="{{ old('placa', $bus->placa) }}">
                @error('placa') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Modelo</label>
                <input type="text" name="modelo" class="form-control" value="{{ old('modelo', $bus->modelo) }}">
                @error('modelo') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Ano</label>
                <input type="number" name="ano" class="form-control" value="{{ old('ano', $bus->ano) }}">
                @error('ano') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            <button class="btn btn-warning">Atualizar</button>
            <a href="{{ route('buses.index') }}" class="btn btn-secondary">Voltar</a>
        </form>
    </div>
</div>
@endsection
