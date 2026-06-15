<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Menu</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f4f6f9;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }

        .menu-container {
            background: #fff;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            width: 300px;
        }

        .menu-title {
            text-align: center;
            margin-bottom: 20px;
            color: #333;
        }

        ul {
            list-style: none;
        }

        ul li {
            margin-bottom: 12px;
        }

        ul li a {
            display: block;
            text-decoration: none;
            background: #4f46e5;
            color: white;
            padding: 12px 15px;
            border-radius: 8px;
            transition: 0.3s;
            font-weight: bold;
        }

        ul li a:hover {
            background: #3730a3;
            transform: translateX(5px);
        }
    </style>
</head>

<body>
    <div class="menu-container">
        <h2 class="menu-title">Management System</h2>

        <ul>
            <li><a href="{{ route('users.index') }}">👤 Users</a></li>
            <li><a href="{{ route('products.index') }}">📦 Products</a></li>
            <li><a href="{{ route('categories.index') }}">📂 Categories</a></li>
            <li><a href="{{ route('movies.index') }}">🎬 Movies</a></li>
            <li><a href="{{ route('customers.index') }}">🛒 Customers</a></li>
        </ul>
    </div>
</body>
</html>