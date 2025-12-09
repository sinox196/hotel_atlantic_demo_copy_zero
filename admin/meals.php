<?php
session_start();
include '../config.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Meals</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css"/>
    <link rel="stylesheet" href="css/room.css"> <style>
        .mealbox {
            height: auto;
            width: 280px;
            margin: 20px;
            padding: 20px;
            background-color: #ffcccc;
            border-radius: 10px;
            text-align: center;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }
    </style>
</head>
<body>
    <div class="addroomsection">
        <form action="" method="POST">
            <label style="color:white;">Plat / Déjeuner :</label>
            <input type="text" name="meal_name" class="form-control" placeholder="Ex: Salade César" required>

            <label style="color:white;">Prix (DT) :</label>
            <input type="number" name="meal_price" class="form-control" placeholder="Ex: 25" step="0.01" required>

            <button type="submit" class="btn btn-success" name="addmeal">Ajouter</button>
        </form>

        <?php
        if (isset($_POST['addmeal'])) {
            $name = $_POST['meal_name'];
            $price = $_POST['meal_price'];

            $sql = "INSERT INTO meals (name, price) VALUES ('$name', '$price')";
            if (mysqli_query($conn, $sql)) {
                echo "<script>window.location.href='meals.php';</script>";
            } else {
                echo "<script>alert('Error adding meal');</script>";
            }
        }
        ?>
    </div>

    <div class="room">
        <?php
        $sql = "SELECT * FROM meals";
        $re = mysqli_query($conn, $sql);
        while ($row = mysqli_fetch_array($re)) {
            echo "<div class='mealbox'>
                    <i class='fa-solid fa-utensils fa-3x mb-3'></i>
                    <h3>" . htmlspecialchars($row['name']) . "</h3>
                    <h4 class='text-primary'>" . htmlspecialchars($row['price']) . " DT</h4>
                    <a href='mealdelete.php?id=". $row['id'] ."'><button class='btn btn-danger mt-2'>Supprimer</button></a>
                  </div>";
        }
        ?>
    </div>
</body>
</html>