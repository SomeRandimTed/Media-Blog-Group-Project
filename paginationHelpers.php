<?php
function renderPosts($conn, $query){ //displays posts based on particular section
    
    $result = mysqli_query($conn, $query);      //creating object $result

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
    else{
        
        $postPerPage = 0;
          
            echo"
                    <center>
                        <table id='MainPosts' style='width:100%'>
                ";
        
        while($row = mysqli_fetch_assoc($result)){  
            //each call of mysqli_fetch_assoc() reads Next row from database as an associative array
            
            if ($postPerPage < 10) {
            $username = $row['username'];
            $id = $row['id'];
            $title = $row['title'];
            echo "
                        <tr class='thread-row thread-card'>
                        <td id='author' class='secondary-text'><a href='profile.php?user=$username'>" . $username . 
                        "</td> <td id='title'><strong><h4><a href='postSection.php?id=$id'>" . $title . 
                        "</a></h4></strong></td> <td id='time' class='secondary-text'>" . $row['created_at'] . "</td>
                        </tr>
                ";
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

    $endDomain = $startDomain + 2;  

        //I want user to be able to see first page even when he moves to Next page and previous buttons disapears
        //I want to make sure that user don't see dublicates of buttons
        if($startDomain == 1){  //if it's first page I render '1' button only in for block
            echo"
            <center>
            <div class='renderButtons'>
            <table><tr>
            <button name=pageNum>"."<< Previous"."</button>
            ";
        }
        else{ //if not first page render button 1 here and move to the for block
            $memPrevPage = $startDomain-1;

            echo"
            <center>
            <div class='renderButtons'>
            <table><tr>";

            $firstPage = 1;
            echo "
            <form method='get' action='main.php?section=$section&pageNum=$firstPage'>
            ";
            echo "
                <input type='hidden' name='section' value='$section'>
                <button name=pageNum value=$memPrevPage>"."<< Previous"."</button>
                <button name=pageNum value=$firstPage>1</button>
            ";
            echo "
            </form>
            ";
        }
        for($i = $startDomain; $i <=$endDomain; $i++){ 
            //Render first 3n pages button than and a last n page button as user scroll pages moves forward by index
        
            if($i < $totalPagesAmount){
                echo "
                <form method='get' action='main.php?section=$section&pageNum=$i'>
                ";
                echo "
                    <input type='hidden' name='section' value='$section'> 
                    <button name=pageNum value='$i'>".$i."</button>
                ";
                echo "
                </form>
                ";
            }
        }

        echo "
            <form method='get' action='main.php?section=$section&pageNum=$totalPagesAmount'>
            ";
            echo "
                <input type='hidden' name='section' value='$section'> 
                <button name=pageNum value=$totalPagesAmount>".$totalPagesAmount."</button>
            ";
            echo "
            </form>
            ";
            if($startDomain != $totalPagesAmount){
                $nextPage=$startDomain+1;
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



?>
