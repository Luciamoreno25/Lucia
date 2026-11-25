<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $sitio['nombre'] }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
        <div class="container">
            <a class="navbar-brand" href="{{ route('humaya.inicio') }}">{{ $sitio['nombre'] }}</a>
            <div class="navbar-nav">
                <a class="nav-link active" href="{{ route('humaya.inicio') }}">Inicio</a>
                <a class="nav-link" href="{{ route('humaya.opinion') }}">Opinión</a>
            </div>
        </div>
    </nav>

    <main class="container pb-5">
        <div class="p-4 bg-white rounded shadow-sm mb-4">
            <h1 class="h2">{{ $sitio['nombre'] }}</h1>
            <p class="text-muted mb-2">{{ $sitio['ciudad'] }}</p>
            <p class="lead mb-0">{{ $sitio['resumen'] }}</p>
        </div>

        <div class="row g-3">
            @foreach ($secciones as $seccion)
                <div class="col-md-4">
                    <div class="card h-100 shadow-sm">
                        <div class="card-body">
                            <h2 class="h5 card-title">{{ $seccion['titulo'] }}</h2>
                            <p class="card-text mb-0">{{ $seccion['detalle'] }}</p>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </main>
</body>
</html>