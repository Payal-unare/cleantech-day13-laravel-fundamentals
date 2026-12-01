<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CleanTech Task Manager</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f7f5; margin: 0; padding: 30px; color: #173D32; }
        .container { max-width: 900px; margin: auto; background: white; padding: 25px; border-radius: 10px; }
        h1 { color: #173D32; }
        a, button { background: #173D32; color: white; padding: 10px 15px; border: none; border-radius: 5px; text-decoration: none; cursor: pointer; }
        input, textarea, select { width: 100%; padding: 10px; margin: 8px 0 16px; box-sizing: border-box; border: 1px solid #ccc; border-radius: 5px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { padding: 12px; border-bottom: 1px solid #ddd; text-align: left; }
        .success { background: #e4f5e9; padding: 12px; margin: 15px 0; color: #176b35; }
        .error { color: #c62828; font-size: 14px; }
    </style>
</head>
<body>
    <div class="container">
        @yield('content')
    </div>
</body>
</html>