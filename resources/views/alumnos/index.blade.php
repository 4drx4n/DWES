<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Lista de alumnos</title>
</head>
<body>
    <h1>Lista de alumnos</h1>

    {{-- Mensaje de éxito --}}
    @if (session('success'))
        <p style="color: green;">{{ session('success') }}</p>
    @endif

    <a href="{{ route('alumnos.create') }}">Añadir alumno</a>

    <ul>
        @foreach ($alumnos as $a)
            <li>
                {{ $a['nombre'] }} ({{ $a['edad'] }} años)
                <a href="{{ route('alumnos.edit', $a['id']) }}">Editar</a>
                <form action="{{ route('alumnos.destroy', $a['id']) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit">Eliminar</button>
                </form>
            </li>
        @endforeach
    </ul>
</body>
</html>
