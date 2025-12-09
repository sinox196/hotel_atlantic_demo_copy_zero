<?php
include 'config.php';
include 'languages.php'; // Include the language logic
?>

<!DOCTYPE html>
<html lang="<?php echo $lang_code; ?>" dir="<?php echo $t['dir']; ?>">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="./css/home.css">
    <title><?php echo $t['title']; ?></title>
    <style>
        .lang-switch { margin-left: 20px; display: flex; gap: 10px; }
        .lang-btn { text-decoration: none; color: black; font-weight: bold; padding: 5px; border: 1px solid #ccc; border-radius: 5px; }
        .lang-btn.active { background-color: #0040ff; color: white; border-color: #0040ff; }
        #guestdetailpanel { display: none; }
        #guestdetailpanel .middle { height: 450px; }
    </style>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css"/>
    <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
    <link rel="stylesheet" href="./admin/css/roombook.css">
</head>

<body>
  <nav>
    <div class="logo">
      <img class="bluebirdlogo" src="./image/bluebirdlogo.png" alt="logo">
      <p><?php echo $t['title']; ?></p>
    </div>
    <ul>
      <li><a href="#firstsection"><?php echo $t['home']; ?></a></li>
      <li><a href="about.php"><?php echo $t['about']; ?></a></li>
      <li><a href="#secondsection"><?php echo $t['rooms']; ?></a></li>
      <li><a href="#thirdsection"><?php echo $t['facilities']; ?></a></li>
      <li><a href="#contactus"><?php echo $t['contact']; ?></a></li>
      <div class="lang-switch">
          <a href="?lang=fr" class="lang-btn <?php echo $lang_code == 'fr' ? 'active' : ''; ?>">FR</a>
          <a href="?lang=en" class="lang-btn <?php echo $lang_code == 'en' ? 'active' : ''; ?>">EN</a>
          <a href="?lang=ar" class="lang-btn <?php echo $lang_code == 'ar' ? 'active' : ''; ?>">AR</a>
      </div>
    </ul>
  </nav>

  <section id="firstsection">
    <video autoplay muted loop id="bg-video">
        <source src="./image/hotel_cover.mp4" type="video/mp4">
        Your browser does not support the video tag.
    </video>
    
    <div class="video-overlay"></div>

    <div class="welcomeline" style="flex-direction: column;">
      <h1 class="welcometag"><?php echo $t['welcome']; ?></h1>
      <p class="slogan-text">
          <?php echo $t['slogan']; ?>
      </p>
      
      <a href="#secondsection" class="btn btn-primary cta-btn">
          <?php echo $t['reserve_now']; ?>
      </a>
    </div>

    <div id="guestdetailpanel">
        <form action="" method="POST" class="guestdetailpanelform">
            <div class="head">
                <h3><?php echo $t['reservation']; ?></h3>
                <i class="fa-solid fa-circle-xmark" onclick="closebox()"></i>
            </div>
            <div class="middle">
                <div class="guestinfo">
                    <h4><?php echo $t['guest_info']; ?></h4>
                    <input type="text" name="Name" placeholder="<?php echo $t['name']; ?>">
                    <input type="email" name="Email" placeholder="<?php echo $t['email']; ?>">
                    <?php
                    $countries = array("France", "USA", "India", "Morocco", "Tunisia", "Algeria", "Canada", "UK");
                    ?>
                    <select name="Country" class="selectinput">
						<option value selected><?php echo $t['select_country']; ?></option>
                        <?php foreach($countries as $value): echo '<option value="'.$value.'">'.$value.'</option>'; endforeach; ?>
                    </select>
                    <input type="text" name="Phone" placeholder="<?php echo $t['phone']; ?>">
                </div>

                <div class="line"></div>

                <div class="reservationinfo">
                    <h4><?php echo $t['res_info']; ?></h4>
                    <select name="RoomType" class="selectinput">
						<option value selected><?php echo $t['room_type']; ?></option>
                        <option value="Chambre Single"><?php echo $t['chambre_single']; ?></option>
                        <option value="Chambre Double"><?php echo $t['chambre_double']; ?></option>
                        <option value="Suite"><?php echo $t['suite']; ?></option>
                    </select>
                    <select name="Bed" class="selectinput">
						<option value selected><?php echo $t['bed_type']; ?></option>
                        <option value="Single">Single</option>
                        <option value="Double">Double</option>
						<option value="Triple">Triple</option>
                        <option value="Quad">Quad</option>
						<option value="None">None</option>
                    </select>
                    <select name="NoofRoom" class="selectinput">
						<option value selected><?php echo $t['no_room']; ?></option>
                        <option value="1">1</option>
                    </select>
                    <select name="Meal" class="selectinput">
						<option value selected><?php echo $t['meal']; ?></option>
                        <option value="Room only">Room only</option>
                        <option value="Breakfast">Breakfast</option>
						<option value="Half Board">Half Board</option>
						<option value="Full Board">Full Board</option>
					</select>
                    <div class="datesection">
                        <span>
                            <label for="cin"><?php echo $t['checkin']; ?></label>
                            <input name="cin" type ="date">
                        </span>
                        <span>
                            <label for="cout"><?php echo $t['checkout']; ?></label>
                            <input name="cout" type ="date">
                        </span>
                    </div>
                </div>
            </div>
            <div class="footer">
                <button class="btn btn-success" name="guestdetailsubmit"><?php echo $t['submit']; ?></button>
            </div>
        </form>

        <?php       
            if (isset($_POST['guestdetailsubmit'])) {
                $Name = $_POST['Name']; $Email = $_POST['Email']; $Country = $_POST['Country'];
                $Phone = $_POST['Phone']; $RoomType = $_POST['RoomType']; $Bed = $_POST['Bed'];
                $NoofRoom = $_POST['NoofRoom']; $Meal = $_POST['Meal']; $cin = $_POST['cin']; $cout = $_POST['cout'];

                if($Name == "" || $Email == "" || $Country == ""){
                    echo "<script>swal({ title: 'Fill the proper details', icon: 'error', });</script>";
                } else {
                    $sta = "NotConfirm";
                    $sql = "INSERT INTO roombook(Name,Email,Country,Phone,RoomType,Bed,NoofRoom,Meal,cin,cout,stat,nodays) VALUES ('$Name','$Email','$Country','$Phone','$RoomType','$Bed','$NoofRoom','$Meal','$cin','$cout','$sta',datediff('$cout','$cin'))";
                    $result = mysqli_query($conn, $sql);
                    if ($result) {
                        echo "<script>swal({ title: 'Reservation successful', icon: 'success', });</script>";
                    } else {
                        echo "<script>swal({ title: 'Something went wrong', icon: 'error', });</script>";
                    }
                }
            }
        ?>
      </div>
  </section>
    
  <section id="secondsection"> 
    <img src="./image/homeanimatebg.svg">
    <div class="ourroom">
      <h1 class="head">≼ <?php echo $t['our_rooms']; ?> ≽</h1>
      <div class="roomselect">
        
        <div class="roombox">
          <div class="hotelphoto h4"></div>
          <div class="roomdata">
            <h2><?php echo $t['chambre_single']; ?></h2>
            <div class="services">
              <i class="fa-solid fa-wifi" title="WiFi Gratuit"></i>
              <i class="fa-solid fa-tv" title="Télévision"></i>
              <i class="fa-solid fa-snowflake" title="Climatisation"></i>
            </div>
            <a href="room_detail.php?room_type=Chambre Single"><button class="btn btn-primary bookbtn"><?php echo $t['book']; ?></button></a>
          </div>
        </div>

        <div class="roombox">
          <div class="hotelphoto h2"></div>
          <div class="roomdata">
            <h2><?php echo $t['chambre_double']; ?></h2>
            <div class="services">
              <i class="fa-solid fa-wifi" title="WiFi Gratuit"></i>
              <i class="fa-solid fa-tv" title="Télévision"></i>
              <i class="fa-solid fa-snowflake" title="Climatisation"></i>
            </div>
            <a href="room_detail.php?room_type=Chambre Double"><button class="btn btn-primary bookbtn"><?php echo $t['book']; ?></button></a>
          </div>
        </div>

        <div class="roombox">
          <div class="hotelphoto h1"></div>
          <div class="roomdata">
            <h2><?php echo $t['suite']; ?></h2>
            <div class="services">
              <i class="fa-solid fa-wifi" title="WiFi Gratuit"></i>
              <i class="fa-solid fa-tv" title="Télévision"></i>
              <i class="fa-solid fa-snowflake" title="Climatisation"></i>
            </div>
            <a href="room_detail.php?room_type=Suite"><button class="btn btn-primary bookbtn"><?php echo $t['book']; ?></button></a>
          </div>
        </div>

      </div>
    </div>
  </section>

  <section id="thirdsection">
    <h1 class="head">≼ <?php echo $t['facilities']; ?> ≽</h1>
     <div class="facility">
      <div class="box"><h2>Swimming pool</h2></div>
      <div class="box"><h2>Spa</h2></div>
      <div class="box"><h2>24*7 Restaurants</h2></div>
      <div class="box"><h2>24*7 Gym</h2></div>
      <div class="box"><h2>Heli service</h2></div>
    </div>
  </section>

  <section id="contactus">
    <div class="social">
      <i class="fa-brands fa-instagram"></i>
      <i class="fa-brands fa-facebook"></i>
      <i class="fa-solid fa-envelope"></i>
    </div>
    <div class="createdby">
      <h5><?php echo $t['footer_credit']; ?></h5>
    </div>
  </section>
</body>
<script>
    var bookbox = document.getElementById("guestdetailpanel");
    openbookbox = () =>{ bookbox.style.display = "flex"; }
    closebox = () =>{ bookbox.style.display = "none"; }
</script>
</html>