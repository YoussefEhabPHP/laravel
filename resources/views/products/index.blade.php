
<!DOCTYPE html>
<html>
<head>
    <title>Products</title>
    <style>
        body {
            font-family: Arial;
            background: #f4f4f4;
            padding: 30px;
        }

        .container {
            max-width: 800px;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 10px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th, td {
            padding: 12px;
            border-bottom: 1px solid #ddd;
            text-align: left;
        }

        a, button {
            padding: 8px 12px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            color: white;
        }

        .add { background: #2563eb; }
        .show { background: #16a34a; }
        .delete { background: #dc2626; }
    </style>
</head>
<body>

<div class="container">
    <h1>Products Management</h1>

    <a href="{{ route('products.create') }}" class="add">
        + Add Product
    </a>

    <table>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Price</th>
            <th>Actions</th>
        </tr>

        @foreach ($products as $product)
            <tr>
                <td>{{ $product['id'] }}</td>
                <td>{{ $product['name'] }}</td>
                <td>{{ number_format($product['price']) }} EGP</td>
                <td>
                    <a href="{{ route('products.details', $product['id']) }}"
                       class="show">Show</a>

                    <form action="{{ route('products.remove', $product['id']) }}"
                          method="POST" style="display:inline">
                        @csrf
                        @method('DELETE')

                        <button type="submit" class="delete">
                            Delete
                        </button>
                    </form>
                </td>
            </tr>
        @endforeach
    </table>
</div>

</body>
</html>
