<?php

/** @var array|null $request */
/** @var string $error */

?>

<?php if (!empty($error)): ?>

    <p><?= htmlspecialchars($error) ?></p>

<?php elseif (empty($request)): ?>

    <p>Không tìm thấy yêu cầu.</p>

<?php else: ?>

    <table class="product-manager">
        <tr>
            <th>Mã yêu cầu</th>
            <th>Tên khách hàng</th>
            <th>Số điện thoại</th>
            <th>Loại yêu cầu</th>
            <th>Nội dung phản hồi</th>
            <th>Ảnh đính kèm</th>
            <th>Hành động</th>
        </tr>

        <tr>
            <td><?= htmlspecialchars($request["RequestID"]) ?></td>
            <td><?= htmlspecialchars($request["UserName"]) ?></td>
            <td><?= htmlspecialchars($request["Phone"]) ?></td>
            <td><?= htmlspecialchars($request["Title"]) ?></td>
            <td><?= htmlspecialchars($request["Content"]) ?></td>

            <td>
                <img class="img" src="./../../../public/img/requets/<?= htmlspecialchars($request["Image"]) ?>" width="80">
            </td>

            <td>
                <form action="/requests/update-status" method="POST" style="display:inline">
                    <input type="hidden" name="requestid" value="<?= $request["RequestID"] ?>">
                    <input type="hidden" name="status" value="accepted">

                    <button type="submit">Duyệt</button>
                </form>

                <form action="/requests/update-status" method="POST" style="display:inline">
                    <input type="hidden" name="requestid" value="<?= $request["RequestID"] ?>">
                    <input type="hidden" name="status" value="rejected">

                    <button type="submit">Không duyệt</button>
                </form>
            </td>
        </tr>
    </table>

<?php endif; ?>