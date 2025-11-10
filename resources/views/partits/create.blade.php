@extends('layouts.app')

@section('content')
    <h1>Afegir nou partit</h1>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('partits.store') }}" method="POST">
        @csrf

        <label>Equip local:</label>
        <input type="text" name="local" value="{{ old('local') }}"><br>

        <label>Equip visitant:</label>
        <input type="text" name="visitant" value="{{ old('visitant') }}"><br>

        <label>Data:</label>
        <input type="date" name="data" value="{{ old('data') }}"><br>

        <label>Resultat (opcional, format X-Y):</label>
        <input type="text" name="resultat" value="{{ old('resultat') }}"><br>

        <button type="submit">Guardar</button>
    </form>
@endsection
