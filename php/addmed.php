<?php
    include "config.php";

    $id = $_GET['id'];
    $msg = $_GET['med'];
    $qty = $_GET['qty'];
    $m = $_GET['m'];
    $d = $_GET['d'];
    $n = $_GET['n'];

    if(!empty($id) && !empty($msg) && !empty($qty) ){
    $sql = pg_query($con , "insert into med(m_name , m_qty , m , d , n , a_id) values('{$msg}' , {$qty} , {$m} ,{$d} ,{$n} ,{$id})");
    if($sql){
        $i=0;
                                    $sqla = pg_query($con , "select * from med where a_id=$id");
                                    while($r  = pg_fetch_row($sqla)){
                                        $i++;
                                        echo <<<EOD
                                                <tr>
                                                <td>$i</td>
                                                <td>$r[1]</td>
                                                <td>$r[2]</td>
                                                <td>$r[3]-$r[4]-$r[5]</td>
                                                </tr>
                                        EOD;
                                    }
    }
    }else{
        echo "error";
    }
?>