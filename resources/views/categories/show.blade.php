<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>{{ $category->name }}</title>
</head>
<body>
    <h1>{{ $category->name }}</h1>

    <p>{{ $category->description }}</p>

    <h2>Товари в цій категорії</h2>

    <ul>
        @foreach ($category->products as $product)
            <li>
                <a href="{{ route('products.show', $product->id) }}">
                    {{ $product->name }} – {{ $product->price }} грн
                </a>
            </li>
        @endforeach
    </ul>

    <p><a href="{{ route('categories.index') }}">Назад до списку категорій</a></p>
</body>
</html>
