<?php
function renderPosts($conn, $query){ //displays posts based on particular section
    
    $result = mysqli_query($conn, $query);      //creating object $result
    
        
        $postPerPage = 0;
          
            echo"
                    <center> 
                        <table id='MainPosts'>
                ";
        
        while($row = mysqli_fetch_assoc($result)){  
            //each call of mysqli_fetch_assoc() reads next row from database as an associative array
            
            if ($postPerPage < 10) {
                echo "
                        <tr>
                        <td id='author'>" . $row['username'] . "</td> <td id='title'><a href='postSection.php'>" . $row['title'] . "</a></td> <td id='time'>" . $row['created_at'] . "</td>
                        </tr>
                ";
            }
            else{
                break;
            }
            $postPerPage++;
        }
        echo"
                </table>
                </center>
        ";
        
}

function renderPageBtns($conn, $section){   //calculates how many buttons need to be rendered based on amount of rows in particular section and renders buttons so user can go to the next page
    $query = "SELECT threads.id, threads.section_id, sections.id, sections.section FROM threads
              JOIN sections ON threads.section_id = sections.id
              WHERE sections.section = '$section'
    ";

    $rows = mysqli_num_rows(mysqli_query($conn, $query));

    $pagesAmount = ceil($rows / 10);

    
    echo"section is ". $section;
    echo"<table><tr>";
    for($i = 1; $i <= $pagesAmount; $i++){
        echo "
        <form method='get' action='main.php?section=$section&i=$i'>
        ";
        echo "
            <input type='hidden' name='section' value='$section'> 
            <button name=pageNum value='$i'>".$i."</button>
        ";
        echo "
        </form>
        ";
    }
    echo "</tr></table>";
    
}
?>
