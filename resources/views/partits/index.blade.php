@extends('layouts.app')

@section('content')
    <h1>Llista de partits</h1>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table>
        <thead>
            <tr>
                <th>Local</th>
                <th>Visitant</th>
                <th>Data</th>
                <th>Resultat</th>
            </tr>
        </thead>
        <tbody>
            @foreach($partits as $partit)
                <tr>
                    <td><x-equip-mini :nom="$partit['local']" /></td>
                    <td><x-equip-mini :nom="$partit['visitant']" /></td>
                    <td>{{ $partit['data'] }}</td>
                    <td>{{ $partit['resultat'] ?: '-' }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <a href="{{ route('partits.create') }}">+ Nou partit</a>
@endsection
