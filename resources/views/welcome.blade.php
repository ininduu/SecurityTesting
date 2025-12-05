<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Awal - PenSiS</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 0;
            background-image: url('images/bg.jpg');
            background-size: cover; 
            background-position: center; 
            background-repeat: no-repeat; 
            background-attachment: fixed; 
            color: #fff;
            min-height: 100vh;
            display: flex;
            justify-content: center; 
            align-items: center; 
        }

        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.4); 
            z-index: -1; 
        }

        .container {
            max-width: 550px; 
            min-height: 300px;
            margin: 0;
            text-align: center;
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(8px); 
            padding: 50px 40px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
            border-radius: 15px;
            border: 1px solid rgba(255, 255, 255, 0.5); 
            color: #333;
        }
        
        .container h1 {
            margin-bottom: 15px;
            font-size: 3.5em; 
            color: #333;
            font-weight: 700;
            letter-spacing: 1px;
            text-shadow: none;
        }
        .container p {
            font-size: 1.3em; 
            margin-bottom: 40px; 
            color: #555;
            font-weight: 400;
        }

        .btn {
            display: inline-block;
            margin: 10px;
            padding: 15px 35px; 
            font-size: 1.1em; 
            font-weight: 600;
            border-radius: 30px; 
            text-decoration: none;
            cursor: pointer;
            transition: all 0.3s ease; 
            
            color: white;
            background-color: #007bff; 
            border: 2px solid #007bff;
            box-shadow: 0 4px 10px rgba(0, 123, 255, 0.4);
        }
        
        .btn:hover {
            background-color: #0056b3;
            border-color: #0056b3;
            transform: translateY(-2px); 
            box-shadow: 0 6px 15px rgba(0, 123, 255, 0.6);
        }

        .btn:focus {
            outline: 2px solid #ffc107; 
            outline-offset: 2px;
        }
        
        .footer {
            margin-top: 40px;
            padding-top: 20px;
            border-top: 1px solid rgba(0, 0, 0, 0.1);
            color: #777;
            font-size: 0.9em;
            opacity: 1;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Selamat Datang di Website Pensis</h1>
        <p>Untuk mengakses fitur lengkap, silakan pilih Login atau Register</p>
        
        <a href="/login" class="btn">Login</a>
        <a href="/register" class="btn">Register</a>

        <div class="footer">
            <p>© 2024 Kelompok 2. All Rights Reserved.</p>
        </div>
    </div>
</body>
</html>