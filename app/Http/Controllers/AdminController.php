<?php

namespace App\Http\Controllers;
use App\Models\User;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    //
    public function index(){
        $lnUsuarios = User::count();
        return view('admin.index',['vp_Usuarios'=>$lnUsuarios]);
    }
}
