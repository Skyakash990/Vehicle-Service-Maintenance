<!DOCTYPE html>
<html>
<head>
    <title>403 - Forbidden</title>
    <style>
        body {
            font-family: Arial;
            text-align: center;
            padding: 100px;
            background: #f8f9fa;
        }
        h1 {
            font-size: 80px;
            color: #dc3545;
        }
        p {
            font-size: 20px;
        }
        a {
            display: inline-block;
            margin-top: 20px;
            padding: 10px 20px;
            background: #007bff;
            color: #fff;
            text-decoration: none;
            border-radius: 5px;
        }
    </style>
</head>
<body>

    <h1>403</h1>
    <p>Sorry, you are not authorized to access this page.</p>
    <a href="{{ url('/') }}">Go Home</a>

</body>
</html>