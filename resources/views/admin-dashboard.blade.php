<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f0f2f5;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }

        .card {
            background: #fff;
            padding: 50px 70px;
            border-radius: 15px;
            box-shadow: 0 8px 25px rgba(0,0,0,0.15);
            text-align: center;
            max-width: 450px;
            width: 100%;
        }

        .card h1 {
            font-size: 30px;
            color: #333;
            margin-bottom: 20px;
        }

        .card p {
            font-size: 20px;
            color: #555;
            margin-bottom: 30px;
        }

        .btn {
            display: inline-block;
            background-color: #DC3545; /* red for admin */
            color: #fff;
            padding: 12px 30px;
            border-radius: 6px;
            font-weight: bold;
            text-decoration: none;
            transition: background 0.3s;
            border: none;
            cursor: pointer;
        }

        .btn:hover {
            background-color: #a71d2a;
        }
    </style>
</head>
<body>
    <div class="card">
        <h1>Welcome, Admin!</h1>
        <p>You are Logged in as an Admin!</p>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="btn">Logout</button>
        </form>
    </div>
</body>
</html>