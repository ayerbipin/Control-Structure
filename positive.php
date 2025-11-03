<?php
$numbers = [5, 3, 8, -1, 7]; 
foreach ($numbers as $num) {
    if ($num < 0) {
        break;
    }
    echo $num . " ";
}
?>
