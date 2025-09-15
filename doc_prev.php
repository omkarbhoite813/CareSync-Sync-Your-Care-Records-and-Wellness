<?php

    session_start();
    include_once "php/config.php";
    $sql = pg_fetch_row(pg_query($con , "select * from patient where unique_id= ".$_SESSION['unique_id']));
    $rid = $_GET['fid'];
    $sqlr =  pg_fetch_row(pg_query($con , "select * from file where fid=".$rid));
    
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>pdf</title>
    <style>
        .view{
            display: flex;
            justify-content: space-between;
            
        }
        .pdfview{
            min-width: 80%;
            height: 930px;
            border-radius: 20px;/*            
            box-shadow: 0 5px 10px rgba(0, 0, 0, 0.15);*/
            border: 2px solid #00000052;
        }
        .info{
            background: #f3f3f3fd;
            width: 20%;
            margin: 20px 10px;
            border-radius: 20px;
            padding: 40px 50px ;
            border: 1px solid #a1a1a181;
            
        }

        .info h4{
            font-size: 20px;
            font-weight: 700;
            
        } 
        .sp2{
            font-size: 18px;
            font-weight: 400;
            color: #000000;
        }
    </style>
</head>
<body>
    <div class="view">
        <iframe src="php/file_docs/<?php echo $sqlr[2]; ?>" frameborder="0"  class="pdfview"></iframe>
        <div class="info">
            <h1>Report Details </h1>
            <hr>
            <h3>NAME : <?php echo $sqlr[1] ?> </h3><!--
            <h4>Date Of Testing  : <span class="sp2"> 5/9/2020 </span>  </h4>
            <h4>Test Result : <span class="sp2" > Good </span>   </h4>
            <h4>Remark : <span class="sp2" > Need to improve </span></h4> -->
            <h3>DESCRIPTION : <?php echo $sqlr[4] ?> </h3>
            <h3>TYPE : <?php echo $sqlr[3] ?> </h3>
            
        </div>
    </div>
</body>
</html>