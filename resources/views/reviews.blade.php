
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Історія аналізів</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body style="background: #f4f6fb;">

<nav class="navbar navbar-dark" style="background: #242b45;">
    <div class="container">
        <a class="navbar-brand fw-bold" href="/">AI Sentiment Analyzer</a>
        <a href="/" class="btn btn-outline-light">На головну</a>
    </div>
</nav>

<div class="container py-5">

    <h2 class="mb-4">Історія аналізів</h2>

    <div class="card border-0 shadow-sm">
        <div class="card-body">

            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Текст відгуку</th>
                            <th>Тональність</th>
                            <th>Модель</th>
                            <th>Впевненість</th>
                            <th>Дата</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($reviews as $review)
                            <tr>
                                <td>{{ $review->id }}</td>
                                <td>{{ $review->review_text }}</td>
                                <td>
                                    @if($review->sentiment == 'Позитивний')
                                        <span class="badge bg-success">Позитивний</span>
                                    @elseif($review->sentiment == 'Негативний')
                                        <span class="badge bg-danger">Негативний</span>
                                    @else
                                        <span class="badge bg-primary">Нейтральний</span>
                                    @endif
                                </td>
                                <td>{{ $review->model_label }}</td>
                                <td>{{ $review->confidence }}%</td>
                                <td>{{ $review->created_at->format('d.m.Y H:i') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center">
                                    Історія аналізів поки порожня.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>

        </div>
    </div>

</div>

</body>
</html>
