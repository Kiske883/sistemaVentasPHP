@extends('layouts/app')
@section('titulo', "Mi perfil")
<style>
    .contenedor {
        background-color: white;
        padding: 15px;
        display: flex;
        justify-content: space-around;
        gap: 20px;
        align-items: center;
    }

    .imagePerfil {
        width: 250px;
        border-radius: 15%;

    }

    @media screen and (max-width: 600px) {
        .contenedor {
            flex-direction: row;
            justify-content: space-around;
            flex-wrap: wrap;
            align-items: center;
        }

    }
</style>
@section('content')

<h4 class='text-center text-secondary'>MI PERFIL</h4>

@foreach ($datos as $item)
<div class="contenedor">
    <div>
        <img class="imagePerfil" src="{{asset('images/goku.jpg')}}">
    </div>

    <div class="col-12 col-lg-6 mb-4 p-3 bg-white rounded shadow-sm">
        <h6 class="mb-3"><b>Modificar imagen</b></h6>
        <form action="{{route('perfil.actualizarIMG')}}" method="POST">
            @csrf
            <div class="alert alert-secondary">
                Selecciona una imagen no muy pesada y en un formato válido.
            </div>

            <div class="mb-3">
                <input type="file" class="form-control" name="foto" accept=".jpg, .png, .jpeg">
                @error('foto')
                <span class="text-danger">{{$message}}</span>
                @enderror
            </div>

            <div class="d-flex justify-content-end gap-2">
                <button type="submit" class="btn btn-success btn-rounded">Modificar</button>
                <button type="button" class="btn btn-danger btn-rounded">Eliminar foto</button>
            </div>
        </form>
    </div>
    
</div>

<form action="" class="bg-white">

    <div class="row p-3">
        {{--
        <div class="form-floating col-12 col-lg-6 mb-3">
            <input type="number" class="form-control" id="dni" value="{{$item->dni}}">
        <label for="dni">DNI</label>
    </div>
    --}}
    <div class="col-12 col-lg-6 mb-3">
        <label for="nombre" class="form-label">Nombre</label>
        <input type="text" class="form-control" id="nombre" value="{{$item->nombre}}">
    </div>

    <div class="col-12 col-lg-6 mb-3">
        <label for="apellidos" class="form-label" style="margin-left:0.5rem;">Apellidos</label>
        <input type="text" class="form-control" id="apellidos" value="{{$item->apellido}}">
    </div>

    <div class="col-12 col-lg-6 mb-3">
        <label for="usuario" class="form-label" style="margin-left:0.5rem;">Usuario</label>
        <input type="text" class="form-control" id="usuario" value="{{$item->usuario}}">
    </div>

    <div class="col-12 col-lg-6 mb-3">
        <label for="telefono" class="form-label" style="margin-left:0.5rem;">Teléfono</label>
        <input type="number" class="form-control" id="telefono" value="{{$item->telefono}}">
    </div>

    <div class="col-12 col-lg-6 mb-3">
        <label for="direccion" class="form-label" style="margin-left:0.5rem;">Dirección</label>
        <input type="text" class="form-control" id="direccion" value="{{$item->direccion}}">
    </div>

    <div class="col-12 col-lg-6 mb-3">
        <label for="email" class="form-label" style="margin-left:0.5rem;">Email</label>
        <input type="email" class="form-control" id="email" value="{{$item->correo}}">
    </div>
    <div class="text-right">
        <button type="submit" class="btn btn-primary btn-rounded">Guardar</button>
    </div>
    </div>
</form>

@endforeach

@endsection