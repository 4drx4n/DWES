<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Editar alumno</title>
</head>
<body>
    <h1>Editar alumno</h1>

    <form action="{{ route('alumnos.update', $alumno['id']) }}" method="POST">
        @csrf
        @method('PUT')

        <label>Nombre:</label>
        <input type="text" name="nombre" value="{{ $alumno['nombre'] }}"><br><br>

        <label>Edad:</label>
        <input type="number" name="edad" value="{{ $alumno['edad'] }}"><br><br>

        <button type="submit">Actualizar</button>
    </form>

    <a href="{{ route('alumnos.index') }}">⬅ Volver</a>
</body>
</html>
