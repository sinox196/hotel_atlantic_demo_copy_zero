<?php
session_start();
include '../config.php';

// Fetch Prices from DB for JS
$priceArray = [];
$sql_p = "SELECT * FROM room_type";
$res_p = mysqli_query($conn, $sql_p);
if($res_p) {
    while($row = mysqli_fetch_assoc($res_p)){
        $priceArray[$row['name']] = [
            'Logement Simple' => (float)$row['price'],
            'Petit Dejeuner' => (float)$row['price_breakfast']
        ];
    }
}
// Fallback if table is empty (prevents JS errors)
if(empty($priceArray)) {
    $priceArray = [
        'Chambre Single' => ['Logement Simple' => 0, 'Petit Dejeuner' => 0],
        'Chambre Double' => ['Logement Simple' => 0, 'Petit Dejeuner' => 0],
        'Suite' => ['Logement Simple' => 0, 'Petit Dejeuner' => 0]
    ];
}
$jsonPrices = json_encode($priceArray);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Hotel Atlantic - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css" />
    <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
    <link rel="stylesheet" href="./css/roombook.css">
</head>
<body>
    <div id="guestdetailpanel">
        <form action="" method="POST" class="guestdetailpanelform">
            <div class="head">
                <h3>RESERVATION</h3>
                <i class="fa-solid fa-circle-xmark" onclick="adduserclose()"></i>
            </div>
            <div class="middle">
                <div class="guestinfo">
                    <h4>Guest information</h4>
                    <input type="text" name="Name" placeholder="Enter Full name" required>
                    <input type="email" name="Email" placeholder="Enter Email">
                    <input type="text" name="Country" placeholder="Country">
                    <input type="text" name="Phone" placeholder="Enter Phoneno" required>
                </div>
                <div class="line"></div>
                <div class="reservationinfo">
                    <h4>Reservation information</h4>
                    <select name="RoomType" id="RoomType" class="selectinput">
						<option value="Suite" selected>Suite</option>
                        <option value="Chambre Double">Chambre Double</option>
						<option value="Chambre Single">Chambre Single</option>
                    </select>
                    <select name="Meal" id="Meal" class="selectinput">
						<option value="Logement Simple" selected>Logement Simple</option>
                        <option value="Petit Dejeuner">Petit Déjeuner</option>
					</select>
                    <div class="datesection">
                        <span><label>Check-In</label><input name="cin" id="cin" type="date" required></span>
                        <span><label>Check-Out</label><input name="cout" id="cout" type="date" required></span>
                    </div>
                    <div class="mt-3 text-center">
                        <h5 style="color: #0a0d2d;">Nights: <span id="numNights">0</span> | Total: <span id="totalPrice">0.00</span> DT</h5>
                    </div>
                </div>
            </div>
            <div class="footer">
                <button class="btn btn-success" name="guestdetailsubmit" id="submitBtn" disabled>Submit</button>
            </div>
        </form>

        <?php       
            if (isset($_POST['guestdetailsubmit'])) {
                // PHP Calculation (Backend Validation)
                $Name = $_POST['Name']; $Email = $_POST['Email']; $Country = $_POST['Country'];
                $Phone = $_POST['Phone']; $RoomType = $_POST['RoomType']; $Meal = $_POST['Meal'];
                $cin = $_POST['cin']; $cout = $_POST['cout'];

                $days = (strtotime($cout) - strtotime($cin)) / (60 * 60 * 24);
                if($days <= 0) $days = 1;

                // Fetch price again securely
                $psql = "SELECT * FROM room_type WHERE name='$RoomType'";
                $pres = mysqli_query($conn, $psql);
                $rate = 0;
                if(mysqli_num_rows($pres) > 0) {
                    $prow = mysqli_fetch_array($pres);
                    $rate = ($Meal == "Petit Dejeuner") ? $prow['price_breakfast'] : $prow['price'];
                }
                
                $finalTotal = $rate * $days;
                $stat = "Confirm";

                $sql = "INSERT INTO roombook(Name,Email,Country,Phone,RoomType,Bed,NoofRoom,Meal,cin,cout,stat,nodays) VALUES ('$Name','$Email','$Country','$Phone','$RoomType','Standard','1','$Meal','$cin','$cout','$stat','$days')";
                $result = mysqli_query($conn, $sql);

                if ($result) {
                    $last_id = mysqli_insert_id($conn);
                    $psql = "INSERT INTO payment (id, Name, Email, RoomType, Bed, NoofRoom, cin, cout, noofdays, meal, finaltotal) VALUES ('$last_id', '$Name', '$Email', '$RoomType', 'Standard', '1', '$cin', '$cout', '$days', '$Meal', '$finalTotal')";
                    mysqli_query($conn, $psql);
                    echo "<script>swal({ title: 'Reservation successful', icon: 'success'});</script>";
                } else {
                    echo "<script>swal({ title: 'Something went wrong', icon: 'error'});</script>";
                }
            }
        ?>
    </div>
    
    <div class="searchsection">
        <input type="text" name="search_bar" id="search_bar" placeholder="search..." onkeyup="searchFun()">
        <button class="adduser" id="adduser" onclick="adduseropen()"><i class="fa-solid fa-bookmark"></i> Add</button>
        <form action="./exportdata.php" method="post" style="display:inline;">
            <button class="exportexcel" id="exportexcel" name="exportexcel" type="submit"><i class="fa-solid fa-file-arrow-down"></i></button>
        </form>
    </div>

    <div class="roombooktable" class="table-responsive-xl">
        <?php
            $roombooktablesql = "SELECT * FROM roombook";
            $roombookresult = mysqli_query($conn, $roombooktablesql);
        ?>
        <table class="table table-bordered" id="table-data">
            <thead>
                <tr>
                    <th scope="col">Id</th>
                    <th scope="col">Name</th>
                    <th scope="col">Email</th>
                    <th scope="col">Phone</th>
                    <th scope="col">Room Type</th>
                    <th scope="col">Meal</th>
                    <th scope="col">Check-In</th>
                    <th scope="col">Check-Out</th>
                    <th scope="col">Status</th>
                    <th scope="col">Action</th>
                </tr>
            </thead>
            <tbody>
            <?php while ($res = mysqli_fetch_array($roombookresult)) { ?>
                <tr>
                    <td><?php echo $res['id'] ?></td>
                    <td><?php echo $res['Name'] ?></td>
                    <td><?php echo $res['Email'] ?></td>
                    <td><?php echo $res['Phone'] ?></td>
                    <td><?php echo $res['RoomType'] ?></td>
                    <td><?php echo $res['Meal'] ?></td>
                    <td><?php echo $res['cin'] ?></td>
                    <td><?php echo $res['cout'] ?></td>
                    <td><?php echo $res['stat'] ?></td>
                    <td class="action">
                        <?php if($res['stat'] != "Confirm") echo "<a href='roomconfirm.php?id=". $res['id'] ."'><button class='btn btn-success'>Confirm</button></a>"; 
                              else echo "<button class='btn btn-success' disabled>Confirmed</button>"; ?>
                        <a href="roombookedit.php?id=<?php echo $res['id'] ?>"><button class='btn btn-primary'>Edit</button></a>
                        <a href="roombookdelete.php?id=<?php echo $res['id'] ?>"><button class='btn btn-danger'>Delete</button></a>
                    </td>
                </tr>
            <?php } ?>
            </tbody>
        </table>
    </div>

    <script>
        window.prices = <?php echo $jsonPrices; ?>;
    </script>
    <script src="./javascript/roombook.js"></script>
</body>
</html>