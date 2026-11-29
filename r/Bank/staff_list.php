<?php
session_start();
if(!isset($_SESSION['staff_login']))
header('location:staff_login.php');
?>
<?php
$staff_id=$_SESSION['staff_id'];
include '_inc/dbconn.php';
$sql="SELECT * FROM `employee` WHERE `email`='$staff_id'";
$result=  mysql_query($sql) or die(mysql_error());
$rws=  mysql_fetch_array($result);
$id=$rws[0];
$name=$rws[1];
$dob=$rws[2];
$department=$rws[4];
$doj=$rws[5];
$mobile=$rws[7];
$email=$rws[8];
$gender=$rws[10];
$last_login=$rws[11];
$_SESSION['login_id']=$email;
$_SESSION['name1']=$name;
$_SESSION['id']=$id;
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Employee Home</title>
<link rel="stylesheet" href="newcss.css">
</head>
<?php include 'header.php' ?>
<div class="displaystaff_content">
<?php include 'staff_navbar.php' ?>

<div style="width: 955px; float: right;" class="customer_body">
    <!---table css link----->
    <script type="text/javascript" language="javascript" src="media/js/jquery.js"></script>
    <script type="text/javascript" language="javascript" src="media/js/jquery.dataTables.js"></script>
    <link rel="stylesheet" type="text/css" href="media/css/jquery.dataTables.css"><script>
        $(document).ready(function() {
            $('#datatable').DataTable();
        } );
    </script>
    <!---table css link----->
    <!-- start: page -->
    <table id='datatable' border="1" style="border: 1px solid #ddd;" cellspacing='0' width='50%'>
        <thead>
        <th>A/C No.</th>
        <th>Name</th>
        <th>Mobile</th>
        <th>Address</th>
        <!--<th>Email</th> --->
        <th>Branch</th>
        <th>A/c Status</th>
        <th>Debit/Credit</th>
        </thead>
        <tbody>
        <?php
        $dbcon = new MySQLi('localhost','root','','bank_db');
        $result=$dbcon->query("SELECT * FROM `customer`");
        while($row=$result->fetch_array())
        {
            ?>
<tr>
    <td><?php echo $row['id']; ?></td>
    <td><?php echo $row['name']; ?></td>
    <td><?php echo $row['mobile']; ?></td>
    <td><?php echo $row['address']; ?></td>
   <!-- <td><?php echo $row['email']; ?></td> -->
    <td><?php echo $row['branch']; ?></td>
    <td><?php echo $row['accstatus']; ?></td>
    <td><a href="debit_credit.php?ac=<?php echo $row['id']; ?>">Debit/Credit</a></td>

</tr>
            <?php
        }
        ?>

        </tbody>
    </table>
    <!-- end: page -->

</div>
</div>
<?php include 'footer.php'; ?>
<?php
$date1=date('Y-m-d H:i:s');
$_SESSION['staff_date']=$date1;
?>

