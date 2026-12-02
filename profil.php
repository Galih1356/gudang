<?php

session_start();

if (!isset($_SESSION['username'])) {
    header("Location: index.php");
    exit;
}

$halaman = 'profil'; // dipakai navbar.php untuk menandai menu aktif
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/fontawesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" type="text/css" href="style-gabungan.css">
    <title>Profil - My Anime</title>
</head>

<body>
<?php include 'navbar.php'; ?>

<div class="profile-wrap">

  <div class="profile-header">
    <div class="profile-avatar">
      <img src="images/my.png" alt="Foto profil">
    </div>
    <div class="profile-intro">
      <h1><?= htmlspecialchars($_SESSION['username']) ?></h1>
      <span class="profile-tag">Tech Otakku Save The World</span>
      <p>Yo! Minasan, kon'nichiwa. Hajimemashite. Galih anesti tomōshimasu. Kono saito wa, watashi no daisukina anime ni tsuite kaita monodesu. Dōzo go yukkuri goran kudasai.</p>
    </div>
  </div>

  <div class="profile-stats">
    <div class="stat">
      <strong>100+</strong>
      <span>Anime Ditonton</span>
    </div>
    <div class="stat">
      <strong>6</strong>
      <span>Anime Favorit</span>
    </div>
    <div class="stat">
      <strong>12/7</strong>
      <span>Lama Menonton</span>
    </div>
  </div>

  <div class="profile-grid">
    <div class="profile-box">
      <h3>Tentang Saya</h3>
      <ul class="profile-info">
        <li><span>Nama</span><b><?= htmlspecialchars($_SESSION['username']) ?></b></li>
        <li><span>Asal</span><b>Medan, Sumatera Utara</b></li>
        <li><span>Hobi</span><b>Menonton anime, bermain game</b></li>
        <li><span>Genre Favorit</span><b>Action, Fantasy, Sci-Fi,Romance</b></li>
        <li><span>Anime Favorit</span><b>Otonari No Tenshi</b></li>
      </ul>
    </div>

    <div class="profile-box">
      <h3>Keahlian &amp; Minat</h3>
      <div class="profile-skills">
        <span class="chip">HTML</span>
        <span class="chip">PHP</span>
        <span class="chip">Anime Marathon</span>
        <span class="chip">Desain Web</span>
      </div>
      <h3 class="mt">Motto</h3>
      <p class="profile-quote">&ldquo;Tech Otakku Save The World&rdquo;</p>
    </div>
  </div>

</div>

</body>
</html>