@extends('layouts.app')

@section('content')

<div class="row justify-content-center">

    <div class="col-md-8">

        <div class="card shadow">

            <div class="card-header bg-success text-white">

                <h2>{{ $place['title'] }}</h2>

            </div>

            <div class="card-body">

                <p>
                    <strong>Departamento:</strong>
                    {{ $place['department'] }}
                </p>

                <p>
                    <strong>Categoría:</strong>
                    {{ $place['category'] }}
                </p>

                <p>
                    <strong>Precio:</strong>
                    {{ $place['price'] }}
                </p>

                <p>
                    <strong>Descripción:</strong><br>
                    {{ $place['description'] }}
                </p>

            </div>

            <div class="card-footer d-flex justify-content-between">

                <a href="{{ route('tourists.index') }}" class="btn btn-secondary">
                    ← Volver al catálogo
                </a>

                <a href="{{ route('contact.create', ['tourist' => $place['id']]) }}"
                   class="btn btn-success">
                    Solicitar más información
                </a>

            </div>

        </div>

    </div>

</div>

@endsection