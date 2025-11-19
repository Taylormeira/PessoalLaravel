<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreUserRequest;
use App\Http\Requests\UpdateUserRequest;
use App\Models\User;
use Exception;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index(){   
        $users = User::all();
        return view('users.index',compact('users'));

    }

    public function show(String $id){
        $user = User::findOrFail($id);
        return response()->json($user->toResource(),200);
    }
    
    public function create(){
        return view ('users.create');
    }

    public function store(StoreUserRequest $request){
        $data = $request->validated();
        $data['password'] = Hash::make($data['password']);

        $user = new User();
        $user->fill($data);
        $user->save();
        
        return redirect('/users')->with( 'msg', 'Usuário criado com sucesso!' );
        
    }
    
    public function edit(String $id){
        $user = User::findOrFail($id);

        return view('users.edit', ['user'=> $user]);
    }

    public function update(UpdateUserRequest $request){
        $data = $request->validated();

        User::findOrFail($request->id)->update($data);
        return redirect('/users')->with('msg', 'Usuário editado com sucesso');

    }

    public function destroy(string $id){
        User::findOrFail($id)->delete();
        
        return redirect('/users') -> with('msg', 'Usuário excluída com sucesso');
    }
}
