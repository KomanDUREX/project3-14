<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>{{ $product->name }}</title>
</head>
<body>
    @if ($product->image)
    <img src="{{ asset('images/products/' . $product->image) }}" 
         alt="{{ $product->name }}" width="300">
@endif

    <h1>{{ $product->name }}</h1>

    <p>Категорія: {{ $product->category->name }}</p>

    <p>Опис: {{ $product->description }}</p>

    <p>Ціна: {{ $product->price }} грн</p>

    <p>
        <a href="{{ route('categories.show', $product->category->id) }}">
            До категорії
        </a>
    </p>

    <p><a href="{{ route('categories.index') }}">До списку категорій</a></p>
</body>
</html>
