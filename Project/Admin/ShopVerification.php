<?php
include("../Assets/Connection/Connection.php");
include("../Assets/AjaxPages/AjaxMail.php");

if (isset($_GET['aid'])) {
  $shop_id = $_GET['aid'];
  $upQry = "UPDATE tbl_shop SET shop_status=1 WHERE shop_id='" . $shop_id . "'";
  if ($Con->query($upQry)) {
    $shopData = $Con->query("SELECT * FROM tbl_shop WHERE shop_id='" . $shop_id . "'")->fetch_assoc();
    $email = $shopData['shop_email'];
    $name = $shopData['shop_name'];

    $subject = "Account Verified";
    $body = "Hello " . $name . ",<br>Congratulations! Your account has been verified by our team. You can now log in and start selling your products.<br><br>Thank you,<br>Your Company Name";

    sendMail($email, $subject, $body);
?>
    <script>
      alert("Shop Verified Successfully");
      window.location = "ShopVerification.php";
    </script>
  <?php
  }
}

if (isset($_GET['rid'])) {
  $shop_id = $_GET['rid'];
  $upQry = "UPDATE tbl_shop SET shop_status=2 WHERE shop_id='" . $shop_id . "'";
  if ($Con->query($upQry)) {
    $shopData = $Con->query("SELECT * FROM tbl_shop WHERE shop_id='" . $shop_id . "'")->fetch_assoc();
    $email = $shopData['shop_email'];
    $name = $shopData['shop_name'];

    $subject = "Account Rejected";
    $body = "Hello " . $name . ",<br>We regret to inform you that your account verification has been rejected. Please contact support for more information.<br><br>Thank you,<br>Your Company Name";

    sendMail($email, $subject, $body);
  ?>
    <script>
      alert("Shop Rejected Successfully");
      window.location = "ShopVerification.php";
    </script>
<?php
  }
}
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">

<head>
  <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
  <title>Shop Verification</title>
</head>

<body>

  <h3>Pending Shop Verifications</h3>
  <table border="1" cellpadding="5">
    <tr>
      <th>SI.NO</th>
      <th>Name</th>
      <th>Email</th>
      <th>Contact</th>
      <th>Address</th>
      <th>District</th>
      <th>Place</th>
      <th>Logo</th>
      <th>Proof</th>
      <th>Action</th>
    </tr>
    <?php
    $selQry = "SELECT * FROM tbl_shop s
             INNER JOIN tbl_place p ON s.place_id=p.place_id 
             INNER JOIN tbl_district d ON p.district_id=d.district_id 
             WHERE s.shop_status=0";
    $i = 0;
    $row = $Con->query($selQry);
    while ($data = $row->fetch_assoc()) {
      $i++;
    ?>
      <tr>
        <td><?php echo $i ?></td>
        <td><?php echo $data['shop_name'] ?></td>
        <td><?php echo $data['shop_email'] ?></td>
        <td><?php echo $data['shop_contact'] ?></td>
        <td><?php echo $data['shop_address'] ?></td>
        <td><?php echo $data['district_name'] ?></td>
        <td><?php echo $data['place_name'] ?></td>
        <td><img src="../Assets/Files/Shop/Logo/<?php echo $data['shop_logo'] ?>" width="100" /></td>
        <td><img src="../Assets/Files/Shop/Proof/<?php echo $data['shop_proof'] ?>" width="100" /></td>
        <td>
          <a href="ShopVerification.php?aid=<?php echo $data['shop_id'] ?>" onclick="return confirm('Are you sure you want to accept this shop?');">Accept</a> |
          <a href="ShopVerification.php?rid=<?php echo $data['shop_id'] ?>" onclick="return confirm('Are you sure you want to reject this shop?');">Reject</a>
        </td>
      </tr>
    <?php
    }
    ?>
  </table>
  <br />
  <h3>Accepted Shops</h3>
  <table border="1" cellpadding="5">
    <tr>
      <th>SI.NO</th>
      <th>Name</th>
      <th>Email</th>
      <th>Contact</th>
      <th>Address</th>
      <th>District</th>
      <th>Place</th>
      <th>Logo</th>
    </tr>
    <?php
    $selQryAccepted = "SELECT * FROM tbl_shop s
                     INNER JOIN tbl_place p ON s.place_id=p.place_id 
                     INNER JOIN tbl_district d ON p.district_id=d.district_id 
                     WHERE s.shop_status=1";
    $j = 0;
    $rowAccepted = $Con->query($selQryAccepted);
    while ($dataAccepted = $rowAccepted->fetch_assoc()) {
      $j++;
    ?>
      <tr>
        <td><?php echo $j ?></td>
        <td><?php echo $dataAccepted['shop_name'] ?></td>
        <td><?php echo $dataAccepted['shop_email'] ?></td>
        <td><?php echo $dataAccepted['shop_contact'] ?></td>
        <td><?php echo $dataAccepted['shop_address'] ?></td>
        <td><?php echo $dataAccepted['district_name'] ?></td>
        <td><?php echo $dataAccepted['place_name'] ?></td>
        <td><img src="../Assets/Files/Shop/Logo/<?php echo $dataAccepted['shop_logo'] ?>" width="100" /></td>
      </tr>
    <?php
    }
    ?>
  </table>
  <br />
  <h3>Rejected Shops</h3>
  <table border="1" cellpadding="5">
    <tr>
      <th>SI.NO</th>
      <th>Name</th>
      <th>Email</th>
      <th>Contact</th>
      <th>Address</th>
      <th>District</th>
      <th>Place</th>
      <th>Logo</th>
    </tr>
    <?php
    $selQryRejected = "SELECT * FROM tbl_shop s
                     INNER JOIN tbl_place p ON s.place_id=p.place_id 
                     INNER JOIN tbl_district d ON p.district_id=d.district_id 
                     WHERE s.shop_status=2";
    $k = 0;
    $rowRejected = $Con->query($selQryRejected);
    while ($dataRejected = $rowRejected->fetch_assoc()) {
      $k++;
    ?>
      <tr>
        <td><?php echo $k ?></td>
        <td><?php echo $dataRejected['shop_name'] ?></td>
        <td><?php echo $dataRejected['shop_email'] ?></td>
        <td><?php echo $dataRejected['shop_contact'] ?></td>
        <td><?php echo $dataRejected['shop_address'] ?></td>
        <td><?php echo $dataRejected['district_name'] ?></td>
        <td><?php echo $dataRejected['place_name'] ?></td>
        <td><img src="../Assets/Files/Shop/Logo/<?php echo $dataRejected['shop_logo'] ?>" width="100" /></td>
      </tr>
    <?php
    }
    ?>
  </table>

</body>

</html>


{% if msg %}
<script>
  alert("{{msg}}")
  window.location="{% url 'Admin:vieworders' %}"
</script>
{% endif %}