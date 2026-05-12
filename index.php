
<?php
require_once  './conn/conn.php';
include_once "header.php";

?>

<style>
 
    .img1  img {

        width: 30%;
        height: 300px;
        border-style: outset;border: 2px 30px solid gray;
        border-radius: 5px;padding: 10px 30px;color: black;
    }
    .img1  img:hover{width:30%;}

    img{
        width: 16%;
        margin-right: 30px;

        border-radius:20px;
    }
    img:hover{
        width: 17%;
        transition: 1s;
        transition-timing-function: ease-out;
        will-change: transform;
        transform: translateY(-5px);
        box-shadow: 0px 10px 20px 2px rgba(0,0,0,0.25);
    }

    <h1>{text-align: center}
    </style>
        <center>
            <h1>ادارة نظام الطلاب</h1>
            <br>
        <div class="img1">
            <img src="amig/school.png"></div>

            <div class="container">
                <br>

                <a href="login.php?usertype=ADMIN">
                <img src="amig/admin.png"></a>

                <a href="login.php?usertype=te">
                <img src="amig/teacher.png"></a>
</div>
</center>

</body>

</html>

   
