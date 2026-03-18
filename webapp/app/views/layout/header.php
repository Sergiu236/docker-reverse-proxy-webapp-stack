<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>WebApp</title>
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: #f0f2f5; color: #333; min-height: 100vh; }
        nav { background: #1a73e8; color: white; padding: 14px 24px; display: flex; justify-content: space-between; align-items: center; }
        nav a { color: white; text-decoration: none; margin-left: 16px; font-weight: 500; }
        nav a:hover { text-decoration: underline; }
        .container { max-width: 900px; margin: 32px auto; padding: 0 16px; }
        .card { background: white; border-radius: 8px; box-shadow: 0 1px 4px rgba(0,0,0,.12); padding: 28px; margin-bottom: 20px; }
        .alert { padding: 12px 16px; border-radius: 4px; margin-bottom: 16px; }
        .alert-error   { background: #fce8e6; color: #c5221f; border-left: 4px solid #c5221f; }
        .alert-success { background: #e6f4ea; color: #137333; border-left: 4px solid #137333; }
        .form-group { margin-bottom: 16px; }
        label { display: block; font-weight: 600; margin-bottom: 6px; }
        input[type=text], input[type=email], input[type=password], textarea {
            width: 100%; padding: 10px 12px; border: 1px solid #dadce0; border-radius: 4px; font-size: 14px;
        }
        input:focus, textarea:focus { outline: none; border-color: #1a73e8; box-shadow: 0 0 0 2px rgba(26,115,232,.2); }
        .btn { display: inline-block; padding: 10px 20px; border: none; border-radius: 4px; font-size: 14px; cursor: pointer; text-decoration: none; font-weight: 600; }
        .btn-primary { background: #1a73e8; color: white; }
        .btn-primary:hover { background: #1557b0; }
        .btn-danger  { background: #d93025; color: white; }
        .btn-danger:hover { background: #a50e0e; }
        .btn-secondary { background: #5f6368; color: white; }
        .btn-secondary:hover { background: #3c4043; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 12px 14px; text-align: left; border-bottom: 1px solid #e8eaed; }
        th { background: #f8f9fa; font-weight: 700; }
        tr:hover td { background: #f1f3f4; }
        .badge { display: inline-block; padding: 2px 8px; border-radius: 12px; font-size: 12px; background: #e8f0fe; color: #1967d2; }
        .ip-banner { background: #e8f0fe; border: 1px solid #c5d8f8; border-radius: 6px; padding: 10px 16px; margin-bottom: 20px; font-size: 13px; color: #1967d2; }
    </style>
</head>
<body>
<nav>
    <strong>WebApp</strong>
    <div>
        <?php if (isset($_SESSION['user_id'])): ?>
            <span>Hello, <?= htmlspecialchars($_SESSION['user_name'] ?? 'User') ?></span>
            <a href="/items">Items</a>
            <a href="/logout">Logout</a>
        <?php else: ?>
            <a href="/login">Login</a>
            <a href="/register">Register</a>
        <?php endif; ?>
    </div>
</nav>
<div class="container">
