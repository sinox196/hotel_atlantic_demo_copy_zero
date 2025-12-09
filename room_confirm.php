<?php
include 'config.php';
include 'languages.php';
session_start();

$errors = [];
$bookingData = [];
$show_success_popup = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['roomType']) && !isset($_POST['final_confirm'])) {
    $bookingData = [
        'roomType' => $_POST['roomType'],
        'mealPlan' => $_POST['mealPlan'],
        'selectedLunch' => $_POST['selectedLunch'] ?? '', // New
        'lunchTotal' => $_POST['lunchTotal'] ?? 0, // New
        'cin' => $_POST['cin'],
        'cout' => $_POST['cout'],
        'numNights' => (int)$_POST['numNights'],
        'finalTotal' => filter_var($_POST['finalTotal'], FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION),
    ];
} 
else if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['final_confirm'])) {
    $Name = trim($_POST['Name'] ?? '');
    $Email = trim($_POST['Email'] ?? '');
    $Phone = trim($_POST['Phone'] ?? '');
    $Country = $_POST['Country'] ?? '';
    
    $RoomType = $_POST['roomType'];
    $Meal = $_POST['mealPlan'];
    $LunchStr = $_POST['selectedLunch'];
    $LunchTotal = $_POST['lunchTotal'];
    $cin = $_POST['cin'];
    $cout = $_POST['cout'];
    $numNights = (int)$_POST['numNights'];
    $finalTotal = $_POST['finalTotal'];
    
    if (empty($Name) || empty($Phone)) {
        $errors[] = "Name and Phone are mandatory.";
    }

    if (empty($errors)) {
        $Bed = "Standard";
        $NoofRoom = 1; 
        $stat = "NotConfirm";

        // Insert into Roombook (Added Lunch column)
        $sql = "INSERT INTO roombook (Name, Email, Country, Phone, RoomType, Bed, Meal, Lunch, NoofRoom, cin, cout, nodays, stat) 
                VALUES ('$Name', '$Email', '$Country', '$Phone', '$RoomType', '$Bed', '$Meal', '$LunchStr', '$NoofRoom', '$cin', '$cout', '$numNights', '$stat')";

        if (mysqli_query($conn, $sql)) {
            $last_id = mysqli_insert_id($conn);
            // Insert Payment (Added Lunch cols)
            $psql = "INSERT INTO payment (id, Name, Email, RoomType, Bed, NoofRoom, cin, cout, noofdays, meal, Lunch, LunchTotal, finaltotal) 
                     VALUES ('$last_id', '$Name', '$Email', '$RoomType', '$Bed', '$NoofRoom', '$cin', '$cout', '$numNights', '$Meal', '$LunchStr', '$LunchTotal', '$finalTotal')";
            mysqli_query($conn, $psql);
            $show_success_popup = true;
        } else {
            $errors[] = "Database Error: " . mysqli_error($conn);
        }
    }
    $bookingData = [
        'roomType' => $RoomType,
        'mealPlan' => $Meal,
        'selectedLunch' => $LunchStr,
        'cin' => $cin,
        'cout' => $cout,
        'numNights' => $numNights,
        'finalTotal' => $finalTotal,
    ];
} else {
    header("Location: home.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="<?php echo $lang_code; ?>" dir="<?php echo $t['dir']; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Confirm</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
    <style>.container { max-width: 900px; } .card { border: none; box-shadow: 0 0 15px rgba(0,0,0,0.1); }</style>
</head>
<body>
    <div class="container my-5">
        <h2 class="mb-4 text-center"><?php echo $t['res_info']; ?></h2>
        <?php if (!empty($errors)): ?>
            <div class="alert alert-danger"><?php echo implode("<br>", $errors); ?></div>
        <?php endif; ?>

        <div class="card p-4 mb-4">
            <h4><?php echo $t['price_details']; ?></h4>
            <p><strong>Type:</strong> <?php echo $bookingData['roomType']; ?></p>
            <p><strong>Pension:</strong> <?php echo $bookingData['mealPlan']; ?></p>
            <?php if(!empty($bookingData['selectedLunch'])): ?>
                <p><strong>Déjeuner:</strong> <?php echo $bookingData['selectedLunch']; ?></p>
            <?php endif; ?>
            <p><strong>Dates:</strong> <?php echo $bookingData['cin']; ?> to <?php echo $bookingData['cout']; ?></p>
            <h3 class="text-success text-end">Total: <?php echo $bookingData['finalTotal']; ?> DT</h3>
        </div>

        <div class="card p-4">
            <form action="room_confirm.php" method="POST">
                <input type="text" class="form-control mb-3" name="Name" placeholder="<?php echo $t['name']; ?>" required>
                <input type="text" class="form-control mb-3" name="Phone" placeholder="<?php echo $t['phone']; ?>" required>
                <input type="text" class="form-control mb-3" name="Country" placeholder="<?php echo $t['country']; ?>">
                <input type="email" class="form-control mb-3" name="Email" placeholder="<?php echo $t['email']; ?>">

                <?php foreach ($bookingData as $key => $value): ?>
                    <input type="hidden" name="<?php echo htmlspecialchars($key); ?>" value="<?php echo htmlspecialchars($value); ?>">
                <?php endforeach; ?>

                <button type="submit" name="final_confirm" class="btn btn-success w-100 btn-lg"><?php echo $t['submit']; ?></button>
            </form>
        </div>
    </div>

    <?php if ($show_success_popup): ?>
    <script>
        setTimeout(function() {
            swal({ title: 'Confirmed!', icon: 'success', button: false, timer: 2000 }).then(() => { window.location.href = 'home.php'; });
        }, 100); 
    </script>
    <?php endif; ?>
</body>
</html>