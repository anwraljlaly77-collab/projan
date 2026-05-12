<?php
require_once  './conn/conn.php';
include_once "header.php";
session_start();
if(!isset($_SESSION["id"]) ||  $_SESSION["id"] == '')
{
    header('location: index.php');
}

$id = $_GET['id'];
$sql = "SELECT * FROM info_student where id = '$id'";
$result = mysqli_query($conn,$sql);
while ($row = mysqli_fetch_array($result)){
    $upfirstname = $row['firstname'];
    $uplastname = $row['lastname'];
    $upfirst = $row['first_mark'];
    $upsecond = $row['second_mark'];
    $upthird = $row['third_mark'];
    $upfourth = $row['fourth_mark'];
}


if(empty($_POST['firstname']))
{
    echo "";
}else {

    $upfirstname = $_POST['firstname'];
    $uplastname = $_POST['lastname'];
    $upfirst = $_POST['first'];
    $upsecond = $_POST['second'];
    $upthird = $_POST['third'];
    $upfourth = $_POST['fourth'];

            $query = "UPDATE  info_student SET 
            firstname='$upfirstname',lastname='$uplastname',first_mark='$upfirst'
            ,second_mark='$upsecond',third_mark='$upthird',fourth_mark='$upfourth'
            where id ='".$id."'";
            if(mysqli_query($conn,$query))
            {
            echo "<script>alert('تم الاظافة ')</script>";
            echo  '<script>wandows: location="st_view.php"</script>';
            }else {
                echo "<script>alert('حدث خطاء  ')</script>";
                echo  '<script>wandows: location="st_add.php?id='.$id.'"</script>';
            }



        }
 
?>
<body>



       <?php include('teacher_header.php');?>
       <br>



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

      <div class="form-group  col-lg-12 col-sm-8">
         <lable for="Title" calss="col-sm-2 control-lable">الاسم الثاني</lable>
         <div class="col-sm-10">
            <input type="text" class="form-control" name="laststname"
            placeholder="الاسم الثاني"
             value="<?php echo $uplastname;?>"
            required>
         </div>
      </div>

      <div class="form-group col-lg-12 col-sm-8">
         <lable for="Author" calss="col-sm-2 control-lable">المادة الاولى</lable>
         <div class="col-sm-10">
            <input type="text" class="form-control" name="first"
            placeholder="المادةالاولى" value="<?php echo $upfirst;?>"
            required>
         </div>
      </div>

      <div class="form-group col-lg-12 col-sm-8">
         <lable for="Author" calss="col-sm-2 control-lable">المادة الثانية  </lable>
         <div class="col-sm-10">
            <input type="text" class="form-control" name="second"
            placeholder="المادةالثانية" value="<?php echo  $upsecond;?>"
            required>
         </div>
      </div>

      <div class="form-group col-lg-12 col-sm-8">
         <lable for="Author" calss="col-sm-2 control-lable">المادة الثالثة</lable>
         <div class="col-sm-10">
            <input type="text" class="form-control" name="third"
            placeholder="المادةالثالثة "value="<?php echo $upthird;?>"
            required>
         </div>
      </div>


      <div class="form-group col-lg-12 col-sm-8">
         <lable for="Author" calss="col-sm-2 control-lable">المادة الرابعة</lable>
         <div class="col-sm-10">
            <input type="text" class="form-control" name="fourth"
            placeholder="المادةالرابعة "value="<?php echo $upfourth;?>"
            required>
         </div>
      </div>

      <br>
      <div class="form-group">
        <div class="col-sm-offset-2 col-sm-10">
            <button name="save" class="btn btn-info col-lg-12" data-toggle="modl">
                تعديل 
                </button>
               </div>
           </div>
           <br>
           
         </form>
       </div>

    
</body>
</html>  



      