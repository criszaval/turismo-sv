@extends('layouts.app')

@section('content')

<div class="row justify-content-center">

    <div class="col-md-8">

        <div class="card shadow">

            <div class="card-header bg-success text-white">
                <h3>Formulario de Contacto</h3>
            </div>

            <div class="card-body">

                @if(session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif

                @if($place)
                    <div class="alert alert-info">
                        <strong>Solicitando información sobre:</strong>
                        {{ $place['title'] }}
                    </div>
                @endif

                <form action="{{ route('contact.store') }}" method="POST">

                    @csrf

                    @if($place)
                        <input type="hidden" name="tourist_id" value="{{ $place['id'] }}">
                    @endif

                    <div class="mb-3">

                        <label class="form-label">Nombre</label>

                        <input
                            type="text"
                            name="name"
                            class="form-control"
                            value="{{ old('name') }}">

                        @error('name')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror

                    </div>

                    <div class="mb-3">

                        <label class="form-label">Correo electrónico</label>

                        <input
                            type="email"
                            name="email"
                            class="form-control"
                            value="{{ old('email') }}">

                        @error('email')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror

                    </div>

                    <div class="mb-3">

                        <label class="form-label">Mensaje</label>

                        <textarea
                            name="message"
                            rows="5"
                            class="form-control">{{ old('message') }}</textarea>

                        @error('message')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror

                    </div>

                    <div class="d-flex justify-content-between">

                        <a href="{{ route('tourists.index') }}" class="btn btn-secondary">
                            Volver al catálogo
                        </a>

                        <button type="submit" class="btn btn-success">
                            Enviar solicitud
                        </button>

                    </div>

                </form>

            </div>

        </div>

    </div>

</div>

@endsection