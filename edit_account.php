<?php
require_once  './conn/conn.php';
include_once "header.php";
session_start();
if(!isset($_SESSION["id"]) ||  $_SESSION["id"] == '')
{
    header('location: index.php');
}

$id = $_GET['id'];
$sql = "SELECT * FROM admin_accounts where id = '$id'";
$result = mysqli_query($conn,$sql);
while ($row = mysqli_fetch_array($result)){
    $upfirstname = $row['firstname'];
    $uplastname = $row['lastname'];
    $upusername = $row['username'];
    $uppassword = $row['password'];
    $upusertype = $row['usertype'];
}


if(!isset($_FILES['image']['tmp_name']))
{
    echo "";
}else {

    $firstname = $_POST['firstname'];
    $lastname = $_POST['lastname'];
    $username = $_POST['username'];
    $password = $_POST['password'];
    $dir = "imges/";
    $target_file = $dir.basename($_FILES['image']['name']);
    $imageFileType = pathinfo($target_file,PATHINFO_EXTENSION);
    $file= $_FILES['image']['tmp_name'];
    $pictver = $_FILES['image']['name'];
    if($pictver == "")
    {
        echo  "<script>alert('منفضلك اختار الصوره')";
    } else {

        if($imageFileType != "jpg" && $imageFileType != "png" && $imageFileType != "jpeg"){
            echo "<script>alert(PNG, JPG, and JEPG are allowed!')</script>";
        } else {
            
            $image= addslashes(file_get_contents($_FILES['image']['tmp_name']));
            $image_name= addslashes($_FILES['image']['name']);

            move_uploaded_file($_FILES['image']['tmp_name'], $dir . $_FILES['image']['name']);

            $sql = "UPDATE  admin_accounts SET firstname='$firstname',lastname='$lastname'
            ,username='$username',password='$password',pictvre='$pictver',usertype='$usertype'
            where id = '$id'";
            if(mysqli_query($conn,$sql))
            {
            echo "<script>alert('تم التعديل بنجاح')</script>";
            echo  '<script>wandows: location="mang_accounts.php"</script>';
            }else {
                echo "<script>alert('حدث خطاء  ')</script>";
                echo  '<script>wandows: location="edit_account.php?id='.$id.'"</script>';
            }



        }
    }  
}
 
?>
<body>



       <?php include('admin_header.php');?>
       <br>




    <div class="container">
<div class="mb-6 g-3 row justify-content-center">
<div class="col-lg-8">
<strong style="text-align:center">LOGIN FORM</strong>
      <div class="container">
      <form action="" method="post" enctype="multipart/form-data">

      <div class="form-group">
         <lable for="Title" calss="col-sm-2 control-lable">الاسم الاول</lable>
         <div class="col-sm-10">
            <input type="text" class="form-control" name="firstname"
            placeholder="الاسم الاول"
             value="<?php echo $upfirstname;?>"
            required>
         </div>
      </div>

      <div class="form-group col-lg-12 col-sm-8">
         <lable for="Author" calss="col-sm-2 control-lable">الاسم الاخير</lable>
         <div class="col-sm-10">
            <input type="text" class="form-control" name="lastname"
            placeholder="الاسم الاخير" value="<?php echo $uplastname;?>"
            required>
         </div>
      </div>

      <div class="form-group col-lg-12 col-sm-8">
         <lable for="Publisher" calss="col-sm-2 control-lable">الاسم المستخدم</lable>
         <div class="col-sm-10">
            <input type="text" class="form-control" name="username"
            placeholder="الاسم المستخدم" value="<?php echo  $upusername;?>"
            required>
         </div>
      </div>

      <div class="form-group col-lg-12 col-sm-8">
         <lable for="Publisher" calss="col-sm-2 control-lable">كلمة المرور</lable>
         <div class="col-sm-10">
            <input type="password" class="form-control" name="password"
            placeholder="كلمة المرور "value="<?php echo $uppassword;?>"
            required>
         </div>
      </div>


      <div class="form-group col-lg-12 col-sm-8">
         <lable for="Publisher" calss="col-sm-2 control-lable"> الصوره</lable>
         <div class="col-sm-10">
            <input type="file" class="form-control"  name="image" id="image" p
            value="<?php echo '';?>"
            required>
         </div>
      </div>

      <br>
      <div class="form-group">
        <div class="col-sm-offset-2 col-sm-10">
            <button name="save" class="btn btn-info col-lg-12" data-toggle="modl">
                إضافة معلم
                </button>
               </div>
           </div>

         </form>
       </div>
</div>
    </div>
</div>

</body>
</html>  



      