<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>404 · Страница не найдена</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=cinzel:600,700|eb-garamond:400,500&display=swap" rel="stylesheet" />
    <style>
        body{margin:0;min-height:100vh;display:flex;align-items:center;justify-content:center;
             background:#0d0b07;color:#ded3ba;font-family:'EB Garamond',serif;text-align:center;padding:2rem;}
        .code{font-family:'Cinzel',serif;font-size:5rem;color:#e7cd84;letter-spacing:0.1em;margin:0;}
        h1{font-family:'Cinzel',serif;font-size:1.6rem;color:#c8a44d;margin:0.5rem 0 1rem;}
        p{color:#9b8f73;font-size:1.1rem;margin-bottom:2rem;}
        a{display:inline-block;padding:0.6rem 1.6rem;border:1px solid #c8a44d;color:#e7cd84;
          text-decoration:none;font-family:'Cinzel',serif;font-size:0.85rem;letter-spacing:0.05em;border-radius:0.25rem;}
        a:hover{background:#1a1610;}
        hr{border:none;border-top:1px solid #4a3f29;max-width:120px;margin:1.5rem auto;}
    </style>
</head>
<body>
    <div>
        <p class="code">404</p>
        <hr>
        <h1>Страница не найдена</h1>
        <p>Похоже, этот путь ведёт в Бездну.</p>
        <a href="{{ url('/') }}">← На главную</a>
    </div>
</body>
</html>
