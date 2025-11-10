@extends('layouts.app')

@section('content')
    <h1>Afegir nova jugadora</h1>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('jugadores.store') }}" method="POST">
        @csrf

        <label>Nom:</label>
        <input type="text" name="nom" value="{{ old('nom') }}"><br>

        <label>Equip:</label>
        <input type="text" name="equip" value="{{ old('equip') }}"><br>

        <label>Posició:</label>
        <select name="posicio">
            <option value="">-- Selecciona una posició --</option>
            @foreach($posicions as $pos)
                <option value="{{ $pos }}" @selected(old('posicio') == $pos)>{{ $pos }}</option>
            @endforeach
        </select><br>

        <button type="submit">Guardar</button>
    </form>
@endsection
