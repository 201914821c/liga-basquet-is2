@extends('layouts.app')

@section('title', 'Partidos')

@section('content')
    @php
        $puedeAccionar = auth()->user()->can('gestionar') || auth()->user()->can('cargar-resultados');
    @endphp

    <div class="page-header">
        <h1 class="page-title">🏀 Partidos de la Liga</h1>
        @can('gestionar')
            <a href="{{ route('partidos.create') }}" class="btn btn-primary">+ Programar Partido</a>
        @endcan
    </div>

    @include('partials.filtros-partidos')

    @include('partials.tabla-partidos', ['partidos' => $partidos, 'puedeAccionar' => $puedeAccionar])
@endsection
