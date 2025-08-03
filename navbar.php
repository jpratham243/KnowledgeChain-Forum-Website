<nav>
    <div class="navbar">
        <div class="logo">
            <b><a href="forum.php">KnowledgeChain</a></b>
        </div>
        <div class="search_user">
            <div class="searchbar">
                <input type="search" name="" id="" placeholder="Search Here...." />
            </div>
            <div class="user_info">
                <div class="user_img">
                    <img src="logo4 (1).png" alt="" />
                </div>
                <div class="user_detail">
                    <b><span class="user_name"><?php
                      if(isset($_SESSION['login']) && $_SESSION['login'] == true){

                        echo $_SESSION['username'];
                      }else{
                        echo "guest account";
                      }
                    ?></span></b>
                </div>
                <?php 
                      if(isset($_SESSION['login']) && $_SESSION['login'] == true){
                        echo '<form action="logout.php" method="post">';
                        echo '<div class="logout">
                                <b><input type="submit" value="Logout" name="logout"/></b>
                              </div>';
                        echo "</form>";
                      } else {
                        echo '<form action="login.php" method="post">';
                        echo '<div class="logout">
                                <b><input type="submit" value="login" /></b>
                              </div>';
                        echo "</form>";
                        echo '<form action="signup.php" method="post">';
                        echo '<div class="logout">
                                <b><input type="submit" value="signup" /></b>
                              </div>';  
                        echo "</form>";
                      }
                    ?>
            </div>
        </div>
    </div>
</nav>