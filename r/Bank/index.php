<?php
session_start();
        
if(isset($_SESSION['customer_login'])) 
    header('location:customer_account_summary.php');   
?>

<!DOCTYPE html>
<html>
    <head>
        <noscript><meta http-equiv="refresh" content="0;url=no-js.php"></noscript>
        <meta charset="UTF-8">
        <title>IUBAT University</title>
        <link rel="stylesheet" href="newcss.css">
    </head>
    <body>
<?php include ('header.php'); ?>
            
        <div class="user_login">
            <form action='' method='POST'>
        <table align="left">
            <tr><td><span class="caption">Customer Login</span></td></tr>
            <tr><td colspan="2"><hr></td></tr>
            <tr><td>Username:</td></tr>
            <tr><td><input type="text" name="uname" required></td> </tr>
            <tr><td>Password:</td></tr>
            <tr><td><input type="password" name="pwd" required></td></tr>

            <tr><td class="button1"><input type="submit" name="submitBtn" value="Log In" class="button"></td></tr>
        </table>
                </form>
            </div>
        
        <div class="image">
            <img src="img/atm-card-2017.jpg" height="100%" width="100%"/>

            </div>

            <div class="left_panel">
                <h3>Features</h3>
                <ul>
                    <li>Registration for online banking</li>
                    <li>Adding Beneficiary account</li>
                    <li>Funds Transfer</li>
                    <li>Last Login record</li>
                    <li>Mini Statement</li>
                    <li>ATM and Cheque Book</li>
                    <li>Staff approval Feature</li>
                    <li>Account Statement by date</li>
                </ul>
                </div>
            
            <div class="right_panel">
                
                    <h3>Features</h3>
                <ul>
                    <li>Registration for online banking by Admin. </li>
                    <li>Adding Beneficiary account by customer.</li>
                    <li> Transferring amount to the beneficiary added by customer. </li>
                    <li>Staff must approve for beneficiary activation before it can be used for transferring funds. </li>
                    <li>Customer gets to know his last login date and time each time he logs in.</li>
                    <li>Customer can check last 10 transactions made with their account.</li>
                    <li>Customer can check their account statement within a date range. <a href="features.php"> <b>More</b></a></li>
                </ul>
                </div>
                    <?php include 'footer.php' ?>
<?php
if(isset($_REQUEST['submitBtn'])){
    include '_inc/dbconn.php';
    $username=$_REQUEST['uname'];

    //salting of password
    $salt="@g26jQsG&nh*&#8v";
    $password= sha1($_REQUEST['pwd'].$salt);

    $sql="SELECT email,password FROM customer WHERE email='$username' AND password='$password'";
    $result=mysql_query($sql) or die(mysql_error());
    $rws=  mysql_fetch_array($result);

    $user=$rws[0];
    $pwd=$rws[1];

    if($user==$username && $pwd==$password){
        session_start();
        $_SESSION['customer_login']=1;
        $_SESSION['cust_id']=$username;
        header('location:customer_account_summary.php');
    }

    else{
        header('location:customerlogin.php');
    }}
?>