<!DOCTYPE html>
<html dir="rtl">
<head>
    <!-- <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0"> -->
    <title>ADMIN</title>
    <style>
        .btn1 button{
            width: 20%;
        }
            span{color:#f80;font-size:20px;font-weight: bold}
            </style>
        
</head>
<body>
<?php
$id = $_SESSION['id'];

  $sql = "SELECT * FROM admin_accounts where id = '$id'";

     $query = mysqli_query($conn, $sql);

     while ($row = mysqli_fetch_array($query)){

        $lastname = $row['lastname'];
        $firstname = $row['firstname'];
     }
     ?>




      <center>
           <span><?php echo "$firstname  $lastname  ";?></span>
      <div class="btn1">
        <a href="st_view.php">
             <button type="button"
             class="w-10 btn btm-lg btn-outline-pr-imary
             col-lg-3 col-md-4vcol-sm-11 col-xs-11 button">
             جميع السجلات
             </button></a>








             <a href="st_create_account.php">
                <button type="button"
                class="w-10 btn btm-lg btn-outline-success
             col-lg-3 col-md-4vcol-sm-11 col-xs-11 button">انشاء حساب الطلاب
             </button></a>


             <a href="logout.php">
                <button type="button"
                class="w-10 btn btm-lg btn-outline-danger
             col-lg-3 col-md-4vcol-sm-11 col-xs-11 button">خروج
             </button></a>
          
    </div>
    </div>
    </center>
    <br>
    


</body>
</html>
    