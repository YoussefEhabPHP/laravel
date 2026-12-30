
<!DOCTYPE html>
<html>
<head>
    <title>Product Details</title>
</head>
<body>
    <h1>Product Details</h1>

    <p>ID: {{ $product['id'] }}</p>
    <p>Name: {{ $product['name'] }}</p>
    <p>Price: {{ $product['price'] }} EGP</p>

    <a href="{{ route('products.page') }}">Back to Products</a>
</body>
</html>
