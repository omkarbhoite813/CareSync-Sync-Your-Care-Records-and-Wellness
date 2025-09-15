<?php
    session_start();
    include_once "config.php";
    $no = $_GET['no'];
    $id = $_GET['id'];
    $did = $_GET['did'];
    
    if($no == 1){
        $sql = pg_query($con , "update apointment set a_status='APPROVED' where a_id=$id");
        if($sql){
            $a = pg_query($con , "select * from apointment where d_id=$did  ");
            $i=1;
            while($row = pg_fetch_row($a)){
                $sqlp = pg_fetch_row(pg_query($con , "select * from patient where p_id=$row[2]"));
                $op = <<<EOD
                        <div class="med1">
                        <h2>SR . NO : $i </h2>
                        <h2>PARTIENT NAME : $sqlp[1]</h2>
                        <h2>STATUS : $row[4]</h2>
                        
                        <div class="apprej">
                        <button class="rj" onclick="f1(1,$did,$id)">APPROVE</button>
                        <button class="ap" onclick="f1(2,$did,$id)">REJECT</button>
                        </div>
                        </div>
                EOD;
                $i++;
                echo $op;
            }
        }
    }
    if($no == 2){
        $sql = pg_query($con , "update apointment set a_status='REJECT' where a_id=$id");
        if($sql){
            $a = pg_query($con , "select * from apointment where d_id=$did ");
            $i=1;
            while($row = pg_fetch_row($a)){
                $sqlp = pg_fetch_row(pg_query($con , "select * from patient where p_id=$row[2]"));
                $op = <<<EOD
                        <div class="med1">
                        <h2>SR . NO : $i </h2>
                        <h2>PARTIENT NAME : $sqlp[1]</h2>
                        <h2>STATUS : $row[4]</h2>
                        
                        <div class="apprej">
                        <button class="rj" onclick="f1(1,$did,$id)">APPROVE</button>
                        <button class="ap" onclick="f1(2,$did,$id)">REJECT</button>
                        </div>
                        </div>
                EOD;
                $i++;
                echo $op;
            }
        }
    }
?>