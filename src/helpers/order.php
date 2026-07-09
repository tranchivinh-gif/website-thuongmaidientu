<?php

include_once __DIR__ . "/../controller/CartCtrl.php";
include_once __DIR__ . "/../controller/ProductCtrl.php";
include_once __DIR__ . "/../controller/OrderCtrl.php";
include_once __DIR__ . "/../controller/OrderDetailCtrl.php";
include_once __DIR__ . "/../controller/PaymentCtrl.php";
include_once __DIR__ . "/../controller/RequestCtrl.php";

// hàm tạo hóa đơn và chi tiết hóa đơn
function handleOrder()
{
    $cartCtrl = new CartCtrl();
    $productCtrl = new ProductCtrl();
    $orderCtrl = new OrderCtrl();
    $orderdetailCtrl = new OrderDetailCtrl();
    $paymentCtrl = new PaymentCtrl();

    // lấy mã giỏ hàng của người dùng bằng id
    $cartID = $cartCtrl->getCartByUserID($_SESSION["user"]["UserID"]);

    // kiểm tra chọn sản phẩm chưa
    checkSelectedProduct();

    // kiểm tra thông tin giao hàng
    $infoUser = checkUser();

    // kiểm tra số lượng tồn trong kho
    checkStockValidation($_POST["selected"], $_POST["quantity"], $productCtrl);

    // tạo mới đơn hàng
    $orderID = createNewOrder($infoUser, $orderCtrl);

    // tạo thanh toán
    if ($_POST["paymentMethod"] === "bank") {
        createNewPayment($orderID, $paymentCtrl);
    }

    // tạo mới các chi tiết hóa đơn
    createNewOrderDetail($orderID, $cartCtrl, $cartID, $productCtrl, $orderdetailCtrl);

    // tính số sản phẩm còn trong giỏ hàng
    $count = $cartCtrl->countItem($cartID["CartID"]);

    // điều hướng sau khi hoàn tất
    ridect($count, $cartID, $cartCtrl);
}

// kiểm tra chọn sản phẩm
function checkSelectedProduct()
{
    if (!isset($_POST["selected"])) {
        echo '<script>
                    alert("Vui lòng chọn ít nhất 1 sản phẩm!");
                    window.location.href="?page=cart";
                </script>';
        exit();
    }
}

// hàm tạo mới đơn hàng
function createNewOrder($infoUser, $orderCtrl)
{
    $data = [
        "userid" => $_SESSION["user"]["UserID"],
        "orderdate" => date("Y-m-d H:i:s"),
        "total" => (float) str_replace(['.', ',', ' VNĐ', 'VNĐ'], '', $_POST["totalPrice"]),
        "status" => "pending",
        "shippingaddress" => $infoUser["Address"],
        "note" => $_POST["txtnote"]
    ];

    // tạo mới đơn hàng
    $orderID = $orderCtrl->createNewOrder($data);

    if (!$orderID) {
        echo 'Lỗi tạo mới đơn đặt hàng!';
        return false;
    }

    return $orderID;
}

// hàm tạo thanh toán
function createNewPayment($orderID, $paymentCtrl)
{
    $data = [
        "orderid" => $orderID,
        "paymentmethod" => $_POST["paymentMethod"],
        "amount" => (float) str_replace(
            ['.', ',', ' VNĐ', 'VNĐ', ' '],
            '',
            $_POST["totalPrice"]
        ),
        "paymentdate" => date("Y-m-d H:i:s"),
        "status" => "Processing"
    ];
    $result = $paymentCtrl->createNewPayment($data);

    if (!$result) {
        echo '<script>
                    alert("tạo thanh toán thất bại!");
                </script>';
        exit();
    }
}

// hàm tạo chi tiết đơn hàng
function createNewOrderDetail($orderID, $cartCtrl, $cartID, $productCtrl, $orderdetailCtrl)
{
    foreach ($_POST["selected"] as $productID => $value) {

        // đóng gói dữ liệu theo từng sản phẩm đc tick chọn
        $data = [
            "orderid"   => $orderID,
            "productid" => $productID,
            "quantity"  => $_POST["quantity"][$productID],
            "unitprice" => $_POST["price"][$productID],
            "discount"  => 0 // hoặc lấy từ form nếu có
        ];

        // xử lý theo từng sản phẩm
        processOrder($productCtrl, $orderdetailCtrl, $cartCtrl, $cartID, $data);
    }
}

// hàm xử lý đơn hàng
function processOrder($productCtrl, $orderdetailCtrl, $cartCtrl, $cartID, $data)
{
    $productID = $data["productid"];

    // tạo chi tiết đơn hàng
    $orderdetailCtrl->createOrderDetail($data);

    // cập nhật tồn kho
    $productCtrl->updateStockProductByID($productID,  $_POST["quantity"][$productID]);

    // xóa sản phẩm đó khỏi giỏ hàng
    $cartCtrl->deleteItemInCart($cartID["CartID"], $productID);
}

// hàm chuyển hướng sau khi hoàn tất đặt hàng
function ridect($count, $cartID, $cartCtrl)
{
    // nếu còn sản phẩm trong giỏ hàng
    if ($count["count"] > 0) {
        echo '<script>
                    alert("Đặt hàng thành công!");
                    window.location.href="?page=cart";
                </script>';
        exit();
    } else {
        // nếu hết sản phẩm -> xóa giỏ hàng
        $cartCtrl->deleteCart($cartID["CartID"]);
        echo '<script>
                    alert("Đặt hàng thành công!");
                    window.location.href="?page=home";
                </script>';
        exit();
    }
}

// hàm render các hóa đơn của khách hàng (chỉ lấy những đơn hàng chưa hoàn thành)
function renderOrdersByUser($userid)
{
    $orderCtrl = new OrderCtrl();
    $response = $orderCtrl->getAllOrderByUserID($userid);

    // kiểm tra có dữ liệu không
    if (!$response["success"]) {
        echo "<tr><td colspan='5'>" . $response["message"] . "</td></tr>";
        return;
    }

    $orders = $response["orderlist"];

    foreach ($orders as $order) {

        echo "<tr>";
        echo "<td>" . $order["OrderID"] . "</td>";
        echo "<td>" . $order["OrderDate"] . "</td>";
        echo "<td>" . $order["ShippingAddress"] . "</td>";
        echo "<td>" . number_format($order["Total"]) . " VNĐ</td>";
        echo "<td>
                <a href='?page=order-detail&orderid=" . $order["OrderID"] . "'>Chi tiết</a>
              </td>";
        echo "</tr>";
    }
}

// hàm kiểm tra trạng thái của tất cả chi tiết đơn hàng của 1 đơn hàng
function checkStatusOfOrderDetail($orderid)
{
    $orderDetailCtrl = new OrderDetailCtrl();

    $response = $orderDetailCtrl->getAllOrderDetailByOrderID($orderid);

    // duyệt từng chi tiết đơn hàng và kiểm tra
    foreach ($response["orderdetaillist"] as $item) {
        if ($item["Status"] != "completed" && $item["Status"] != "cancel") {
            return false;
        }
    }

    return true;
}

// hàm cập nhật trạng thái của bảng order khi đã hoàn thành hết đơn hàng đó
function updateStatusOfOrder($orderid)
{
    // gọi hàm kiểm tra từng hóa đơn
    if (checkStatusOfOrderDetail($orderid)) {

        $orderCtrl = new OrderCtrl();

        // cập nhật trạng thái hoàn thành của bảng Order
        if ($orderCtrl->updateStatusOrderOfUserID($_SESSION["user"]["UserID"], $orderid)) {
            echo '<script>
                alert("Bạn đã hoàn thành đơn hàng này!");
                window.location.href="?page=myorder";
            </script>';
        }
    }
}

// hàm render chi tiết đơn hàng của 1 đơn hàng
function renderOrderDetail($orderid)
{
    $orderDetailCtrl = new OrderDetailCtrl();

    $response = $orderDetailCtrl->getAllOrderDetailByOrderID($orderid);

    if (!$response["success"]) {
        echo "<tr><td colspan='4'>" . $response["message"] . "</td></tr>";
        return;
    }

    // xử lý sự thay đổi trạng thái trong chi tiết hóa đơn ở trang khách hàng
    handleChangeStatusOfOrderDetailByCustomer();

    foreach ($response["orderdetaillist"] as $item) {
        echo "<tr>";
        echo "<td>{$item["ProductName"]}</td>";
        echo "<td>{$item["Quantity"]}</td>";

        echo "<td>"
            // hiển thị nút thao tác tương ứng với các trạng thái
            . renderOrderDetailAction(
                $item["Status"],
                $orderid,
                $item["ProductID"],
                $item["Quantity"],
                $item["UnitPrice"]
            )
            . "</td>";
        echo "</tr>";
    }
}

// hàm xử lý cập nhật trạng thái nhận hàng hay trả hàng của khách hay hủy
function handleChangeStatusOfOrderDetailByCustomer()
{
    // thay đổi nút select thì kích hoạt
    if (isset($_POST["status"]) && $_POST["status"] !== "") {
        redictReturnOfOrder();
    }
}

// hàm xử lý redict 
function redictReturnOfOrder()
{
    $orderDetailCtrl = new OrderDetailCtrl();
    $productCtrl = new ProductCtrl();
    $orderCtrl = new OrderCtrl();

    // nếu bấm nút hủy
    if ($_POST["status"] == "cancel") {

        // cập nhật trạng thái chi tiết đơn hàng đó
        if ($orderDetailCtrl->updateStatusOfOrderDetail($_POST["status"], $_POST["orderid"], $_POST["productid"])) {

            // cập nhật lại số lượng sản phẩm tồn kho
            $productCtrl->updateQualityOfProduct($_POST["productid"], $_POST["quality"]);

            // tính lại tiền cho bảng order
            $orderCtrl->updateTotalOfOrder($_POST["orderid"], $_POST["productid"]);

            echo '<script>
                window.location.href="?page=order-detail&orderid=' . $_POST["orderid"] . '";
            </script>';
        } else {
            echo '<script>
                alert("có lỗi!");
            </script>';
        }
    }

    // nếu bấm nút hoàn hàng
    if ($_POST["status"] == "return") {
        echo '<script>
                window.location.href="?page=return&orderid=' . $_POST["orderid"] . '&productid=' . $_POST["productid"] . '";
            </script>';
    }

    // nếu bấm nút đã nhận
    if ($_POST["status"] == "completed") {

        // cập nhật trạng thái chi tiết đơn hàng đó
        if ($orderDetailCtrl->updateStatusOfOrderDetail($_POST["status"], $_POST["orderid"], $_POST["productid"])) {
            echo '<script>
                window.location.href="?page=order-detail&orderid=' . $_POST["orderid"] . '";
            </script>';
        } else {
            echo '<script>
                alert("có lỗi!");
            </script>';
        }
    }

    // kiểm tra và cập nhật trạng thái của bảng Order sau khi thực hiện các thao tác trên
    updateStatusOfOrder($_POST["orderid"]);
}

// Hàm upload ảnh hoàn hàng
function uploadReturnImage()
{
    $folder = "./img/return_img/";

    $file = $_FILES["txtimg"];

    $allow = ["jpg", "jpeg", "png", "webp"];

    $ext = strtolower(pathinfo($file["name"], PATHINFO_EXTENSION));

    // Kiểm tra định dạng
    if (!in_array($ext, $allow)) {
        return false;
    }

    // Tạo tên ảnh mới
    $imageName = time() . "." . $ext;

    $path = $folder . $imageName;

    // Upload ảnh
    if (move_uploaded_file($file["tmp_name"], $path)) {
        return $imageName;
    }

    return false;
}

// hàm xử lý hoàn hàng cho khách hàng
function handleReturnOfOrder()
{
    if (isset($_POST["btnreturn"])) {

        // Upload ảnh
        $image = uploadReturnImage();

        if ($image == false) {
            echo "Upload ảnh thất bại!";
            return;
        }

        $data = [
            "userid" => $_SESSION["user"]["UserID"],
            "orderid" => $_GET["orderid"],
            "productid" => $_GET["productid"],
            "title" => "return",
            "content" => $_POST["txtcontent"],
            "image" => $image
        ];

        $requestCtrl = new Request();

        // khách hàng tạo mới yêu cầu
        if ($requestCtrl->createNewRequest($data)) {

            $orderDetailCtrl = new OrderDetailCtrl();

            // cập nhật trạng thái chi tiết đơn hàng đó
            if ($orderDetailCtrl->updateStatusOfOrderDetail('requested', $data["orderid"], $data["productid"])) {
                echo '<script>
                        window.location.href="?page=order-detail&orderid=' . $data["orderid"] . '";
                    </script>';
            }
        }
    }
}

// hàm render nút dựa vào trạng thái của các chi tiết đơn hàng
function renderOrderDetailAction($status, $orderid, $productid, $quality, $UnitPrice)
{
    switch ($status) {

        case "cancel":
            return '
            <button disabled>
                Đã hủy
            </button>';

        case "pending":
            return '
            <form method="POST">
                <input type="hidden" name="orderid" value="' . $orderid . '">
                <input type="hidden" name="productid" value="' . $productid . '">
                <input type="hidden" name="quality" value="' . $quality . '">
                <input type="hidden" name="status" value="cancel">

                <button type="submit">
                    Hủy
                </button>
            </form>';

        case "shipping":
            return '
            <form method="POST" style="display:inline">
                <input type="hidden" name="orderid" value="' . $orderid . '">
                <input type="hidden" name="productid" value="' . $productid . '">
                <input type="hidden" name="status" value="completed">

                <button type="submit" onclick="return confirm(\'Sau khi xác nhận, bạn sẽ không thể hoàn hàng nữa! Đồng ý chứ?\')">
                    Đã nhận
                </button>
            </form>

            <form method="POST" style="display:inline">
                <input type="hidden" name="orderid" value="' . $orderid . '">
                <input type="hidden" name="productid" value="' . $productid . '">
                <input type="hidden" name="status" value="return">

                <button type="submit">
                    Hoàn hàng
                </button>
            </form>';

        case "return":
            return '
            <button disabled>
                Đang hoàn hàng
            </button>';

        case "unreturn":
            return '
            <button disabled>
                Yêu cầu bị từ chối
            </button>';

        case "requested":
            return '
            <button disabled>
                Đang duyệt yêu cầu
            </button>';

        case "completed":
            return '
            <button disabled>
                Hoàn thành
            </button>';

        default:
            return "-";
    }
}

// hàm render đơn hàng cho shop để quản lý
function renderOrderList($shopid)
{
    $orderCtrl = new OrderCtrl();
    $result = $orderCtrl->getAllOrderByShopID($shopid);

    if (!$result["success"]) {
        echo "
            <tr>
                <td colspan='6'>" . $result["message"] . "</td>
            </tr>
        ";
        return;
    }

    foreach ($result["orderlist"] as $order) {
        echo "
        <tr>
            <td>{$order["OrderID"]}</td>
            <td>{$order["OrderDate"]}</td>
            <td>{$order["UserID"]}</td>
            <td>" . number_format($order["Total"]) . " VNĐ</td>
            <td>
                <a href='?page=orderdetail-manager&orderid={$order["OrderID"]}'>
                    Xem chi tiết
                </a>
            </td>
        </tr>
        ";
    }
}

// render chi tiết đơn hàng của shop để quản lý
function renderOrderDetailList($orderid, $shopid)
{
    $orderCtrl = new OrderCtrl();
    $result = $orderCtrl->getOrderDetailByOrderID($orderid, $shopid);

    if (!$result["success"]) {
        echo "
        <tr>
            <td colspan='3'>{$result["message"]}</td>
        </tr>
        ";
        return;
    }

    foreach ($result["orderdetail"] as $item) {

        $paymentCtrl = new PaymentCtrl();
        $isPaid = $paymentCtrl->getPaymentByOrderID($item["OrderID"]);

        echo '<tr>';

        echo '<td>' . $item["ProductName"] . '</td>';
        echo '<td>' . $item["ShippingAddress"] . '</td>';

        echo '<td>';
        echo ($isPaid["IsPaid"] == 1 ? 'Đã thanh toán' : 'Chưa thanh toán');
        echo '</td>';

        echo '<td>';

        // đơn hàng ở trạng thái có yêu cầu của khách hàng
        if ($item["Status"] == "requested") {
            echo '<form action="?page=handlerequest" method = "POST">';
            echo '<input type="hidden" name="orderid" value="' . $item["OrderID"] . '">';
            echo '<input type="hidden" name="productid" value="' . $item["ProductID"] . '">';
            echo  '<button name = "btnrequest">xử lý yêu cầu</button>';

            echo  '</form>';
        } else {
            echo '<form method="POST" action="?page=orderdetail-manager&orderid=' . $item["OrderID"] . '">';

            echo '<input type="hidden" name="orderid" value="' . $item["OrderID"] . '">';
            echo '<input type="hidden" name="productid" value="' . $item["ProductID"] . '">';

            echo '<select name="status" ' . ($item["Status"] == "unreturn" || $item["Status"] == "completed" ? 'disabled' : '') . ' onchange=\'if(confirm("Xác nhận đổi trạng thái?")) this.form.submit(); else location.reload();\'>';

            echo '<option disabled value="pending" ' . ($item["Status"] == "pending" ? 'selected' : '') . '>Chờ xử lý</option>';
            echo '<option value="shipping" ' . ($item["Status"] == "cancel" || $item["Status"] == "return" || $item["Status"] == "unreturn" || $item["Status"] == "requested" ? 'disabled' : '') . ' ' . ($item["Status"] == "shipping" ? 'selected' : '') . '>Giao hàng</option>';
            echo '<option value="return" ' . ($item["Status"] == "cancel" || $item["Status"] == "unreturn" || $item["Status"] == "completed" || $item["Status"] == "pending" || $item["Status"] == "shipping" ? 'disabled' : '') . ' ' . ($item["Status"] == "return" ? 'selected' : '') . '>Đang hoàn hàng</option>';
            echo '<option value="completed"' . ($item["Status"] == "cancel" || $item["Status"] == "completed" || $item["Status"] == "pending" || $item["Status"] == "shipping" ? 'disabled' : '') . ' ' . ($item["Status"] == "completed" ? 'selected' : '') . '>Hoàn thành</option>';
            echo '<option disabled value="cancel" ' . ($item["Status"] == "cancel" ? 'selected' : '') . '>Đã hủy</option>';

            echo '</select>';

            echo '</form>';
        }


        echo '</td>';

        echo '</tr>';
    }
}

// hàm xử lý trạng thái của chi tiết đơn hàng khi thay đổi
function handleChangeStatusOfOrderDetail()
{
    $orderdetailCtrl = new OrderDetailCtrl();

    // xử lý khi bấm xử lý yêu cầu với đơn hàng có yêu cầu
    if (isset($_POST["btnrequest"])) {
        echo '<script>
                window.location.href="?page=orderdetail-manager&&orderid=' . $_POST["orderid"] . '";
            </script>';
    }

    if (!isset($_POST["status"])) {
        return;
    }

    if ($_POST["status"] == "completed") {
        // tính lại tiền cho bảng order
        $orderCtrl = new OrderCtrl();
        $orderCtrl->updateTotalOfOrder($_POST["orderid"], $_POST["productid"]);
    }

    // cập nhật trạng thái tương ứng
    $orderdetailCtrl->updateStatusOfOrderDetail(
        $_POST["status"],
        $_POST["orderid"],
        $_POST["productid"]
    );

    echo '<script>
            window.location.href="?page=orderdetail-manager&&orderid=' . $_POST["orderid"] . '";
        </script>';
}
