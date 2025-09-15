<?php
include "config.php";

$id = $_GET['id'];

$op="";
    $med = pg_fetch_row(pg_query($con , "select * from apointment where a_id=$id"));
    $pres = pg_fetch_row(pg_query($con , "select * from precription where a_id=$id"));
    $sql = pg_fetch_row(pg_query($con , "select * from doc where d_id= ".$med[3]));
    $pat = pg_fetch_row(pg_query($con , "select * from patient where p_id=$med[2]"));
    $op .= <<<EOD
                        <div class="add">
                        <h4>PRESCRIPTION</h4>
                        </div>
                        <div class="flx">
                            <h6>NAME : <span>  $pat[1]  $pat[2]  $pat[3]   </span></h6>
                            <h6>DATE : <span> 19/12/2024 </span></h6>
                            <h6>TIME : <span> 18:22:11 </span></h6>
                            <h6>ASSIGNED BY  :<span> $sql[1]  $sql[2]  $sql[3]  </span></h6>
                        </div>
                        <div class="flx">
                            <h6>BLOOD GROUP : <span> $pat[9] </span></h6>
                            <h6>DOB : <span> $pat[6];?> </span></h6>
                            <h6>weight : <span> $pres[3] </span></h6>
                            <h6>height : <span>  $pres[4] </span></h6>
                            
                        </div>
                        <div class="pres">
                            <h5>MEDICINES</h5>
                            <div class="pres1">
                                <table>
                                    <thead>
                                    <tr>
                                        <th class="sr">SR . NO</th>
                                        <th>NAME</th>
                                        <th class="sm">QUANTITY</th>
                                        <th class="sm">TIMINGS</th>
                                    </tr>
                                    </thead>
                                    <tbody id="tbdy">
                EOD;

                                        $i=0;
                                            $sqla = pg_query($con , "select * from med where a_id=$id ");
                                            while($r  = pg_fetch_row($sqla)){
                                                $i++;
                                                $op .= <<<EOD
                                                        <tr>
                                                        <td>$i</td>
                                                        <td>$r[1]</td>
                                                        <td>$r[2]</td>
                                                        <td>$r[3]-$r[4]-$r[5]</td>
                                                        </tr>
                                                EOD;
                                            }
            $op .= <<<EOD
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        
                    </div>

            EOD;

            echo $op;   

?>