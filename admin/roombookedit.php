<?php
include '../config.php';

$id = $_GET['id'];

$sql ="Select * from roombook where id = '$id'";
$re = mysqli_query($conn,$sql);
while($row=mysqli_fetch_array($re)) {
    $Name = $row['Name'];
    $Email = $row['Email'];
    $Country = $row['Country'];
    $Phone = $row['Phone'];
    $cin = $row['cin'];
    $cout = $row['cout'];
    $roomTypeStored = $row['RoomType'];
    $mealStored = $row['Meal'];
}

if (isset($_POST['guestdetailedit'])) {
    $EditName = $_POST['Name'];
    $EditEmail = $_POST['Email'];
    $EditPhone = $_POST['Phone'];
    $EditRoomType = $_POST['RoomType'];
    $EditMeal = $_POST['Meal'];
    $Editcin = $_POST['cin'];
    $Editcout = $_POST['cout'];

    // Calculate Days
    $days = (strtotime($Editcout) - strtotime($Editcin)) / (60 * 60 * 24);
    if($days <= 0) $days = 1;

    // Update Roombook
    $sql = "UPDATE roombook SET Name='$EditName', Email='$EditEmail', Phone='$EditPhone', RoomType='$EditRoomType', Meal='$EditMeal', cin='$Editcin', cout='$Editcout', nodays='$days' WHERE id = '$id'";
    mysqli_query($conn, $sql);

    // Pricing Logic
    $rate = 0;
    if ($EditRoomType == "Chambre Single") {
        $rate = ($EditMeal == "Petit Dejeuner") ? 90 : 80;
    } else if ($EditRoomType == "Chambre Double") {
        $rate = ($EditMeal == "Petit Dejeuner") ? 140 : 120;
    } else if ($EditRoomType == "Suite") {
        $rate = ($EditMeal == "Petit Dejeuner") ? 240 : 200;
    }

    $finalTotal = $rate * $days;

    // Update Payment
    $psql = "UPDATE payment SET Name='$EditName', Email='$EditEmail', RoomType='$EditRoomType', Meal='$EditMeal', cin='$Editcin', cout='$Editcout', noofdays='$days', finaltotal='$finalTotal' WHERE id = '$id'";
    mysqli_query($conn,$psql);

    header("Location:roombook.php");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Reservation</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css"/>
    <link rel="stylesheet" href="./css/roombook.css">
    <style>
        #editpanel{ position: fixed; z-index: 1000; height: 100%; width: 100%; display: flex; justify-content: center; background-color: #00000079; }
        #editpanel .guestdetailpanelform{ height: 620px; width: 1170px; background-color: #ccdff4; border-radius: 10px; position: relative; top: 20px; }
    </style>
</head>
<body>
    <div id="editpanel">
        <form method="POST" class="guestdetailpanelform">
            <div class="head">
                <h3>EDIT RESERVATION</h3>
                <a href="./roombook.php"><i class="fa-solid fa-circle-xmark"></i></a>
            </div>
            <div class="middle">
                <div class="guestinfo">
                    <h4>Guest information</h4>
                    <input type="text" name="Name" value="<?php echo $Name ?>" placeholder="Name">
                    <input type="email" name="Email" value="<?php echo $Email ?>" placeholder="Email">
                    <input type="text" name="Phone" value="<?php echo $Phone ?>" placeholder="Phone">
                </div>

                <div class="reservationinfo">
                    <h4>Reservation information</h4>
                    <select name="RoomType" class="selectinput">
                        <option value="Suite" <?php if($roomTypeStored=="Suite") echo 'selected'; ?>>Suite</option>
                        <option value="Chambre Double" <?php if($roomTypeStored=="Chambre Double") echo 'selected'; ?>>Chambre Double</option>
						<option value="Chambre Single" <?php if($roomTypeStored=="Chambre Single") echo 'selected'; ?>>Chambre Single</option>
                    </select>
                    <select name="Meal" class="selectinput">
						<option value="Logement Simple" <?php if($mealStored=="Logement Simple") echo 'selected'; ?>>Logement Simple</option>
                        <option value="Petit Dejeuner" <?php if($mealStored=="Petit Dejeuner") echo 'selected'; ?>>Petit Déjeuner</option>
					</select>
                    <div class="datesection">
                        <span><label>Check-In</label><input name="cin" type="date" value="<?php echo $cin ?>"></span>
                        <span><label>Check-Out</label><input name="cout" type="date" value="<?php echo $cout ?>"></span>
                    </div>
                </div>
            </div>
            <div class="footer">
                <button class="btn btn-success" name="guestdetailedit">Edit</button>
            </div>
        </form>
    </div>
</body>
</html>