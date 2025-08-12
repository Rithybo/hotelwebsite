<?php
 require("inc/db_config.php"); 
 require("inc/essentials.php");
 session_start();
 if((isset($_SESSION['adminLogin']) && $_SESSION['adminLogin']==true)){
   redirect("deshboard.php");
 }
 ?>
    <?php require('inc/title.php') ?>
    <title>Admin Login Panal</title>
    <style>
        div.login-form{
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%,-50%);
        }
    </style>

<body class="bg-light">
    <div class="login-form text-center rounded bg-white shadow overflow-hidden">
        <form action="" method="post" >
            <h4  class="bg-dark text-white py-3">Admin Login Panel</h4>
            <div class="p-4">
                <div class="mb-3">
                    <input type="text" name="admin_name" required class="form-control shadow-none text-center" placeholder="Admin Name"/>
                </div>
                <div class="mb-3">
                    <input type="password" name="admin_password" required class="form-control shadow-none text-center" placeholder="Password"/>
                </div>
                <button type="submit" name="login" class="btn custom-bg shadow-none text-white">
                    Submit
                </button>
            </div>
        </form>
    </div>
    <?php 
    if(isset($_POST['login']))
    {
      $frm_data = filteration($_POST);
      $query = "SELECT * FROM `admin_cred` WHERE `admin_name`=? AND `admin_password`=?";
      $values = [$frm_data['admin_name'],$frm_data['admin_password']];
     $res= select($query,$values,"ss");
        if($res->num_rows==1){
            $row = mysqli_fetch_assoc($res);
            $_SESSION['adminLogin']= true;
            $_SESSION['adminId']= $row['sr_id'];
            redirect("deshboard.php");
        }
        else{
            alert('error','Login failed - Invalid Credentials');
        }
    }
    
    ?>
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
</body>