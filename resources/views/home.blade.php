<!DOCTYPE html>
<html>
<head>
    <title>Home Page</title>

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

        .hero {
            height: 90vh;
            display: flex;
            justify-content: center;
            align-items: center;
            flex-direction: column;
            text-align: center;
        }

        .hero h1 {
            font-size: 50px;
            color: #333;
        }

        .hero p {
            font-size: 20px;
            color: #666;
            margin-top: 10px;
        }

        .btn {
            margin-top: 20px;
            padding: 12px 25px;
            background-color: #3490dc;
            color: white;
            text-decoration: none;
            border-radius: 8px;
            font-size: 18px;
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
    </div>

    <div class="hero">
        <h1>Welcome to My Laravel Website</h1>
        <p>This is a simple styled home page using Blade.</p>

        <a href="/user" class="btn">View User</a>
    </div>

</body>
</html>