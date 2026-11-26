<?php
function renderPosts($conn, $query){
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

function renderPageBtns($conn){
    $query = "SELECT id FROM threads";

    $rows = mysqli_num_rows(mysqli_query($conn, $query));
    
    $pagesAmount = ceil($rows / 10); 
        echo"<table><tr>";
        for($i = 1; $i <= $pagesAmount; $i++){
            echo "
            <form method='get' action='main.php?i=$i'>
            ";
            echo "
                <button name=pageNum value='$i'>".$i."</button>
            ";
            echo "
            </form>
            ";
        }
        echo "</tr></table>";
        // $i=2;
        // echo"<form action='page2.php' method='GET'>
        //         <button name='i' value='$i'>$i</button>
        //     </form>
        //     ";
}
?>
