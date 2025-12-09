<?php
include '../config.php';

$id = $_GET['id'];

$sql ="Select * from roombook where id = '$id'";
$re = mysqli_query($conn,$sql);
while($row=mysqli_fetch_array($re)) {
	$Name = $row['Name'];
    $Email = $row['Email'];
    $RoomType = $row['RoomType'];
    $Meal = $row['Meal'];
    $cin = $row['cin'];
    $cout = $row['cout'];
    $days = $row['nodays'];
    $stat = $row['stat'];
}

if($stat == "NotConfirm")
{
    $sql = "UPDATE roombook SET stat = 'Confirm' WHERE id = '$id'";
    $result = mysqli_query($conn,$sql);

    if($result){
        // Calculate Price
        $rate = 0;
        if ($RoomType == "Chambre Single") {
            $rate = ($Meal == "Petit Dejeuner") ? 90 : 80;
        } else if ($RoomType == "Chambre Double") {
            $rate = ($Meal == "Petit Dejeuner") ? 140 : 120;
        } else if ($RoomType == "Suite") {
            $rate = ($Meal == "Petit Dejeuner") ? 240 : 200;
        }
        
        $finalTotal = $rate * $days;
        
        // Update Payment table
        $psql = "UPDATE payment SET finaltotal = '$finalTotal', meal = '$Meal' WHERE id = '$id'";
        mysqli_query($conn,$psql);

        header("Location:roombook.php");
    }
} else {
    header("Location:roombook.php");
}
?>