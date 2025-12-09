<?php
include 'config.php';
include 'languages.php';

// Get Room Type from URL, default to Suite
$roomType = $_GET['room_type'] ?? 'Suite';

// FETCH PRICES FROM DB
$priceArray = [];
$sql_p = "SELECT * FROM room_type";
$res_p = mysqli_query($conn, $sql_p);
if ($res_p) {
    while($row = mysqli_fetch_assoc($res_p)){
        $priceArray[$row['name']] = [
            'Logement Simple' => (float)$row['price'],
            'Petit Dejeuner' => (float)$row['price_breakfast']
        ];
    }
}
$jsonPrices = json_encode($priceArray);

// Room Descriptions
$descriptions = [
    'Suite' => ($lang_code == 'fr') ? 'Le summum du luxe...' : (($lang_code == 'ar') ? 'قمة الفخامة...' : 'The pinnacle of luxury...'),
    'Chambre Double' => ($lang_code == 'fr') ? 'Une suite somptueuse...' : (($lang_code == 'ar') ? 'جناح فاخر...' : 'A lavish and colorful suite...'),
    'Chambre Single' => ($lang_code == 'fr') ? 'Un espace lumineux...' : (($lang_code == 'ar') ? 'مساحة مشرقة...' : 'A bright, minimalist space...')
];

// Features
$common_features = [
    'fr' => [['icon' => 'fa-wifi', 'text' => 'WIFI Gratuit'], ['icon' => 'fa-tv', 'text' => 'TV'], ['icon' => 'fa-snowflake', 'text' => 'Climatisation (A/C)']],
    'en' => [['icon' => 'fa-wifi', 'text' => 'Free WIFI'], ['icon' => 'fa-tv', 'text' => 'TV'], ['icon' => 'fa-snowflake', 'text' => 'A/C']],
    'ar' => [['icon' => 'fa-wifi', 'text' => 'واي فاي مجاني'], ['icon' => 'fa-tv', 'text' => 'تلفاز'], ['icon' => 'fa-snowflake', 'text' => 'تكييف']]
];
$features_data = ['Suite' => $common_features, 'Chambre Double' => $common_features, 'Chambre Single' => $common_features];

$images = [
    'Suite' => ['image/hotel1photo.webp', 'image/hotel1.jpg', 'image/hotel3.jpg', 'image/hotel2photo.jpg'],
    'Chambre Double' => ['image/hotel2photo.jpg', 'image/hotel2.jpg', 'image/hotel4.jpg', 'image/hotel3.jpg'],
    'Chambre Single' => ['image/hotel4photo.jpg', 'image/hotel2.jpg', 'image/hotel3.jpg', 'image/hotel4.jpg']
];

$desc = $descriptions[$roomType] ?? $descriptions['Suite'];
$feat = $features_data[$roomType][$lang_code] ?? $features_data['Suite']['en'];
$imgs = $images[$roomType] ?? $images['Suite'];

// FETCH MEALS
$meals_query = "SELECT * FROM meals";
$meals_result = mysqli_query($conn, $meals_query);
$meals = [];
if ($meals_result) { while ($row = mysqli_fetch_assoc($meals_result)) { $meals[] = $row; } }
?>

<!DOCTYPE html>
<html lang="<?php echo $lang_code; ?>" dir="<?php echo $t['dir']; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $roomType ?> | <?php echo $t['title']; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css">
    <link rel="stylesheet" href="./css/room_detail.css">
    <style> 
        .lang-switch { margin-left: auto; display: flex; gap: 10px; margin-right:20px;} 
        .lang-btn { text-decoration: none; color: black; font-weight: bold; }
        .meal-extra-label { font-size: 0.9rem; color: #555; }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-light bg-light sticky-top">
        <div class="container-fluid">
            <a class="navbar-brand" href="home.php">
                <img src="./image/bluebirdlogo.png" alt="Logo" height="30" class="d-inline-block align-text-top">
                <?php echo $t['title']; ?>
            </a>
            <div class="lang-switch">
                <a href="?room_type=<?php echo $roomType; ?>&lang=fr" class="lang-btn">FR</a>
                <a href="?room_type=<?php echo $roomType; ?>&lang=en" class="lang-btn">EN</a>
                <a href="?room_type=<?php echo $roomType; ?>&lang=ar" class="lang-btn">AR</a>
            </div>
            <div class=""><a href="home.php" class="btn btn-secondary me-2"><?php echo $t['rooms']; ?></a></div>
        </div>
    </nav>

     <div class="container my-5">
        <div class="row">
            <div class="col-lg-8">
                <h1 class="mb-3" id="displayRoomType"><?php echo $roomType; ?></h1>
                <div id="roomCarousel" class="carousel slide mb-4" data-bs-ride="carousel">
                    <div class="carousel-inner rounded shadow">
                        <?php foreach ($imgs as $index => $image): ?>
                            <div class="carousel-item <?php echo $index === 0 ? 'active' : ''; ?>">
                                <img src="./<?php echo $image; ?>" class="d-block w-100 room-image" alt="Room Image">
                            </div>
                        <?php endforeach; ?>
                    </div>
                     <button class="carousel-control-prev" type="button" data-bs-target="#roomCarousel" data-bs-slide="prev"><span class="carousel-control-prev-icon"></span></button>
                    <button class="carousel-control-next" type="button" data-bs-target="#roomCarousel" data-bs-slide="next"><span class="carousel-control-next-icon"></span></button>
                </div>
                <div class="card p-4 shadow-sm mb-4">
                    <h3 class="card-title"><?php echo $t['overview']; ?></h3>
                    <p class="card-text"><?php echo $desc; ?></p>
                </div>
                <div class="card p-4 shadow-sm mb-4">
                    <h3 class="card-title"><?php echo $t['key_features']; ?></h3>
                    <div class="row">
                        <?php foreach ($feat as $f): ?>
                            <div class="col-md-4 mb-3 d-flex align-items-center">
                                <i class="fa-solid <?php echo $f['icon']; ?> text-primary fa-2x me-3"></i> 
                                <span class="fw-bold"><?php echo $f['text']; ?></span>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card sticky-top reservation-card shadow-lg p-4" id="reservationFormCard">
                    <h3 class="text-center mb-4"><?php echo $t['book']; ?></h3>
                    <form action="#" method="POST">
                        <div class="mb-3">
                            <label for="checkInDate" class="form-label"><?php echo $t['checkin']; ?></label>
                            <input type="date" class="form-control" id="checkInDate" required>
                        </div>
                        <div class="mb-3">
                            <label for="checkOutDate" class="form-label"><?php echo $t['checkout']; ?></label>
                            <input type="date" class="form-control" id="checkOutDate" required>
                        </div>
                        <div class="mb-3 border-bottom pb-3">
                            <label class="form-label fw-bold"><?php echo $t['meal']; ?></label>
                            <div class="form-check">
                                <input class="form-check-input meal-option" type="radio" name="mealPlan" id="mealSimple" value="Logement Simple" checked>
                                <label class="form-check-label" for="mealSimple"><?php echo $t['logement_simple']; ?></label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input meal-option" type="radio" name="mealPlan" id="mealBreakfast" value="Petit Dejeuner">
                                <label class="form-check-label" for="mealBreakfast"><?php echo $t['petit_dejeuner']; ?></label>
                            </div>
                        </div>
                        <div class="mb-4">
                            <label class="form-label fw-bold">Déjeuner (Optionnel / Jour):</label>
                            <?php if(count($meals) > 0): ?>
                                <?php foreach($meals as $m): ?>
                                    <div class="form-check d-flex justify-content-between align-items-center mb-2">
                                        <div>
                                            <input class="form-check-input lunch-option" type="checkbox" id="lunch_<?php echo $m['id']; ?>" value="<?php echo $m['name']; ?>" data-price="<?php echo $m['price']; ?>">
                                            <label class="form-check-label meal-extra-label" for="lunch_<?php echo $m['id']; ?>"><?php echo $m['name']; ?></label>
                                        </div>
                                        <span class="text-primary fw-bold small">+<?php echo $m['price']; ?> DT</span>
                                    </div>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <p class="small text-muted">Aucun menu disponible pour le moment.</p>
                            <?php endif; ?>
                        </div>
                        <div class="mb-4 p-3 bg-light rounded" id="priceSummary">
                            <h5 class="text-primary"><?php echo $t['price_details']; ?>:</h5>
                            <p class="mb-1"><?php echo $t['rate_per_night']; ?>: <span id="rateDisplay">...</span></p>
                            <p class="mb-1">Extras (Déjeuner): <span id="lunchTotalDisplay">0.00</span></p>
                            <p class="mb-1"><?php echo $t['nights']; ?>: <span id="numNights">0</span></p>
                            <h4 class="mt-2 pt-2 border-top"><?php echo $t['total']; ?>: <?php echo $t['currency']; ?> <span id="finalTotal">0.00</span></h4>
                        </div>
                        <button type="button" id="reserveButton" class="btn btn-success w-100 btn-lg" disabled><?php echo $t['book']; ?></button>
                    </form>
                </div>
            </div>
        </div>
     </div>

    <form id="bookingForm" action="room_confirm.php" method="POST">
        <input type="hidden" name="roomType" value="<?php echo $roomType; ?>">
        <input type="hidden" name="mealPlan" id="formMealPlan">
        <input type="hidden" name="selectedLunch" id="formSelectedLunch"> 
        <input type="hidden" name="lunchTotal" id="formLunchTotal">
        <input type="hidden" name="cin" id="formCheckIn">
        <input type="hidden" name="cout" id="formCheckOut">
        <input type="hidden" name="numNights" id="formNumNights">
        <input type="hidden" name="finalTotal" id="formFinalTotal">
    </form>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Define variable globally so external script can find it
        window.pricing = <?php echo $jsonPrices; ?>;
    </script>
    <script src="./javascript/room_detail.js"></script>
</body>
</html>