@extends('layouts.app')

@section('content')
@if(session('success'))

    <div class="alert alert-success alert-dismissible fade show text-center" role="alert">
        {{ session('success') }}

        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>

@endif

<h1 class="text-center mb-5">
    Lugares Turísticos de El Salvador
</h1>

<div class="row">

    @forelse($places as $place)

        <div class="col-md-4 mb-4">

            <div class="card shadow-sm h-100">

                <div class="card-body">

                    <h4 class="card-title">
                        {{ $place['title'] }}
                    </h4>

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

                </div>

                <div class="card-footer bg-white">

                    <a href="{{ route('tourists.show', $place['id']) }}"
                       class="btn btn-success w-100">

                        Ver detalles

                    </a>

                </div>

            </div>

        </div>

    @empty

        <div class="alert alert-warning">

            No hay lugares turísticos registrados.

        </div>

    @endforelse

</div>

@endsection