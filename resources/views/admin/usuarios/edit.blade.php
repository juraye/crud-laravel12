@extends('layouts.plantilla')

@section('content')
    <div class="row">
        <h1>Modificacion Datos del Usuario</h1>
    </div>
    <div class="row">
        <div class="col-md-6">
            <div class="card card-outline card-success">
                <div class="card-header">
                    <h3 class="card-title">Actualizar los Datos:</h3>
                </div> <!-- /.card-header -->

                <div class="card-body">
                    <form action="{{url('/admin/usuarios',$lcUsuario->id)}}" method="post">
                        @csrf
                        @method('PUT')
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="">Nombre del usuario</label>
                                    <input type="text" value="{{$lcUsuario->name}}" name="name" class="form-control" required>
                                    @error('name')
                                        <small style="color:red">{{ $message }}</small>
                                    @enderror
                                </div>

                            </div>
                        </div>
                        <br>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="">Email</label>
                                    <input type="email" value="{{$lcUsuario->email}}" name="email" class="form-control" required>
                                    @error('email')
                                        <small style="color:red">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        <br>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="">Password</label>
                                    <input type="password"   name="password" class="form-control" required>
                                    @error('password')
                                        <small style="color:red">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        <br>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="">Repetir Password</label>
                                    <input type="password"  name="password_confirmation"  class="form-control" required>                                    
                                </div>
                            </div>
                        </div>
                        <br>
                        <div class="row">
                            <div class="col-md-12">
                                <a href="{{url('admin/usuarios')}}" class="btn btn-secondary"><i class="bi bi-x-square"></i> Cancelar</a>
                                <button type="submit" class="btn btn-success"><i class="bi bi-save"></i> Actualizar</button>
                            </div>
                        </div>
                    </form>
                </div> <!-- /.card-body -->
            </div> <!-- /.card -->
        </div>
    </div>
@endsection
