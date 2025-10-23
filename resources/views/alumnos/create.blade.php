<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Añadir alumno</title>
</head>
<body>
    <h1>Nuevo alumno</h1>

    {{-- Mostrar errores de validación --}}
    @if ($errors->any())
        <ul style="color:red;">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form action="{{ route('alumnos.store') }}" method="POST">
        @csrf
        <label>Nombre:</label>
        <input type="text" name="nombre"><br><br>

        <label>Edad:</label>
        <input type="number" name="edad"><br><br>

        <button type="submit">Guardar</button>
    </form>

    <a href="{{ route('alumnos.index') }}">⬅ Volver</a>
</body>
</html>
