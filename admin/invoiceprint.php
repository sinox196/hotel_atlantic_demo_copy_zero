<?php
ob_start();
include '../config.php';
$id = $_GET['id'];
$sql = "select * from payment where id = '$id' ";
$re = mysqli_query($conn, $sql);
while ($row = mysqli_fetch_array($re)) {
	$id = $row['id'];
	$Name = $row['Name'];
	$troom = $row['RoomType'];
	$meal = $row['meal'];
    $lunch = $row['Lunch']; // New
    $lunchTotal = $row['LunchTotal']; // New
	$cin = $row['cin'];
	$cout = $row['cout'];
	$fintot = $row['finaltotal'];
	$days = $row['noofdays'];
}

// Pricing Logic re-calculation for invoice display
$baseRate = 0;
$mealRate = 0; // The difference for Petit Dejeuner
if ($troom == "Chambre Single") { $baseRate = 80; if($meal=="Petit Dejeuner") $mealRate=10; }
if ($troom == "Chambre Double") { $baseRate = 120; if($meal=="Petit Dejeuner") $mealRate=20; }
if ($troom == "Suite")          { $baseRate = 200; if($meal=="Petit Dejeuner") $mealRate=40; }

$roomTotal = $baseRate * $days;
$pensionTotal = $mealRate * $days;
?>
<html>
<head>
	<meta charset="utf-8">
	<title>Invoice</title>
	<link rel="stylesheet" href="style.css">
    <style> /* ... same styles ... */ body{font-family:sans-serif;padding:20px;} table{width:100%;border-collapse:collapse;margin-top:20px;} th,td{border:1px solid #ddd;padding:10px;text-align:left;} .text-end{text-align:right;} </style>
</head>
<body>
	<header>
		<h1>Invoice #<?php echo $id; ?></h1>
        <p><strong>HOTEL ATLANTIC</strong></p>
	</header>
	<article>
        <p><strong>Guest:</strong> <?php echo $Name; ?></p>
        <p><strong>Stay:</strong> <?php echo $cin; ?> to <?php echo $cout; ?> (<?php echo $days; ?> nights)</p>
		
		<table>
			<thead>
				<tr>
					<th>Description</th>
					<th>Rate</th>
					<th>Total (DT)</th>
				</tr>
			</thead>
			<tbody>
				<tr>
					<td><?php echo $troom; ?> (Logement Simple)</td>
					<td><?php echo $baseRate; ?></td>
					<td><?php echo $roomTotal; ?></td>
				</tr>
                <?php if($pensionTotal > 0): ?>
				<tr>
					<td>Option: Petit Déjeuner</td>
					<td><?php echo $mealRate; ?></td>
					<td><?php echo $pensionTotal; ?></td>
				</tr>
                <?php endif; ?>
                <?php if($lunchTotal > 0): ?>
                <tr>
                    <td>Option: Déjeuner (<?php echo $lunch; ?>)</td>
                    <td>-</td>
                    <td><?php echo $lunchTotal; ?></td>
                </tr>
                <?php endif; ?>
			</tbody>
            <tfoot>
                <tr>
                    <th colspan="2" class="text-end">Grand Total</th>
                    <th><?php echo $fintot; ?> DT</th>
                </tr>
            </tfoot>
		</table>
	</article>
</body>
</html>
<?php ob_end_flush(); ?>