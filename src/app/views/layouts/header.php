<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Index</title>
    <link rel="stylesheet" href="/public/css/style.css">
</head>

<body>
    <?php
    $menus = [
        [
            'name' => 'Trang chủ',
            'url'  => '/'
        ],
        [
            'name' => 'Sản phẩm',
            'url'  => '/products'
        ],
        [
            'name' => 'Đăng nhập',
            'url'  => '/login'
        ]
    ];
    ?>

    <div class="container">
        <div class="header">
            <div class="nav">
                <ul>
                    <?php foreach ($menus as $menu): ?>
                    <li>
                        <a href="<?= $menu['url'] ?>">
                            <?= $menu['name'] ?>
                        </a>
                    </li>
                    <?php endforeach; ?>
                </ul>
            </div>

            <div class="search">
                <form action="/search" method="GET">
                    <input type="search" name="txtsearch">
                    <button type="submit">Tìm kiếm</button>
                </form>
            </div>
        </div>