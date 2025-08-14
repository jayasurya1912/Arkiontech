<?php 

include ('connect.php');

$query = "SELECT * from blogs";
$query_run = mysqli_query($con,$query);

$result = [];

if(mysqli_num_rows($query_run)>0){

    foreach($query_run as $row){
        array_push($result ,$row);
    }
    header('content-type:applications/json');
    echo json_encode($result);
}

else{
    echo "<h4>No records found</h4>";
 }

?>