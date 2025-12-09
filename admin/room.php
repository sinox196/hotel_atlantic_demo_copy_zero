<?php
session_start();
include '../config.php';

// --- LOGIC TO UPDATE PRICES ---
if (isset($_POST['update_price'])) {
    $id = $_POST['type_id'];
    $price = $_POST['price'];
    $price_breakfast = $_POST['price_breakfast'];
    
    $upq = "UPDATE room_type SET price = '$price', price_breakfast = '$price_breakfast' WHERE id = '$id'";
    mysqli_query($conn, $upq);
    header("Location: room.php");
    exit;
}

// --- LOGIC TO ADD PHYSICAL ROOM ---
if (isset($_POST['addroom'])) {
    $typeofroom = $_POST['troom'];
    $typeofbed = $_POST['bed'];
    $sql = "INSERT INTO room(type,bedding) VALUES ('$typeofroom', '$typeofbed')";
    $result = mysqli_query($conn, $sql);
    if ($result) {
        header("Location: room.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hotel Atlantic - Admin</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" href="css/room.css">
    <style>
        .price-card { background: #fff; border-radius: 10px; padding: 15px; margin-bottom: 20px; box-shadow: 0 4px 8px rgba(0,0,0,0.1); }
        .room-container { display: flex; flex-wrap: wrap; justify-content: center; gap: 20px; margin-top: 20px; }
        /* Keeping existing roombox styles */
        .roombox {
            height: 230px; width: 230px; display: flex; flex-direction: column;
            justify-content: center; color: #0a0d2d; border-radius: 10px;
        }
        .roomboxsuperior { background-color:#2407fc8e; }
        .roomboxdelux { background-color:#fa8393c8; }
        .roomboxsingle { background-color:#07fcdb8e; }
    </style>
</head>

<body>
    <div class="container mt-5" style="padding-top: 20px;">
        
        <div class="row mb-5">
            <div class="col-12">
                <h3 class="mb-3" style="color: #0a0d2d; border-bottom: 2px solid #0a0d2d; padding-bottom: 10px;">Gestion des Prix (Par Nuit)</h3>
            </div>
            <?php
            $priceSql = "SELECT * FROM room_type";
            $priceRe = mysqli_query($conn, $priceSql);
            if(mysqli_num_rows($priceRe) > 0) {
                while($row = mysqli_fetch_array($priceRe)){
                    echo '
                    <div class="col-md-4">
                        <div class="price-card">
                            <h5 class="text-primary">'.$row['name'].'</h5>
                            <form method="POST">
                                <input type="hidden" name="type_id" value="'.$row['id'].'">
                                <div class="mb-2">
                                    <label class="small fw-bold">Logement Simple (DT)</label>
                                    <input type="number" name="price" class="form-control" value="'.$row['price'].'" step="0.01" required>
                                </div>
                                <div class="mb-3">
                                    <label class="small fw-bold">Avec Petit Déjeuner (DT)</label>
                                    <input type="number" name="price_breakfast" class="form-control" value="'.$row['price_breakfast'].'" step="0.01" required>
                                </div>
                                <button type="submit" name="update_price" class="btn btn-sm btn-success w-100">Mettre à jour</button>
                            </form>
                        </div>
                    </div>';
                }
            } else {
                echo "<div class='col-12'><p class='alert alert-warning'>Table 'room_type' vide ou inexistante. Veuillez exécuter le script SQL.</p></div>";
            }
            ?>
        </div>

        <div class="addroomsection position-relative bg-dark p-3 rounded text-white mb-4" style="height: auto; width:100%;">
            <h4 class="mb-3">Ajouter une Chambre (Inventaire Physique)</h4>
            <form action="" method="POST" class="d-flex gap-3 align-items-end flex-wrap">
                <div class="flex-grow-1">
                    <label for="troom">Type de Chambre :</label>
                    <select name="troom" class="form-control" required>
                        <option value selected disabled>Select Room Type</option>
                        <option value="Suite">Suite</option>
                        <option value="Chambre Double">Chambre Double</option>
                        <option value="Chambre Single">Chambre Single</option>
                    </select>
                </div>
                <div class="flex-grow-1">
                    <label for="bed">Type de Lit :</label>
                    <select name="bed" class="form-control" required>
                        <option value selected disabled>Select Bedding</option>
                        <option value="Single">Single</option>
                        <option value="Double">Double</option>
                        <option value="Triple">Triple</option>
                        <option value="Quad">Quad</option>
                        <option value="None">None</option>
                    </select>
                </div>
                <button type="submit" class="btn btn-primary" name="addroom">Ajouter</button>
            </form>
        </div>

        <div class="room-container">
            <?php
            $sql = "select * from room";
            $re = mysqli_query($conn, $sql);
            while ($row = mysqli_fetch_array($re)) {
                $id = $row['type'];
                $cls = "";
                if($id == "Suite") $cls = "roomboxsuperior";
                else if($id == "Chambre Double") $cls = "roomboxdelux";
                else if($id == "Chambre Single") $cls = "roomboxsingle";

                echo "<div class='roombox $cls'>
                        <div class='text-center no-boder'>
                            <i class='fa-solid fa-bed fa-4x mb-2'></i>
                            <h3>" . $row['type'] . "</h3>
                            <div class='mb-1'>" . $row['bedding'] . "</div>
                            <a href='roomdelete.php?id=". $row['id'] ."'><button class='btn btn-danger'>Delete</button></a>
                        </div>
                    </div>";
            }
            ?>
        </div>
    </div>
</body>
</html>