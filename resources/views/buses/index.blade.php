@extends('layouts.app')

@section('content')
<div class="card">
    <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
        <h4 class="mb-0">Meus Ônibus</h4>
        <a href="{{ route('buses.create') }}" class="btn btn-light btn-sm">+ Novo Ônibus</a>
    </div>

    <div class="card-body">
        @if($buses->isEmpty())
            <p>Nenhum ônibus cadastrado ainda.</p>
        @else
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Placa</th>
                        <th>Modelo</th>
                        <th>Ano</th>
                        <th class="text-end">Ações</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($buses as $bus)
                    <tr>
                        <td>{{ $bus->placa }}</td>
                        <td>{{ $bus->modelo }}</td>
                        <td>{{ $bus->ano }}</td>
                        <td class="text-end">
                            <a href="{{ route('buses.edit', $bus) }}" class="btn btn-warning btn-sm">Editar</a>
                            <form action="{{ route('buses.destroy', $bus) }}" method="POST" style="display:inline">
                                @csrf @method('DELETE')
                                <button class="btn btn-danger btn-sm">Excluir</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
</div>
@endsection

