@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <div class="text-center">

        <h1 class="fw-bold">Bem-vindo, {{ Auth::user()->name }}!</h1>

        <p class="lead mt-3">
            Este sistema foi desenvolvido para facilitar o <strong>cadastro, organização e gerenciamento dos ônibus</strong> 
            de sua frota. Aqui você pode registrar informações essenciais dos veículos, atualizar dados,
            visualizar todos os ônibus cadastrados e manter tudo organizado de forma simples e prática.
        </p>

        <p class="mt-3 text-muted">
            Use o menu ou o botão abaixo para acessar rapidamente sua lista de veículos.
        </p>

        <a href="{{ route('buses.index') }}" class="btn btn-primary btn-lg mt-4">
            Acessar Meus Ônibus
        </a>

    </div>
</div>
@endsection

