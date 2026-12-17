<?php
function renderPosts($conn, $query){ //displays posts based on particular section

    if(isset($_POST['closePost']) && isset($_SESSION['username'])){ //Closes post
        $user = $_SESSION['username'];
        if(isAdmin($conn, $user)){
            $postId = $_POST['closePost'];
            if($postId > 0){
                $closePostResult = mysqli_query($conn, "UPDATE threads SET isClosed=1 WHERE id=$postId");
            }
        }
    }
    
    $result = mysqli_query($conn, $query);  

    if(mysqli_num_rows($result) == 0){
        echo " <center>
                    <table id='MainPosts' style='width:100%'>
                    <tr class='thread-row thread-card'>
                        <td colspan='3' id='title' class='secondary-text' style='text-align:center;'>No posts have been made in this section yet.</td>
                    </tr>
                    </table>
                </center>"
                ;
    }
    else{       //Starts here
        
        $postPerPage = 0;
          
            echo"
                    <center>
                        <table id='MainPosts' style='width:100%'>
                ";
        
        while($row = mysqli_fetch_assoc($result)){  
            
            if ($postPerPage < 10) {    //always true
            $username = $row['username'];
            $id = $row['id'];
            $title = $row['title'];
            $createdAt = date('M j, Y, g:i A', strtotime($row['created_at']));




                if(isset($_SESSION['username'])){ //This block creates buttons to close post only for admin users otherwise for guests or regular user there's no such option
                //close post request goes into block on lines 4-12
                    $user = $_SESSION['username'];
                    if(isAdmin($conn, $user)){
                        echo "
                            <tr class='thread-row thread-card'>
                            <td id='author' class='secondary-text'><a href='profile.php?user=$username'>" . $username . 
                            "</td> <td id='title'><strong><h4><a href='postSection.php?id=$id'>" . $title . 
                            "</a></h4></strong></td> <td id='time' class='secondary-text'>" . $createdAt . 
                            "</td><td><form method='post'><input type='hidden' name='closePost' value='$id'><button type='submit' class='btn-primary' style='padding: 6px 10px; font-size: 12px;'>Close Post</button></form></td>
                            </tr>
                    ";
                    }
                    else{
                        echo "
                            <tr class='thread-row thread-card'>
                            <td id='author' class='secondary-text'><a href='profile.php?user=$username'>" . $username . 
                            "</td> <td id='title'><strong><h4><a href='postSection.php?id=$id'>" . $title . 
                            "</a></h4></strong></td> <td id='time' class='secondary-text'>" . $createdAt . "</td>
                            </tr>
                    ";
                    }
                }
                else{ //if user is a guest it still displays posts
                    echo "
                            <tr class='thread-row thread-card'>
                            <td id='author' class='secondary-text'><a href='profile.php?user=$username'>" . $username . 
                            "</td> <td id='title'><strong><h4><a href='postSection.php?id=$id'>" . $title . 
                            "</a></h4></strong></td> <td id='time' class='secondary-text'>" . $createdAt . "</td>
                            </tr>
                    ";
                }            
            
            }
            else{
                break;
            }
            $postPerPage++;
        }
        echo"   </table>
                </center>
                <br>
        ";
    }
}


 //calculates how many buttons need to be rendered based on amount of rows in particular section and renders buttons so user can go to the Next page
//Depending on $start page it creates lower and upper limit to generate buttons only within this limit
function renderPageBtns($conn, $section, $startDomain){  
    $query = "SELECT threads.id, threads.section_id, sections.id, sections.section FROM threads
              JOIN sections ON threads.section_id = sections.id
              WHERE sections.section = '$section'
    ";

    $rows = mysqli_num_rows(mysqli_query($conn, $query));
    if($rows == 0){
        return;
    }

    $totalPagesAmount = ceil($rows / 10); //last page == $totalPagesAmount
    // if($totalPagesAmount <= 1){         //doesn't d
    //     return;
    // }

    $currentPage = $startDomain;
    $startDomain = $currentPage;
    $endDomain = $startDomain + 2;
    if($endDomain >= $totalPagesAmount){
        $startDomain = $totalPagesAmount - 2;
        if($startDomain < 1){
            $startDomain = 1;
        }
        $endDomain = $startDomain + 2;
    }


        if($currentPage == 1){
            echo"
            <center>
            <div class='renderButtons'>
            <table><tr>
            <button name=pageNum>"."<< Previous"."</button>
            ";
        }
        else{
            $memPrevPage = $currentPage-1;

            echo"
            <center>
            <div class='renderButtons'>
            <table><tr>";

            echo "
            <form method='get' action='main.php?section=$section&pageNum=$memPrevPage'>
            ";
            echo "
                <input type='hidden' name='section' value='$section'>
                <button name=pageNum value=$memPrevPage>"."<< Previous"."</button>
            ";
            echo "
            </form>
            ";
            if($startDomain > 1){
                echo "
                <form method='get' action='main.php?section=$section&pageNum=1'>
                    <input type='hidden' name='section' value='$section'>
                    <button name=pageNum value=1>1</button>
                </form>
                ";
            }
        }
        for($i = $startDomain; $i <=$endDomain; $i++){ 
            //Render first 3n pages button than and a last n page button as user scroll pages moves forward by index
        
            if($i < $totalPagesAmount){
                echo "
                <form method='get' action='main.php?section=$section&pageNum=$i'>";
                if($i == $currentPage){
                    echo"<input type='hidden' name='section' value='$section'> 
                        <button name=pageNum value='$i' style='background-color: #2f7ca8;'>".$i."</button>";
                }
                else{
                        echo"<input type='hidden' name='section' value='$section'> 
                        <button name=pageNum value='$i'>".$i."</button>";
                }
                echo"</form>
                ";
            }
        }

        echo "
            <form method='get' action='main.php?section=$section&pageNum=$totalPagesAmount'>
            ";
            if($currentPage == $totalPagesAmount){
                echo "
                    <input type='hidden' name='section' value='$section'> 
                    <button name=pageNum value=$totalPagesAmount style='background-color: #2f7ca8;'>".$totalPagesAmount."</button>
                ";
            }
            else{
                echo "
                    <input type='hidden' name='section' value='$section'> 
                    <button name=pageNum value=$totalPagesAmount>".$totalPagesAmount."</button>
                ";
            }
            echo "
            </form>
            ";
            if($currentPage < $totalPagesAmount){
                $nextPage=$currentPage+1;
                echo "
                <form method='get' action='main.php?section=$section&pageNum=$nextPage'>
                    <input type='hidden' name='section' value='$section'> 
                    <button name=pageNum value=$nextPage>"."Next >>"."</button>
                </form>
                ";
            }
            else{
                echo"<button name=pageNum>"."Next >>"."</button>";
            }
        echo "
        </tr></table>
        </div>
        </center>
        ";
}


function isAdmin($conn, $username){ //returns true if user is admin
    $query = "SELECT username FROM users WHERE isAdmin=1 AND username='$username'";
    $result = mysqli_query($conn, $query);
    
    return mysqli_num_rows($result) > 0;
}

function isClosedPost($conn, $id){ //returns true if user is post was closed
    $query = "SELECT id FROM threads WHERE isClosed=1 AND id='$id'";
    $result = mysqli_query($conn, $query);
    
    return mysqli_num_rows($result) > 0;
}



?>

