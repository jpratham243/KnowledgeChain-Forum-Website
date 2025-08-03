<?php
include 'config.php';
session_start();



if(isset($_SESSION['login']) && $_SESSION['login']==true && isset($_POST['post'])){
    if($_SERVER['REQUEST_METHOD']== 'POST'){
function cat_id(){
            $random = "0123456789";
            $length = rand(1,9);
            
            $cot_id = '';
            
            for ($i = 0; $i < $length; $i++) {
                $cot_id .= $random[rand(0, 9)];
            }
            
            return $cot_id;
        }
        
        
        
        $commented_on = $_GET['category_id'];
        $comment = $_POST['comment'];
        $username = $_SESSION['username'];
        $user_id = $_SESSION['user_id'];
        $comment_id=cat_id();
        
        $sql ="INSERT INTO `comment` (`comment_id`, `comment_by`, `comment`, `category_id`, `time`) VALUES ('$comment_id', '$user_id', '$comment', '$commented_on', current_timestamp())";
        $res= mysqli_query($con,$sql);


    


        // echo '
        // <script type="text/javascript">
        // history.back();
        // </script>
        // ';
        

    }   
}
else{
    $showalert=true;
    $showerr="Please login to comment";
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style4.css">
</head>

<body onload="clearForm()">
    <?php 
    include 'config.php';
    include 'navbar.php'?>

    <div class="main">

        <div class="allpost">
            <?php

            $cat_id = $_GET['category_id'];
            
            $sql ="SELECT * FROM `categories` WHERE category_id=$cat_id";
            $res = mysqli_query($con,$sql);
            if(mysqli_num_rows($res) > 0){
                while($row = mysqli_fetch_assoc($res)){
                    $title = $row['category_title'];
                    $desc = $row['category_desc'];
                    $created_by = $row['category_created_by'];
                    $time = $row['time'];
                    $category_id = $row['category_id'];

                    $user_sql = "SELECT user_id,username FROM `user` WHERE user_id = $created_by";
                    $res=mysqli_query($con,$user_sql);
                    if(mysqli_num_rows($res) > 0){
                    while($row = mysqli_fetch_assoc($res)){
                        $user = $row['username'];
                    }}

                    echo '<div class="post">
                    <div class="post_img">
                        <img src="logo4 (1).png" alt="">
                    </div>
    
                    <div class="post_content">
                        <a href="category.php?category_id='.$category_id.'"><div class="post_title">'.$title.'</div></a>
                        <div class="post_title">'.$desc.'</div>
                        <div class="post_user">
                            <div class="post_user_image">
                                <img src="logo4 (1).png" alt="">
                            </div>
                            <div class="post_user_data">
                                <span class="post_username">'.$user.'</span>
                                <span class="post_time">'.$time.'</span>
                            </div>
                        </div>
                    </div>
                </div>';

                }
            }

            

                
            ?>
            <!-- <div class="post">
                <div class="post_img">
                    <img src="logo4 (1).png" alt="">
                </div>

                <div class="post_content">
                    <div class="post_title">Lorem ipsum dolor sit amet consectetur adipisicing elit. Perspiciatis,
                        minus!</div>
                    <div class="post_user">
                        <div class="post_user_image">
                            <img src="logo4 (1).png" alt="">
                        </div>
                        <div class="post_user_data">
                            <span class="post_username">Pratham jain</span>
                            <span class="post_time">2515</span>
                        </div>
                    </div>
                </div>
            </div> -->
        </div>

        <div class="post_comment">
            <div class="user_image">
                <img src="logo4 (1).png" alt="">
            </div>

            <div class="post_input_comment">
                <?php
                if(isset($_SESSION['login']) && $_SESSION['login']==true){
                echo '<form action="'. $_SERVER['REQUEST_URI'] .'" method="post">

                <input type="text" name="comment" id="comment" />
                <input type="submit" value="POST" name="post">

                </form>';
                }else{
                echo '<p style="color:white;font-size:20px;">PLEASE LOGIN TO COMMENT IN THIS FORUM</p>';
                }
                ?>
            </div>
        </div>

        <div class="allcomment" style="color:white;">
            <?php 


            $cat_id = $_GET['category_id'];
            
            $sql ="SELECT * FROM `comment` WHERE category_id=$cat_id";
            $res = mysqli_query($con,$sql);
            if(mysqli_num_rows($res) > 0){
                while($row = mysqli_fetch_assoc($res)){
                    $comment_id = $row['comment_id'];
                    $comment_by = $row['comment_by'];
                    $comment = $row['comment'];
                    $commented_on = $_GET['category_id'];


                    $user_sql = "SELECT user_id,username FROM `user` WHERE user_id = $comment_by";
                    $rese=mysqli_query($con,$user_sql);
                    if(mysqli_num_rows($rese) > 0){
                    while($row = mysqli_fetch_assoc($rese)){
                        $user = $row['username'];
                    }}
            

                    echo '<div class="comment_by">
                        <div class="user_image">
                            <img src="logo4 (1).png" alt="user">
                        </div>

                        <div class="comment">
                            <div class="comment_title">'.$comment.'</div>
                            <div class="comment_user_by">'.$user.'</div>
                        </div>
                    </div>';
                }}
            ?>


            <!-- <div class="comment_by">
                <div class="user_image">
                    <img src="logo4 (1).png" alt="user">
                </div>

                <div class="comment">
                    <div class="comment_title">yes you are always right</div>
                    <div class="comment_user_by">jpratham243</div>
                </div>
            </div> -->
        </div>

    </div>
</body>

<script>
function clearForm() {
    document.getElementById("comment").value = "";
}
</script>


</html>