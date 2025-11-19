<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Каталог товаров</title>
    @vite(['resources/css/app.css', 'resource/js/app.js'])
</head>

<body>
    <h1>Каталог товаров</h1>
    <p>{{$buyer->user->name}}</p>
    <p>{{$buyer->address}}</p>
    <a class="LinkToCreate" href="{{route('products.create')}}">Создать новый продукт</a>
    <div class="container">
    @foreach($categories as $category)
    <div class="categoriesProduct">
        <h2>{{$category->name}}</h2>
        @foreach($category->products as $product)
        <div class="card">
            <p>{{$product->name}}</p>
            <p>{{$product->description}}</p>
            <p>{{$product->price}} &#8381</p>
            <p>Доступно: {{$product->count}}</p>
            <p>Категория: {{$product->category->name}}</p>
            <br>
            <form method="post" action="{{route('products.destroy', $product->id)}}">
                @csrf
                @method('delete')
                <input type="submit" value="Удалить">
            </form>
            <a href="{{ route('products.show', $product->id) }}">Ссылка на продукт</a>
        </div>
        @endforeach
        </div>
    @endforeach

    </div>
</body>

</html>

<style>
    .LinkToCreate {
        display: flex;
        align-items: center;
        justify-content: center;
        color: black;
        font-size: 18px;
        text-decoration: none;
        width: 200px;
        height: 40px;
        background-color: white;
    }

    .card a {
        display: flex;
        align-items: center;
        justify-content: center;
        color: black;
        font-size: 18px;
        text-decoration: none;
        width: 150px;
        height: 24px;
        background-color: white;
        margin-top: 20px;
    }
    .categoriesProduct{
        display: flex;
        flex-direction: column;
    }
</style>