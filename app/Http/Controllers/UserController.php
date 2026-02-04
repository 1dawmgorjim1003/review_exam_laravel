<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $users = User::select('id','name','email')->get()->toArray();
        return view('users.index', [
            'h' => ['ID','Name','Email','Actions'],
            'd' => $users,
            'o' => 'users',
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('users.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // @dd($request->toArray());
        //CONTINUAR CON STORE Y CREATE DE PRODUCTOS
        $request->validate([
            'name' => 'required|string|min:4|max:255',
            'email' => 'required|email|max:255',
            'password' => 'required|string|min:8',
        ],
        [
            'name.min' => 'El nombre es demasiado corto',
            'password.min' => 'La contraseña es demasiado corta',
        ]
        );

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => $request->password,
        ]);

        return redirect()->route('users.index')->with('success', 'User created');

    }

    /**
     * Display the specified resource.
     */
    public function show(User $user)
    {
        $d = $user->toArray();
        unset($d['email_verified_at']);
        return view('users.show', [
            'h' => ['ID', 'Name', 'Email', 'Password', 'Created At' , 'Updated At'],
            'd' => $d,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(User $user)
    {
        return view('users.edit', compact('user'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, User $user)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|',
            'password' => 'nullable'
        ]);

        if(empty($data['password'])) {
            unset($data['password']);
        }

        $user->update($data);

        return redirect()->route('users.index')->with('success', 'User modified');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        User::where('id',$id)->delete();
        
        return redirect()
        ->route('users.index')
        ->with('success', 'User deleted successfully');
    }
}
