@extends('layout')

@section('content')
<h1>Editar Materia</h1>

<form action="{{ route('subjects.update', $subject->id) }}" method="POST">
    @csrf
    @method('PUT')

    <label>Nombre:</label>
    <input type="text" name="name" value="{{ $subject->name }}" class="form-control" required>

    <label>Profesor:</label>
    <input type="text" name="teacher" value="{{ $subject->teacher }}" class="form-control">

    <label>Descripción:</label>
    <textarea name="description" class="form-control">{{ $subject->description }}</textarea>

    <button class="btn btn-primary mt-3">Actualizar</button>
</form>
@endsection
