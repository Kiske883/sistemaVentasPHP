<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PerfilController extends Controller
{
    public function index()
    {
        $myIdUsuario = Auth::user()->id_usuario;
        $datos = DB::select("Select * From usuario where id_usuario = $myIdUsuario");
        return view('vistas.perfil', compact('datos'));
    }

    public function actualizarIMG(Request $request)
    {
        $request->validate([
            "foto"=>"required|image|mimes:jpeg,png,jpg,gif,svg"
        ]);
    }
}
