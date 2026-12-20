
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Статистика аналізів</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>

<body style="background: #f4f6fb;">

<nav class="navbar navbar-dark" style="background: #242b45;">
    <div class="container">
        <a class="navbar-brand fw-bold" href="/">
            AI Sentiment Analyzer
        </a>

        <a href="/" class="btn btn-outline-light">
            На головну
        </a>
    </div>
</nav>

<div class="container py-5">

    <h2 class="mb-4">Статистика аналізів</h2>

    <div class="row g-3 mb-4">

        <div class="col-md-3">
            <div class="card border-0 shadow-sm p-3">
                <h6 class="text-secondary">Всього відгуків</h6>
                <h2>{{ $total }}</h2>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-0 shadow-sm p-3">
                <h6 class="text-secondary">Позитивні</h6>
                <h2 class="text-success">{{ $positive }}</h2>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-0 shadow-sm p-3">
                <h6 class="text-secondary">Негативні</h6>
                <h2 class="text-danger">{{ $negative }}</h2>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-0 shadow-sm p-3">
                <h6 class="text-secondary">Нейтральні</h6>
                <h2 class="text-primary">{{ $neutral }}</h2>
            </div>
        </div>

    </div>

    <div class="card border-0 shadow-sm p-4">
        <h5 class="mb-4">Розподіл тональності відгуків</h5>

        <div style="max-width: 450px; margin: auto;">
            <canvas id="sentimentChart"></canvas>
        </div>
    </div>

</div>

<script>
    const ctx = document.getElementById('sentimentChart');

    new Chart(ctx, {
        type: 'doughnut',

        data: {
            labels: ['Позитивні', 'Негативні', 'Нейтральні'],

            datasets: [{
                data: [
                    {{ $positive }},
                    {{ $negative }},
                    {{ $neutral }}
                ],

                backgroundColor: [
                    '#198754',
                    '#dc3545',
                    '#0d6efd'
                ]
            }]
        },

        options: {
            responsive: true,
            plugins: {
                legend: {
                    position: 'bottom'
                }
            }
        }
    });
</script>

</body>
</html>
