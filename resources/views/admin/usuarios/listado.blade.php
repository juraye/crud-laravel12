@extends('layouts.plantilla')

@section('content')
    <div class="row">
        <h1>Listado de Usuarios</h1>
    </div>
    <hr>
    <div class="row">
        <div class="col-md-12">
            <div class="card card-outline card-success">
                <div class="card-header">
                    <h3 class="card-title">Datos registrados</h3>
                    <div class="card-tools">
                        <a href="{{ url('/admin/usuarios/create') }}" class="btn btn-primary"><i
                                class="bi bi-person-fill-add"></i> Nuevo usuario</a>
                    </div> <!-- /.card-tools -->
                </div> <!-- /.card-header -->

                <div class="card-body">
                    <table class="table table-responsive table-bordered table-sm table-striped table-hover">
                        <thead>
                            <tr>
                                <th>
                                    <center>Nro</center>
                                </th>
                                <th>
                                    <center>Nombre</center>
                                </th>
                                <th>
                                    <center>Email</center>
                                </th>
                                <th>
                                    <center>Acciones</center>
                                </th>
                            </tr>
                        </thead>
                        
                        {{$lnNroReg = 0}}
                        <tbody>
                            @foreach ($tblUsuarios as $lcUsuario)
                                @php
                                   $lnNroReg++;
                                   $id = $lcUsuario->id;  
                                @endphp
                            
                                <tr>
                                    <td style="text-align: center">{{ $lnNroReg }}</td>
                                    <td>{{ $lcUsuario->name }}</td>
                                    <td>{{ $lcUsuario->email }}</td>
                                    <td style="text-align: center">
                                        <div class="btn-group" role="group" aria-label="Basic mixed styles example">
                                            <!-- Botom Show -->
                                            <a href="{{route('usuarios.show',$lcUsuario->id)}}" type="button" class="btn btn-info">
                                                <i class="bi bi-eye-fill"></i>
                                            </a>
                                            
                                            <!-- Boton Editar -->
                                            <a href="{{route('usuarios.edit',$lcUsuario->id)}}" type="button" class="btn btn-success"><i class="bi bi-pencil-fill"></i></a>

                                            <!-- Botom Eliminar -->
                                            <form action="{{route('usuarios.destroy',$lcUsuario->id)}}" onclick="preguntar<?=$id;?>(event)" 
                                                method="POST" id="miFormulario<?=$id;?>">
                                                @csrf
                                                @method('DELETE')
                                                <button  type="submit" class="btn btn-danger" style="border-radius:0px 5px 5px 0px"><i class="bi bi-trash"></i></button>
                                            </form>
                                            <script>
                                                function preguntar<?=$id;?>(event){
                                                    event.preventDefault();
                                                    Swal.fire({
                                                        title: 'Eliminar registro',
                                                        text: '¿Estás seguro de eliminar este registro?',
                                                        icon: 'question',
                                                        showDenyButton: true,
                                                        confirmButtonText: 'Eliminar',                          
                                                        confirmButtonColor: '#3085d6',
                                                        cancelButtonText: 'Cancelar',                           
                                                        cancelButtonColor: '#270a0a',
                                                    }).then((result) => {
                                                        if (result.isConfirmed) {
                                                            var form = $('#miFormulario<?=$id;?>');
                                                            form.submit();
                                                        }
                                                    });
                                                }
                                            </script>                                            
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>

                    </table>
                </div> <!-- /.card-body -->
            </div> <!-- /.card -->
        </div>
    </div>
@endsection
