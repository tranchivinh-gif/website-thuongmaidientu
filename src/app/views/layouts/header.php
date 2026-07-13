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
    if (isset($_SESSION["success"])) {
        echo "<script>alert('{$_SESSION['success']}');</script>";
        unset($_SESSION["success"]);
    }
    ?>

    <?php
    $authService = new AuthService();

    $menus = [
        ['name' => 'Trang chủ', 'url' => '/'],
        ['name' => 'Sản phẩm', 'url' => '/products'],
    ];

    if (isset($_SESSION["user"])) {

        if ($authService->hasRole(4)) {
            $menus[] = ['name' => 'Quản lý sản phẩm', 'url' => '/manage-products'];
            $menus[] = ['name' => 'Quản lý đơn hàng', 'url' => '/manage-orders'];
            $menus[] = ['name' => 'Quản lý nhân viên', 'url' => '/manage-employees'];
        } else {
            $menus[] = ['name' => 'Giỏ hàng', 'url' => '/cart'];
        }

        $menus[] = [
            'name' => 'Đăng xuất',
            'url'  => '/logout'
        ];
    } else {

        $menus[] = [
            'name' => 'Đăng nhập',
            'url'  => '/login'
        ];
    }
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