@extends('layouts.app')

@section('content')
    <h1>Llista d'estadis</h1>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table>
        <thead>
            <tr>
                <th>Nom</th>
                <th>Ciutat</th>
                <th>Capacitat</th>
                <th>Equip principal</th>
            </tr>
        </thead>
        <tbody>
            @foreach($estadis as $estadi)
                <x-estadi :nom="$estadi['nom']" :ciutat="$estadi['ciutat']" :capacitat="$estadi['capacitat']" :equipPrincipal="$estadi['equip_principal']" />
            @endforeach
        </tbody>
    </table>

    <a href="{{ route('estadis.create') }}">+ Nou estadi</a>
@endsection
