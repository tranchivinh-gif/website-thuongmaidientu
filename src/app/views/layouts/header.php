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
    $menus = MenuHelper::getMenus();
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
                <form id="searchForm" onsubmit="searchProduct(event)">
                    <input type="search" id="txtsearch" name="txtsearch" required placeholder="Nhập tên sản phẩm...">
                    <button type="submit">Tìm kiếm</button>
                </form>
            </div>
        </div>