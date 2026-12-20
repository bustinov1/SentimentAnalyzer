<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AI Sentiment Analyzer</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f4f6fb;
            font-family: Arial, sans-serif;
        }

        .navbar {
            background: #242b45;
        }

        .main-card {
            border: none;
            border-radius: 16px;
            box-shadow: 0 5px 25px rgba(0,0,0,0.06);
        }

        .main-title {
            color: #242b45;
            font-weight: 700;
        }

        .analyze-btn {
            background: #536dfe;
            color: white;
            border: none;
        }

        .analyze-btn:hover {
            background: #4055d6;
            color: white;
        }

        textarea {
            resize: vertical;
        }

        .stat-card {
            border: none;
            border-radius: 14px;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-dark">
    <div class="container">
        <a class="navbar-brand fw-bold" href="/">
            AI Sentiment Analyzer
        </a>

        <span class="text-white">
            Аналіз текстових відгуків
        </span>
    </div>
</nav>

<div class="container py-5">

    <div class="text-center mb-5">
        <h1 class="main-title">Аналіз тональності тексту</h1>
        <p class="text-secondary">
            Використовуйте штучний інтелект для визначення емоційного забарвлення відгуків.
        </p>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-8">

            <div class="card main-card p-4">
                <h4 class="mb-3">Введіть текст для аналізу</h4>

                <form action="{{ route('analyze') }}" method="POST">
    @csrf

    <textarea
        name="text"
        class="form-control mb-3"
        rows="6"
        placeholder="Напишіть свій відгук тут..."
        required
    >{{ old('text', $originalText ?? '') }}</textarea>

    @error('text')
        <div class="text-danger mb-3">{{ $message }}</div>
    @enderror

    <button type="submit" class="btn analyze-btn w-100 py-2">
        Проаналізувати текст
    </button>
</form>

                
<div class="mt-4 p-3 bg-light rounded">

    <h5>Результат аналізу</h5>

    @if(session('error'))
        <div class="alert alert-danger mt-3">
            {{ session('error') }}
        </div>
    @endif

    @isset($result)
        <div class="alert alert-info mt-3">
            <h5>Тональність: {{ $result }}</h5>

            <p class="mb-0">
                Впевненість моделі: {{ $confidence }}%
            </p>
        </div>

        <p class="text-secondary">
            Аналізований текст:
        </p>

        <p>{{ $originalText }}</p>
    @else
        <p class="text-secondary mb-0">
            Тут буде відображатися результат роботи штучного інтелекту.
        </p>
    @endisset

</div>

            </div>

        </div>
    </div>

    <h3 class="main-title mt-5 mb-3">Статистика аналізів</h3>

    <div class="row g-3">

        <div class="col-md-4">
            <div class="card stat-card p-4">
                <h6 class="text-secondary">Позитивні відгуки</h6>
                <h2 class="text-success">0</h2>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card stat-card p-4">
                <h6 class="text-secondary">Негативні відгуки</h6>
                <h2 class="text-danger">0</h2>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card stat-card p-4">
                <h6 class="text-secondary">Нейтральні відгуки</h6>
                <h2 class="text-primary">0</h2>
            </div>
        </div>

    </div>

    <footer class="text-center text-secondary mt-5">
        AI Sentiment Analyzer © 2026
    </footer>

</div>

</body>
</html>
