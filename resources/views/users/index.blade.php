@extends('layouts.main')

@section('title', 'Página Inicial')

@section('content')

<div class=" d-flex justify-content-between align-items-center ">
    <h2 style="text-align: center; font-size: 40px; colocar: black">Usuários</h2>


    <a href="/users/create" type="button" class="btn btn-primary">
        <i class="bi bi-plus-square"></i>
        <span>Novo Usuário</span>
    </a>
</div>

<table class="table">
    <thead>
        <tr>
            <th>ID Usuário</th>
            <th>Nome</th>
            <th>E-mail</th>
        </tr>
    </thead>
    <tbody>
        @foreach($users as $user)

        <tr>
            <td>{{$user->id }}</td>
            <td>{{$user->name }}</td>
            <td>{{$user->email }}</td>
            <td>
                <a class="btn btn-primary" href="/users/edit/{{$user->id}}">
                    <i class="bi bi-pencil-square"></i>
                </a>
            </td>
            <td>
                <form action="/users/{{$user->id}}" method="post">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger"
                        onclick="return confirm('Tem certeza que deseja excluir a categoria?')">
                        <i class="bi bi-trash"></i>
                    </button>
                </form>
            </td>

        </tr>
        @endforeach
    </tbody>
</table>


@endsection