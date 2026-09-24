<?php
include("../Assets/Connection/Connection.php");
session_start();

if (isset($_POST['btn_submit'])) {
    $email = $_POST['txt_email'];
    $password = $_POST['txt_password'];

    $selectAdmin = "SELECT * FROM tbl_admin WHERE admin_email='" . $email . "' AND admin_password='" . $password . "'";
    $resAdmin = $Con->query($selectAdmin);

    $selectShop = "SELECT * FROM tbl_shop WHERE shop_email='" . $email . "' AND shop_password='" . $password . "'";
    $resShop = $Con->query($selectShop);

    $selectUser = "SELECT * FROM tbl_user WHERE user_email='" . $email . "' AND user_password='" . $password . "'";
    $resUser = $Con->query($selectUser);

    $selectDeliveryBoy = "SELECT * FROM tbl_deliveryboy WHERE deliveryboy_email='" . $email . "' AND deliveryboy_password='" . $password . "'";
    $resDeliveryBoy = $Con->query($selectDeliveryBoy);

    if ($dataAdmin = $resAdmin->fetch_assoc()) {
        $_SESSION['aid'] = $dataAdmin['admin_id'];
        $_SESSION['aname'] = $dataAdmin['admin_name'];

?>
        <script>
            window.location = "../Admin/Homepage.php";
        </script>
        <?php
    } else if ($dataShop = $resShop->fetch_assoc()) {
        if ($dataShop['shop_status'] == 1) {
            $_SESSION['sid'] = $dataShop['shop_id'];
            $_SESSION['sname'] = $dataShop['shop_name'];

        ?>
            <script>
                window.location = "../Shop/HomePage.php";
            </script>
        <?php
        } else if ($dataShop['shop_status'] == 2) {
        ?>
            <script>
                alert('Your account has been rejected.');
            </script>
        <?php
        } else {
        ?>
            <script>
                alert('Your account is pending verification.');
            </script>
        <?php
        }
    } else if ($dataUser = $resUser->fetch_assoc()) {
        $_SESSION['uid'] = $dataUser['user_id'];
        $_SESSION['uname'] = $dataUser['user_name'];

        ?>
        <script>
            window.location = "../User/HomePage.php";
        </script>
        <?php
    } else if ($dataDeliveryBoy = $resDeliveryBoy->fetch_assoc()) {
        if ($dataDeliveryBoy['deliveryboy_status'] == 1) {
            $_SESSION['did'] = $dataDeliveryBoy['deliveryboy_id'];
            $_SESSION['dname'] = $dataDeliveryBoy['deliveryboy_name'];

        ?>
            <script>
                window.location = "../Deliveryboy/HomePage.php";
            </script>
        <?php
        } else if ($dataDeliveryBoy['deliveryboy_status'] == 2) {
        ?>
            <script>
                alert('Your account has been rejected.');
            </script>
        <?php
        } else {
        ?>
            <script>
                alert('Your account is pending verification.');
            </script>
        <?php
        }
    } else {
        ?>
        <script>
            alert("Invalid Credentials");
            window.location = "Login.php";
        </script>
<?php
    }
}
?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>Login</title>
</head>

<body>
    <form id="form1" name="form1" method="post" action="">
        <table border="1" cellpadding="5">
            <tr>
                <td>Email</td>
                <td><input type="email" name="txt_email" id="txt_email" required /></td>
            </tr>
            <tr>
                <td>Password</td>
                <td><input type="password" name="txt_password" id="txt_password" required /></td>
            </tr>
            <tr>
                <td colspan="2" align="center">
                    <input type="submit" name="btn_submit" id="btn_submit" value="Login" />
                </td>
            </tr>
        </table>
    </form>
</body>

</html>