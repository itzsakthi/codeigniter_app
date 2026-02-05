<!DOCTYPE html>
<html>
<head>
    <title><?= esc($title ?? 'Dashboard') ?></title>
    <link rel="stylesheet" href="/assets/css/app.css">

    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
        }
        .container {
            display: flex;
        }
        .sidebar {
            width: 240px;
            background: #1f2937;
            color: #e5e7eb;
            min-height: 100vh;
            color: #fff;
        }
        
        .sidebar a {
            color: #e5e7eb;
            text-decoration: none;
            display: block;
            padding: 10px 15px;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: #374151;
        }

        .content {
            flex: 1;
            padding: 20px;
        }
        .menu a {
            display: block;
            padding: 12px 16px;
            color: #cbd5e1;
            text-decoration: none;
        }
        .menu a.active,
        .menu a:hover {
            background: #334155;
            color: #fff;
        }
        .menu-title {
            padding: 15px;
            font-weight: bold;
            border-bottom: 1px solid #334155;
        }
    </style>
</head>
<body>

<div class="container">
    <?= $this->include('partials/sidebar') ?>

    <div class="content">
        <?= $this->renderSection('content') ?>
    </div>
</div>

</body>
</html>
