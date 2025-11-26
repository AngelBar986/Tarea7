@extends('layout')

@section('content')
<h1>Editar Actividad</h1>

<form action="{{ route('activities.update', $activity->id) }}" method="POST">
    @csrf
    @method('PUT')

    <label>Tipo:</label>
    <input type="text" name="type" value="{{ $activity->type }}" class="form-control" required>

    <label>Fecha:</label>
    <input type="date" name="date" value="{{ $activity->date }}" class="form-control" required>

    <label>Calificación:</label>
    <input type="number" name="grade" class="form-control" value="{{ $activity->grade }}" min="0" max="100">

    <button class="btn btn-primary mt-3">Actualizar</button>
</form>
@endsection
