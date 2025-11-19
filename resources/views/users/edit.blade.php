@extends('layouts.main')

@section('title', 'Editar Usuário')

@section('content')

<h1>Editar Usuário</h1>

<form action="/users/update/{{$user->id}}" method="post">
    @csrf
    @method('PUT')

    <div class="form-group">
        <label for="name">Nome do Usuário:</label>
        <input type="text" class="form-control" name="name" id="name" value="{{$user->name}}" 
        placeholder="Informe o nome da categoria">
    </div>

    <div class="form-group">
        <label for="descricao">e-mail: </label>
        <input type="text" class="form-control" name="email" id="email" value="{{$user->email}}" 
            placeholder="Informe a descricao da categoria">
    </div>

    <div class="form-group">
        <a href="/users" class="btn btn-secondary">Cancelar</a>
        <button type="submit" class="btn btn-primary">Editar</button>
    </div>
</form>

@endsection