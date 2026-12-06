<?php
function renderPosts($conn, $query){ //displays posts based on particular section
    
    $result = mysqli_query($conn, $query);      //creating object $result
    
        
        $postPerPage = 0;
          
            echo"
                    <center>
                        <table id='MainPosts' style='width:100%'>
                ";
        
        while($row = mysqli_fetch_assoc($result)){  
            //each call of mysqli_fetch_assoc() reads Next row from database as an associative array
            
            if ($postPerPage < 10) {
                echo "
        <tr class='thread-row thread-card'>
        <td id='author' class='secondary-text'><a href='profile.php?user=" . urlencode($row['username']) . "'>" . htmlspecialchars($row['username']) . "</a></td> <td id='title'><strong><h4><a href='postSection.php?id=" . (int)$row['id'] . "'>" . htmlspecialchars($row['title']) . "</a></h4></strong></td> <td id='time' class='secondary-text'>" . htmlspecialchars($row['created_at']) . "</td>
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




//TODO user can go to the Next page, but previous page dispears and he can't travel on pages before,
//also starting from page 12 buttons start to disapear.
//make it display very first page as default.
//make arrows to go to the Next and previous pages.
//make fixed amount of b uttons so buttons doesn't disapear

//button 11 dispaeres on page 12, because it doesn't render previous button, since we're alway increasing $startDomain
//solution memorise previous index of button and render anyway

//to be able to go to previous page we have to memorise previous page and when user clicks arrowBack it should move to previous page

//Depending on $start page it creates lower and upper limit to generate buttons only within this limit
function renderPageBtns($conn, $section, $startDomain){   //calculates how many buttons need to be rendered based on amount of rows in particular section and renders buttons so user can go to the Next page
    $query = "SELECT threads.id, threads.section_id, sections.id, sections.section FROM threads
              JOIN sections ON threads.section_id = sections.id
              WHERE sections.section = '$section'
    ";
    

    $rows = mysqli_num_rows(mysqli_query($conn, $query));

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
            //Render first 3n pages button than "..." and a last n page button as user scroll pages moves forward by index
            //When user clicks on button I send an index to the Next section which I can use

            //refference https://www.airliners.net/forum/viewforum.php?f=3&sid=643c5a02056d332bf8afee7d06b0cec6&start=200
            //send to this function current page, create some kind of domain on start page, endpage, lastpage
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
    
    
    // echo"
    // <center>
    // <div class='renderButtons'>
    // <table><tr>";
    // for($i = 1; $i <= $totalPagesAmount; $i++){ 
    //     //Render first 3n pages button than "..." and a last n page button as user scroll pages moves forward by index
    //     //When user clicks on button I send an index to the Next section which I can use

    //     //refference https://www.airliners.net/forum/viewforum.php?f=3&sid=643c5a02056d332bf8afee7d06b0cec6&start=200
    //     //send to this function current page, create some kind of domain on start page, endpage, lastpage

    //     echo "
    //     <form method='get' action='main.php?section=$section&i=$i'>
    //     ";
    //     echo "
    //         <input type='hidden' name='section' value='$section'> 
    //         <button name=pageNum value='$i'>".$i."</button>
    //     ";
    //     echo "
    //     </form>
    //     ";
    // }
    // echo "</tr></table>
    // </dir>
    // </center>
    // ";
    
}




?>
