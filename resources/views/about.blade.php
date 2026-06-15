<!DOCTYPE html>
<html>
<head>
    <title>About Page</title>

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
            max-width: 800px;
            margin: 60px auto;
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }

        h1 {
            color: #333;
            text-align: center;
        }

        p {
            color: #555;
            font-size: 18px;
            line-height: 1.8;
        }

        .team {
            margin-top: 30px;
        }

        .member {
            background-color: #eef4ff;
            padding: 15px;
            margin-top: 10px;
            border-radius: 8px;
        }
    </style>
</head>
<body>

    <div class="navbar">
        <a href="/">Home</a>
        <a href="/user">User</a>
        <a href="/about">About</a>
    </div>

    <div class="container">
        <h1>About Us</h1>

        <p>
            Welcome to our Laravel website. This project is created to learn
            Laravel Blade templates, routing, and styling.
        </p>

        <p>
            We use Laravel framework to build simple and modern web applications.
        </p>

        <div class="team">
            <h2>Our Team</h2>

            <div class="member">
                <strong>Name:</strong> John Doe
            </div>

            <div class="member">
                <strong>Role:</strong> Web Developer
            </div>
        </div>
    </div>

</body>
</html>