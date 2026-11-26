<?php


function renderPageBtns($conn){
    $query = "SELECT id FROM threads";

    $rows = mysqli_num_rows(mysqli_query($conn, $query));
    
    $pagesAmount = ceil($rows / 10); 
        echo"<table><tr>";
        for($i = 1; $i <= $pagesAmount; $i++){
            echo "
            <form method='get' action='page2.php?i=$i'>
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
