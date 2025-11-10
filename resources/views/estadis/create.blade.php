@extends('layouts.app')

@section('content')
    <h1>Afegir nou estadi</h1>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('estadis.store') }}" method="POST">
        @csrf
        <label>Nom: <input type="text" name="nom" value="{{ old('nom') }}"></label><br>
        <label>Ciutat: <input type="text" name="ciutat" value="{{ old('ciutat') }}"></label><br>
        <label>Capacitat: <input type="number" name="capacitat" value="{{ old('capacitat') }}"></label><br>
        <label>Equip principal: <input type="text" name="equip_principal" value="{{ old('equip_principal') }}"></label><br>
        <button type="submit">Guardar</button>
    </form>
@endsection
