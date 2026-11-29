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
$address=$rws[6];
$email=$rws[8];
$gender=$rws[10];
$last_login=$rws[11];
$_SESSION['login_id']=$email;
$_SESSION['address']=$address;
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
<div style="height: 500px;" class="displaystaff_content">
<?php include 'staff_navbar.php' ?>

<div style="width: 955px; float: right;" class="customer_body">

    <table id='datatable' border="1" width='100%'>

        <thead>
        <tr>
        <th colspan="6">Account Holder Details</th>
        </tr>
<tr>
        <th>Name</th>
        <th>Mobile</th>
        <th>Address</th>
        <th>Email</th>
        <th>Branch</th>
        <th>A/c Status</th>
</tr>
        </thead>
        <tbody>
        <?php
        $dbcon = new MySQLi('localhost','root','','bank_db');
        $id=$_GET['ac'];
        $result=$dbcon->query("SELECT * FROM `customer` WHERE id=$id");
        while($row=$result->fetch_array())
        {
            ?>

            <tr>
                <td><?php echo $row['name']; ?></td>
                <td><?php echo $row['mobile']; ?></td>
                <td><?php echo $row['address']; ?></td>
                <td><?php echo $row['email']; ?></td>
                <td><?php echo $row['branch']; ?></td>
                <td><?php echo $row['accstatus']; ?></td>
            </tr>
            <?php
        }
        ?>

        </tbody>
    </table>

    <table id='datatable' border="1" width='100%'>

        <thead>
        <tr>
            <th colspan="8">Last 5 Transaction Details</th>
        </tr><tr>
        <th>Transactionid</th>
        <th>Transaction Date</th>
        <th>Name</th>
        <th>Branch</th>
        <th>Credit</th>
        <th>Debit</th>
        <th>Amount</th>
        <th>Debit/Credit Note</th>
        </tr>
        </thead>
        <tbody>
    <?php
    $dbcon = new MySQLi('localhost','root','','bank_db');
    $id=$_GET['ac'];
    $result=$dbcon->query("SELECT * FROM `transactions$id` ORDER BY transactionid DESC LIMIT 3");
    while($row=$result->fetch_array())
    {
    ?>
        <tr>
    <td> <?php echo $row['transactionid']; ?></td>
    <td>  <?php echo $row['transactiondate']; ?></td>
    <td>  <?php echo $row['name']; ?></td>
    <td>  <?php echo $row['branch']; ?></td>
    <td>  <?php echo $row['credit']; ?></td>
    <td>  <?php echo $row['debit']; ?></td>
    <td>  <?php echo $row['amount']; ?></td>
        <td> <?php echo $row['narration']; ?></td>
        </tr>
        <?php
    }
    ?>

        </tbody>
    </table>
 <br>
<div style="float: left; width: 400px;">
        <form action="" method="post" name="save" enctype="multipart/form-data">
        <?php
        $dbcon = new MySQLi('localhost','root','','bank_db');
        $id=$_GET['ac'];
        $result=$dbcon->query("SELECT * FROM `transactions$id` ORDER BY transactionid DESC LIMIT 1");
        while($row=$result->fetch_array())
        {
        ?>
        <input type="hidden" name="transactionid" value="<?php echo $row['transactionid']; ?>">

            Credit Note:<br/> <textarea name="narration" required> </textarea>
            <input type="number" name="credit"  placeholder="Credit Amount" required>
        <input type="hidden" name="tcredit" value="<?php echo $row['credit']; ?>" >
        <input type="hidden" name="amount"  value="<?php echo $row['amount']; ?>">
        <input type="hidden" name="transactiondate"  value="<?php echo date('Y-m-d') ?>">
        <input type="hidden" name="name"  value="<?php echo $_SESSION['name1']; ?>">
        <input type="hidden" name="branch"  value="<?php echo $_SESSION['address']; ?>">
        <input type="submit" name="save" value="Credit">
        <?php
        }
        ?>
        </form>
        <?php
        $conn = mysql_connect('localhost', 'root', '');
        if (!$conn)
        {
            die('Could not connect: ' . mysql_error());
        }
        mysql_select_db("bank_db", $conn);

        if(isset($_POST['save']))
        {
            $transactionid = $_POST['transactionid'];
            $credit = $_POST['credit'];
            //$tcredit = $_POST['credit'];
            // $tt=$tcredit+$credit;
            $amount = $_POST['amount'];
            $transactiondate = $_POST['transactiondate'];
            $name = $_POST['name'];
            $branch = $_POST['branch'];
            $narration = $_POST['narration'];
            $tamount=$amount+$credit;
            $ac=$_GET['ac'];
            mysql_query("insert into `transactions$ac` SET `credit` ='$credit', `amount` ='$tamount',  `transactiondate` ='$transactiondate' ,  `name` ='$name' ,`branch` ='$branch' ,`narration` ='$narration'")
            or die(mysql_error());
            header("Location: debit_credit.php?ac=$ac");
        }
        mysql_close($conn);
        ?>
</div><div style="float: right;">
                                <form action="" method="post" name="debit" enctype="multipart/form-data">
                                <?php
                                $dbcon = new MySQLi('localhost','root','','bank_db');
                                $id=$_GET['ac'];
                                $result=$dbcon->query("SELECT * FROM `transactions$id` ORDER BY transactionid DESC LIMIT 1");
                                while($row=$result->fetch_array())
                                {
                                ?>
                                <input type="hidden" name="transactionid" value="<?php echo $row['transactionid']; ?>">
                                    Debit Note:<br/> <textarea name="narration" required> </textarea>
                                    <input type="number" name="credit" placeholder="Debit Amount" required>
                                <input type="hidden" name="tcredit" value="<?php echo $row['credit']; ?>">
                                <input type="hidden" name="amount"  value="<?php echo $row['amount']; ?>">
                                <input type="hidden" name="transactiondate"  value="<?php echo date('Y-m-d') ?>">
                                <input type="hidden" name="name"  value="<?php echo $_SESSION['name1']; ?>">
                                <input type="hidden" name="branch"  value="<?php echo $_SESSION['address']; ?>">
                                <input type="submit" name="debit" value="Debit">
                                <?php
                                }
                                ?>
                                </form>
                                <?php
                                $conn = mysql_connect('localhost', 'root', '');
                                if (!$conn)
                                {
                                die('Could not connect: ' . mysql_error());
                                }
                                mysql_select_db("bank_db", $conn);

                                if(isset($_POST['debit']))
                                {
                                $transactionid = $_POST['transactionid'];
                                $credit = $_POST['credit'];
                                //$tcredit = $_POST['credit'];
                                // $tt=$tcredit+$credit;
                                $amount = $_POST['amount'];
                                    $narration = $_POST['narration'];

                                    $transactiondate = $_POST['transactiondate'];
                                $name = $_POST['name'];
                                $branch = $_POST['branch'];
                                $tamount=$amount-$credit;
                                $ac=$_GET['ac'];
                                mysql_query("insert into `transactions$ac` SET `debit` ='$credit', `amount` ='$tamount',  `transactiondate` ='$transactiondate' ,  `name` ='$name' ,`branch` ='$branch' ,`narration` ='$narration'")
                                or die(mysql_error());
                                header("Location: debit_credit.php?ac=$ac");
                                }
                                mysql_close($conn);
                                ?>
        </div>



</div>
</div>
<?php include 'footer.php'; ?>
<?php
$date1=date('Y-m-d H:i:s');
$_SESSION['staff_date']=$date1;
?>

