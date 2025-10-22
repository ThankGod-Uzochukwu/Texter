<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>{{ isset($title) ? $title . ' - Texter' : 'Texter' }}</title>
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        html,body { height:100%; }
        body { display:flex; flex-direction:column; min-height:100vh; background:#f7f9fb; margin:0; }
        main { flex:1; }
        .box { max-width:720px; margin:2rem auto; padding:1.25rem; background:#fff; border-radius:.5rem; box-shadow:0 1px 2px rgba(0,0,0,.05); }
        footer { background:#f8f9fa; padding:.75rem 0; }
    </style>
</head>
<body>
    <header class="bg-primary text-white">
        <div class="container py-3">
            <h1 class="h4 mb-0">Texter</h1>
        </div>
    </header>

    <main>
       {{$slot}}
       {{-- {{$slot}} --}}
    </main>

    <footer>
        <div class="container text-center">
            <small class="text-muted">© Texter</small>
        </div>
    </footer>
</body>
</html>