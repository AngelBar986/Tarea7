<!DOCTYPE html>
<html>
<head>
    <title>Grades System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">

<nav class="mb-4">
    <a href="{{ route('subjects.index') }}" class="btn btn-dark">Inicio</a>
</nav>

@yield('content')

</body>
</html>
