<?php
    include "config.php";

    $name = $_GET['name'];
    $qual = $_GET['qual'];
    $type = $_GET['type'];

    $sql = pg_query($con , "select * from doc where ((d_fname like '%$name%') or (d_mname like '%$name%') or (d_lname like '%$name%') ) and (d_qualification like '%$qual%') and (d_type like '%$type%')");
    $op="";
    while($res = pg_fetch_row($sql))
    {
        $op .= <<<EOD
                    <div class="docs1" onclick="location.href='p6.php?did=$res[0]'">
                    <img src="php/user_image/$res[17]" alt="">
                    <div class="s1">
                    <h4>NAME : $res[1]</h4>
                    <h5>LOCATION : $res[18]</h5>
                    <h5>SPECILIZATION : $res[5]</h5>
                    <h5>QUALIFICATION : $res[6]</h5>
                    </div>
                    </div>

        EOD;
    }

    echo $op;
?>
