<?php
    session_start();
    include "config.php";
    $sql22 = pg_fetch_row(pg_query($con , "select * from patient where unique_id= ".$_SESSION['unique_id']));
    $rid = $_GET['rid'];
    

    $sqlr =  pg_fetch_row(pg_query($con , "select * from file where fid=".$rid));
    
    $op = <<<EOD
            <h3>$sqlr[1]</h3>
            <h5>TYPE : $sqlr[3] </h5>
            <h5>DESCRIPTION : $sqlr[4] </h5>
    EOD;
    
    echo $op;



?>