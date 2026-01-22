<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Role;

use Illuminate\Support\facades\Hash;

use Illuminate\Http\Request;

class UserController extends Controller
{
    //Show all users
    public function index()
    {   //Aocial con la tabla rol para obtener el name del rol
        $users = User::with('role')->get();
        return view('users.index', compact('users'));
    }

    public function create()
    {   //Obtener todos los roles para presentarlos en el select
        $roles = Role::all();
        return view('users.create', compact('roles'));
    }

    public function store(Request $request)
    {
        // dd($request->all());

        $request->validate([
            'name' => 'required|string|max:255',
            'lastname' => 'required|string|max:255',
            'telephone' => 'required|string|max:215',
            'email' => 'required|string|email|max:255|unique:users',
            'role' => 'required|integer|in:1,2,3',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        $photoPath = null;
        if ($request->hasFile('photo'))
        {
            $photoPath = $request->file('photo')->store('photosUsers','public');
        }

        User::create([
            'name' => ucfirst(strtolower($request->name)),
            'lastname' => ucfirst(strtolower($request->lastname)),
            'telephone' => $request->telephone,
            'email' => $request->email,
            'rol_id' => $request->role,
            'password' => Hash::make('password'),
            'photo' => $photoPath,
        ]);

        return redirect()->route('users.index')->with('success','Usuario creado correctamente');
    }

    public function edit($id)
    {
        $user = User::findOrFail($id);
        $roles = Role::all();
        return view('users.edit', compact('user','roles'));
    }

    public function update(Request $request, $id)
    {
        // dd($request->all());

        $request->validate([
            'name' => 'required|string|max:255',
            'lastname' => 'required|string|max:255',
            'telephone' => 'required|string|max:215',
            'email' => 'required|string|email|max:255|unique:users,email,' . $id,
            'role' => 'required|integer|in:1,2,3',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        $user = User::findOrFail($id);

        if($request->hasFile('photo')) {
            $photoPath = $request->file('photo')->store('photosUsers','public');
            $user->photo = $photoPath;
        }

        $user->update([
            'name' => $request->name,
            'lastname' => $request->lastname,
            'telephone' => $request->telephone,
            'email' => $request->email,
            'rol_id' => $request->role,
        ]);

        return redirect()->route('users.index')->with('success','Actualización de datos exitosa');
    }

    public function destroy($id) {

        $user = User::findOrFail($id);
        $user->delete();

        return redirect()->route('users.index')->with('success','Usuario eliminado correctamente');
    }
}
