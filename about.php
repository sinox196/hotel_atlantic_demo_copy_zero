<?php
include 'config.php';
include 'languages.php';
?>

<!DOCTYPE html>
<html lang="<?php echo $lang_code; ?>" dir="<?php echo $t['dir']; ?>">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $t['about']; ?> - <?php echo $t['title']; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css"/>
    <link rel="stylesheet" href="./css/home.css">
    <style>
        /* Surcharge pour la navbar sur cette page spécifique si besoin */
        body { padding-top: 60px; } 
    </style>
</head>
<body>

  <nav>
    <div class="logo">
      <img class="bluebirdlogo" src="./image/bluebirdlogo.png" alt="logo">
      <p><?php echo $t['title']; ?></p>
    </div>
    <ul>
      <li><a href="home.php"><?php echo $t['home']; ?></a></li>
      <li><a href="about.php" style="color:blue;"><?php echo $t['about']; ?></a></li> <li><a href="home.php#secondsection"><?php echo $t['rooms']; ?></a></li>
      <li><a href="home.php#thirdsection"><?php echo $t['facilities']; ?></a></li>
      <li><a href="home.php#contactus"><?php echo $t['contact']; ?></a></li>
      <div class="lang-switch">
          <a href="?lang=fr" class="lang-btn <?php echo $lang_code == 'fr' ? 'active' : ''; ?>">FR</a>
          <a href="?lang=en" class="lang-btn <?php echo $lang_code == 'en' ? 'active' : ''; ?>">EN</a>
          <a href="?lang=ar" class="lang-btn <?php echo $lang_code == 'ar' ? 'active' : ''; ?>">AR</a>
      </div>
    </ul>
  </nav>

  <section id="historysection">
      <div class="history-container">
          <div class="history-text-col">
              <h1 class="history-title"><?php echo $t['history_title']; ?></h1>
              <div class="history-content">
                  <p><?php echo $t['history_text']; ?></p>
              </div>
          </div>

          <div class="history-image-col">
              <div class="history-slide"></div>
              <div class="history-slide"></div>
              <div class="history-slide"></div>
              <div class="history-slide"></div>
          </div>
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
</html>