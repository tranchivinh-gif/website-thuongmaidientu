<?php

include_once __DIR__ . "/../controller/RequestCtrl.php";

// hàm render trang các yêu cầu của khách hàng
function renderCustomerRequestByOrderID($orderid, $productid)
{
    $requestCtrl = new RequestCtrl();

    $result = $requestCtrl->getCustomerRequestByOrderID($orderid, $productid);

    // check success
    if (!$result["success"]) {
        echo "<tr><td colspan='8'>{$result["message"]}</td></tr>";
        return;
    }

    $requests = $result["customerrequestlist"];

    if (empty($requests)) {
        echo "<tr><td colspan='8'>Không có yêu cầu nào</td></tr>";
        return;
    }

    foreach ($requests as $item) {
        echo "<tr>";
        echo '<input type="hidden" name="requestid" value="' . $item["RequestID"] . '">';
        echo "<td>{$item["RequestID"]}</td>";
        echo "<td>{$item["UserName"]}</td>";
        echo "<td>{$item["Phone"]}</td>";
        echo "<td>{$item["Title"]}</td>";
        echo "<td>{$item["Content"]}</td>";

        // ảnh
        if (!empty($item["Image"])) {
            echo "<td><img class='img' src='{$item["Image"]}' width='80'></td>";
        } else {
            echo "<td>Không có ảnh</td>";
        }

        echo "<td>
                <button name='btnaccept'>duyệt</button>
                <button name='btnunaccept'>không duyệt</button>
            </td>";

        echo "</tr>";
    }

    // hàm xử lý nút yêu cầu ở trang quản lý đơn hàng chi tiết
    function handleRequest()
    {
        $requestCtrl = new RequestCtrl();
        if (isset($_POST["btnaccept"])) {
            $result = $requestCtrl->updateStatusOfRequestOfCustomer($_POST["requestid"], "accept");
            if ($result) {
                echo '<script>
                    alert("Hoàn tất!");
                    window.location.href="?page=order-manager";
                </script>';
            } else {
                echo '<script>
                alert("Lỗi!");
                window.location.href="?page=home";
            </script>';
            }
        }

        if (isset($_POST["btnunaccept"])) {
            $result = $requestCtrl->updateStatusOfRequestOfCustomer($_POST["requestid"], "unaccept");
            if ($result) {
                echo '<script>
                    alert("Hoàn tất!");
                    window.location.href="?page=order-manager";
                </script>';
            } else {
                echo '<script>
                alert("Lỗi!");
                window.location.href="?page=home";
            </script>';
            }
        }
    }
}
