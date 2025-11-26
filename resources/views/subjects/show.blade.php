@extends('layout')

@section('content')
<h1>{{ $subject->name }}</h1>
<p><strong>Profesor:</strong> {{ $subject->teacher }}</p>
<p>{{ $subject->description }}</p>

<a href="{{ route('activities.create', $subject->id) }}" class="btn btn-success">Agregar actividad</a>

@if(session('success'))
    <div class="alert alert-success mt-3">{{ session('success') }}</div>
@endif

<h2 class="mt-4">Actividades</h2>

<table class="table table-bordered">
    <thead>
        <tr>
            <th>Tipo</th>
            <th>Fecha</th>
            <th>Calificación</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($activities as $activity)
        <tr>
            <td>{{ $activity->type }}</td>
            <td>{{ $activity->date }}</td>
            <td>{{ $activity->grade ?? '-' }}</td>
            <td>
                <a href="{{ route('activities.edit', $activity->id) }}" class="btn btn-warning btn-sm">Editar</a>

                <form method="POST" action="{{ route('activities.destroy', $activity->id) }}" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-danger btn-sm" onclick="return confirm('¿Eliminar actividad?')">Eliminar</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

@endsection
