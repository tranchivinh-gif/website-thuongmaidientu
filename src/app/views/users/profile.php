<?php

/** @var array $user */
?>

<?php if (!empty($error)): ?>
    <script>
        alert("<?= htmlspecialchars($error) ?>");
    </script>
<?php endif; ?>

<div style="display: flex;">
    <form action="/my-account/update" method="POST" enctype="multipart/form-data">
        <table>
            <tr>
                <td>User Name</td>
                <td>
                    <input type="text" name="txtusername" value="<?= htmlspecialchars($user["UserName"]) ?>" readonly>
                </td>
            </tr>

            <tr>
                <td>Email</td>
                <td>
                    <input type="email" name="txtemail" value="<?= htmlspecialchars($user["Email"]) ?>" readonly>
                </td>
            </tr>

            <tr>
                <td>Phone</td>
                <td>
                    <input type="tel" name="txtphone" value="<?= htmlspecialchars($user["Phone"]) ?>" required
                        onblur="kiemtrasdt();" id="tel"><span id="err2"></span>
                </td>
            </tr>

            <tr>
                <td>Address</td>
                <td>
                    <input type="text" name="txtaddress" value="<?= htmlspecialchars($user["Address"]) ?>" required>
                </td>
            </tr>

            <tr>
                <td>Image</td>
                <td>
                    <input type="hidden" name="oldImage" value="<?= htmlspecialchars($user["Image"]) ?>">

                    <input type="file" name="image">
                </td>
            </tr>

            <tr>
                <td></td>
                <td>
                    <button type="submit">Cập nhật</button>
                    <button type="reset">Nhập lại</button>
                </td>
            </tr>
        </table>
    </form>
    <img style="width: 160px; height: 160px ;border-radius: 100px;"
        src="./../../../public/img/users/<?= htmlspecialchars($user["Image"]) ?>" alt="">
</div>