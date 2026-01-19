@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center align-items-center" style="min-height: 70vh;">
        <div class="col-md-8 text-center">
            <div class="card shadow border-0 py-5">
                <div class="card-body">
                    {{-- Icono decorativo opcional --}}
                    <div class="display-1 text-primary mb-4">
                    
                    </div>
                    
                    {{-- Mensaje principal --}}
                    <h1 class="fw-bold mb-3">Bienvenido a PatitasPerdidas</h1>
                    
                    <h4 class="text-muted mb-4">
                        Hola, <strong>{{ auth()->user()->nombres ?? auth()->user()->name }}</strong>
                    </h4>

                    @if (session('status'))
                        <div class="alert alert-success d-inline-block px-5" role="alert">
                            {{ session('status') }}
                        </div>
                    @endif

                    <p class="lead mt-3">
                        inicio de secion listo..
                        prueba de despliegue
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection