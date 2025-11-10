@extends('layouts.app')

@section('content')
    <h1>Llista de jugadores</h1>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table>
        <thead>
            <tr>
                <th>Nom</th>
                <th>Equip</th>
                <th>Posició</th>
            </tr>
        </thead>
        <tbody>
            @foreach($jugadores as $jugadora)
                <x-jugadora :nom="$jugadora['nom']" :equip="$jugadora['equip']" :posicio="$jugadora['posicio']" />
            @endforeach
        </tbody>
    </table>

    <a href="{{ route('jugadores.create') }}">+ Nova jugadora</a>
@endsection
