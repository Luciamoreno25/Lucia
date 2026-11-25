<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Opinión - Jardines del Humaya</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
        <div class="container">
            <a class="navbar-brand" href="{{ route('humaya.inicio') }}">Jardines del Humaya</a>
            <div class="navbar-nav">
                <a class="nav-link" href="{{ route('humaya.inicio') }}">Inicio</a>
                <a class="nav-link active" href="{{ route('humaya.opinion') }}">Opinión</a>
            </div>
        </div>
    </nav>

    <main class="container pb-5" style="max-width: 680px;">
        <div class="card shadow-sm">
            <div class="card-body p-4">
                <h1 class="h4 mb-3">Deja tu opinión</h1>

                @if (session('exito'))
                    <div class="alert alert-success">{{ session('exito') }}</div>
                @endif

                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('humaya.opinion.guardar') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label for="nombre" class="form-label">Nombre</label>
                        <input type="text" name="nombre" id="nombre" class="form-control" value="{{ old('nombre') }}" required>
                    </div>
                    <div class="mb-3">
                        <label for="comentario" class="form-label">Comentario</label>
                        <textarea name="comentario" id="comentario" rows="4" class="form-control" required>{{ old('comentario') }}</textarea>
                    </div>
                    <button type="submit" class="btn btn-primary">Enviar opinión</button>
                </form>
            </div>
        </div>
    </main>
</body>
</html>