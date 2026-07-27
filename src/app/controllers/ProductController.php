<?php

class ProductController extends BaseController
{
    private $productService;
    private $categoryService;

    public function __construct()
    {
        $this->productService = new ProductService();
        $this->categoryService = new CategoryService();
    }

    public function index()
    {
        $user = $_SESSION['user'] ?? null;
        $products = $this->productService->getAllProducts();

        $this->view(
            "products/index.php",
            [
                "user" => $user,
                "products" => $products['data'],
                "leftView" => "products/category.php",
                "categories" => $this->categoryService->getAllCategories()
            ]
        );
    }

    public function productOfCategory($productid)
    {
        $user = $_SESSION['user'] ?? null;
        $products = $this->productService->getAllProductsByCategory($productid);

        $this->view(
            "products/index.php",
            [
                "user" => $user,
                "products" => $products['data'],
                "leftView" => "products/category.php",
                "categories" => $this->categoryService->getAllCategories()
            ]
        );
    }

    public function search($productname)
    {
        $productname = urldecode($productname);

        $user = $_SESSION['user'] ?? null;

        $products = $this->productService->getAllProductByName($productname);

        $this->view(
            "products/index.php",
            [
                "user" => $user,
                "products" => $products['data'],
                "leftView" => "products/category.php",
                "categories" => $this->categoryService->getAllCategories()
            ]
        );
    }

    public function detail($id)
    {
        $user = $_SESSION['user'] ?? null;

        $status = $this->productService->getProductDetail($id);

        if ($status["success"]) {
            $this->view(
                "products/detail.php",
                [
                    "user" => $user,
                    "product" => $status["data"]
                ]
            );
        } else {
            $this->redirect("/products");
        }
    }

    public function manageProducts()
    {
        $user = $_SESSION["user"];

        $products = $this->productService->getProductsOfOwner($user["UserID"], $user["RoleID"]);

        $message = $_SESSION["message"] ?? null;

        unset($_SESSION["message"]);

        if (!$products["success"]) {
            $this->view(
                "products/manage.php",
                [
                    "user" => $user,
                    "products" => [],
                    "error" => $products["message"]
                ]
            );
            return;
        }

        $this->view(
            "products/manage.php",
            [
                "user" => $user,
                "products" => $products["data"],
                "message" => $message
            ]
        );
    }

    public function formAdd()
    {
        $user = $_SESSION["user"];

        $message = $_SESSION["message"] ?? null;

        unset($_SESSION["message"]);

        $this->view(
            "products/add.php",
            [
                "categories" => $this->categoryService->getAllCategories(),
                "user" => $user,
                "message" => $message
            ]
        );
    }

    public function add()
    {
        $user = $_SESSION["user"];

        $data = [
            "categoryId"  => $_POST["categoryId"],
            "productName" => $_POST["productName"],
            "price"       => $_POST["price"],
            "discount"    => $_POST["discount"],
            "description" => $_POST["description"],
            "image"       => $_FILES["image"],
            "stock"       => $_POST["stock"],
            "status"      => $_POST["status"]
        ];

        try {
            $status = $this->productService->addProduct(
                $user["UserID"],
                $user["RoleID"],
                $data
            );
        } catch (UploadException $e) {
            $_SESSION["message"] = $e->getMessage();
            return $this->redirect("/manage-products/add");
        }

        $_SESSION["message"] = $status["message"];

        if (!$status["success"]) {
            return $this->redirect("/manage-products/add");
        }

        $this->redirect("/manage-products");
    }

    public function formEdit($productid)
    {
        $user = $_SESSION["user"];

        $result = $this->productService->getProductDetailForEdit($productid);

        if (!$result["success"]) {
            $_SESSION["message"] = $result["message"];
            $this->redirect("/manage-products");
        }

        $this->view(
            "products/edit.php",
            [
                "user" => $user,
                "categories" => $this->categoryService->getAllCategories(),
                "productdetail" => $result["data"]
            ]
        );
    }

    public function edit($productid)
    {
        $data = [
            "ProductID" => $productid,
            "CategoryID" => $_POST["categoryid"],
            "ProductName" => $_POST["productname"],
            "Price" => $_POST["price"],
            "Discount" => $_POST["discount"],
            "Description" => $_POST["description"],
            "Image" => $_FILES["image"],
            "OldImage" => $_POST["oldimage"],
            "Stock" => $_POST["stock"],
            "Status" => $_POST["status"]
        ];

        $result = $this->productService->editProduct($data);

        $_SESSION["message"] = $result["message"];

        if ($result["success"]) {
            $this->redirect("/manage-products");
        } else {
            $this->redirect("/manage-products/edit/$productid");
        }
    }

    public function delete($productid)
    {
        $result = $this->productService->deleteProduct($productid);

        $_SESSION["message"] = $result["message"];

        $this->redirect("/manage-products");
    }
}
