<!DOCTYPE html>
<html>
<head>
    <title>Product Page</title>

    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background-color: #f4f6f9;
        }

        .navbar {
            background-color: #3490dc;
            padding: 15px;
            text-align: center;
        }

        .navbar a {
            color: white;
            text-decoration: none;
            margin: 0 15px;
            font-size: 18px;
        }

        .container {
            width: 90%;
            margin: 40px auto;
        }

        h1 {
            text-align: center;
            color: #333;
            margin-bottom: 30px;
        }

        .products {
            display: flex;
            gap: 20px;
            justify-content: center;
            flex-wrap: wrap;
        }

        .card {
            background: white;
            width: 250px;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
            text-align: center;
        }

        .card img {
            width: 100%;
            border-radius: 10px;
        }

        .card h2 {
            color: #333;
            margin: 15px 0 10px;
        }

        .price {
            color: #3490dc;
            font-size: 20px;
            font-weight: bold;
        }

        .btn {
            display: inline-block;
            margin-top: 15px;
            padding: 10px 20px;
            background-color: #3490dc;
            color: white;
            text-decoration: none;
            border-radius: 6px;
        }

        .btn:hover {
            background-color: #2779bd;
        }
    </style>
</head>
<body>

    <div class="navbar">
        <a href="/">Home</a>
        <a href="/user">User</a>
        <a href="/about">About</a>
        <a href="/product">Product</a>
    </div>

    <div class="container">
        <h1>Our Products</h1>

        <div class="products">

            <div class="card">
                <img src="https://via.placeholder.com/250" alt="Product">
                <h2>Laptop</h2>
                <p class="price">$800</p>
                <a href="#" class="btn">Buy Now</a>
            </div>

            <div class="card">
                <img src="https://via.placeholder.com/250" alt="Product">
                <h2>Smartphone</h2>
                <p class="price">$500</p>
                <a href="#" class="btn">Buy Now</a>
            </div>

            <div class="card">
                <img src="https://via.placeholder.com/250" alt="Product">
                <h2>Headphone</h2>
                <p class="price">$120</p>
                <a href="#" class="btn">Buy Now</a>
            </div>

        </div>
    </div>

</body>
</html>