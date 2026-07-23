<?php if (isset($success)): ?>
<script>
alert("<?= $success ?>");
</script>
<?php endif; ?>

<?php if (isset($error)): ?>
<script>
alert("<?= $error ?>");
</script>
<?php endif; ?>

<form action="/login" method="POST" class="formlogin">
    <table>
        <tr>
            <td>Email</td>
            <td><input type="email" name="txtemail" required></td>
        </tr>
        <tr>
            <td>Mật khẩu</td>
            <td><input type="password" name="txtpassword" required></td>
        </tr>
        <tr>
            <td></td>
            <td><button name="btnlogin">Đăng nhập</button> <a href="/signup">Đăng ký</a>
            </td>
        </tr>
    </table>
</form>