<?php
include 'config.php';
session_start();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Document</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/remixicon/3.5.0/remixicon.css" />
    <link rel="stylesheet" href="style4.css" />
</head>

<body>
    <?php include "navbar.php" ?>

    <div class="main">

        <div class="allpost">
            <?php

            $sql = 'SELECT * FROM `categories`';
            $res_category=mysqli_query($con,$sql);
            if(mysqli_num_rows($res_category) > 0){
                while($row = mysqli_fetch_assoc($res_category)){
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

    </div>
</body>


</html>