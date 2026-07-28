<?php

class MenuHelper
{
    public static function getMenus()
    {
        $menus = [
            ['name' => 'Trang chủ', 'url' => '/'],
            ['name' => 'Sản phẩm', 'url' => '/products'],
        ];

        if (isset($_SESSION["user"])) {

            if ($_SESSION["user"]["RoleID"] == 2) {
                $menus[] = ['name' => 'Quản lý sản phẩm', 'url' => '/manage-products'];
                $menus[] = ['name' => 'Quản lý đơn hàng', 'url' => '/manage-orders'];
            } elseif ($_SESSION["user"]["RoleID"] == 3) {
                $menus[] = ['name' => 'Đơn hàng của tôi', 'url' => '/my-orders'];
                $menus[] = ['name' => 'Giỏ hàng', 'url' => '/cart'];
                $menus[] = ['name' => 'Tài khoản của tôi', 'url' => '/my-account'];
            } else {
                $menus[] = ['name' => 'Quản trị tối cao', 'url' => '/admin'];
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

        return $menus;
    }
}
