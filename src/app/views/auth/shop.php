<?php if (!empty($message)): ?>
    <script>
        alert("<?= htmlspecialchars($message) ?>");
    </script>
<?php endif; ?>

<form action="/setup/shop" method="POST" enctype="multipart/form-data">
    <table>
        <tr>
            <td>Tên cửa hàng</td>
            <td>
                <input type="text" name="shopName" maxlength="100" required>
            </td>
        </tr>

        <tr>
            <td>Mô tả</td>
            <td>
                <textarea name="description" rows="5" cols="40"></textarea>
            </td>
        </tr>

        <tr>
            <td>Logo</td>
            <td>
                <input type="file" name="logo" required>
            </td>
        </tr>

        <tr>
            <td></td>
            <td>
                <button type="submit">Tạo cửa hàng</button>
                <button type="reset">Nhập lại</button>
            </td>
        </tr>
    </table>
</form>