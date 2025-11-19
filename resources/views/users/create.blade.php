@extends('layouts.main')

@section('title', 'Cadastrar Usuário')

@section('content')

<h1>Criar Usuário</h1>

<form action="/users" method="post">
    
    @csrf
    <div class="form-group">
        <label for="name">Nome do Usuário:</label>
        <input type="text" class="form-control" name="name" id="name"  value="{{ old('name') }}" placeholder="Informe o nome da categoria">
    </div>

    <div class="form-group">
        <label for="descricao">E-mail: </label>
        <input type="text" class="form-control" name="email" id="email"  value="{{ old('email') }}" placeholder="Informe a descricao da categoria">
    </div>

        <div class="form-group">
        <label for="descricao">Senha: </label>
        <input type="text" class="form-control" name="password" id="password" placeholder="Informe a descricao da categoria">
    </div>

    <div class="form-group">
        <button type="reset" class="btn btn-secondary">Limpar</button>
        <button type="submit" class="btn btn-primary">Cadastrar</button>
    </div>
</form>

@endsection