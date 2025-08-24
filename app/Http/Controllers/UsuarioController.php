<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UsuarioController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        /**
        *$laUsuarios = User::all();
        *return view('admin.usuarios.index',['tblUsuarios' => $laUsuarios]);
        */
    }

    public function listado()
    {
        $laUsuarios = User::all();
        return view('admin.usuarios.listado',['tblUsuarios' => $laUsuarios]);
    }
    
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        return view('admin.usuarios.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        //$laDatos = request()->all();
        //return response()->json($laDatos); 
        $request->validate([
            'name' => 'required|max:100',
            'email' => 'required|unique:users',
            'password' => 'required|confirmed',
        ]);

        $lcUsuario = new User();
        $lcUsuario->name = $request->name;
        $lcUsuario->email = $request->email;
        //$lcUsuario->password = bcrypt($request->password);
        $lcUsuario->password = Hash::make($request['password']);
        $lcUsuario->save();

        return redirect()->route('usuarios.listado')
                         ->with('mensaje','Usuario creado con exito')
                         ->with('icono','success');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $lcUsuario = User::findOrFail($id);
        return view('admin.usuarios.show',['lcUsuario' => $lcUsuario]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        //
         $lcUsuario = User::findOrFail($id);
        return view('admin.usuarios.edit',['lcUsuario' => $lcUsuario]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        // Realizar la validacion backend
         $request->validate([
            'name' => 'required|max:100',
            'email' => 'required',
            'password' => 'required|confirmed',
        ]);
        
        $lcUsuario = User::find($id);
        $lcUsuario->name = $request->name;
        $lcUsuario->email = $request->email;        
        $lcUsuario->password = Hash::make($request['password']);
        $lcUsuario->save();
        return redirect()->route('usuarios.listado')
                         ->with("mensaje","Se actualizó correctamente")
                         ->with("icono","success");
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        //Eliminar registro
       User::destroy($id);
       return redirect()->route('usuarios.listado')
                        ->with('mensaje','Se elimino registro')
                        ->with('icono','success');

    }
}
