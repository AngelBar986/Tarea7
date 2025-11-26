@extends('layout')

@section('content')
<h1>Agregar Actividad</h1>

<form action="{{ route('activities.store', $subject->id) }}" method="POST">
    @csrf

    <label>Tipo de actividad:</label>
    <input type="text" name="type" class="form-control" required>

    <label>Fecha:</label>
    <input type="date" name="date" class="form-control" required>

    <label>Calificación (opcional):</label>
    <input type="number" name="grade" class="form-control" min="0" max="100">

    <button class="btn btn-success mt-3">Guardar</button>
</form>
@endsection
