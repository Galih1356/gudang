<?php

session_start();

if (!isset($_SESSION['username'])) {
    header("Location: index.php");
    exit;
}

$halaman = 'artikel';
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/fontawesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" type="text/css" href="style-gabungan.css">
    <title>Artikel - My Anime</title>
</head>

<body>
<?php include 'navbar.php'; ?>

<h2 class="section-title">Artikel</h2>
<p class="section-subtitle">Artikel tentang anime-anime Kesukaanku.</p>

<div class="card-grid">
  <div class="card">
    <div class="card-body">
      <h5 class="card-title">Otonari No Tenshi</h5>
      <p class="card-text">Aku Dimanjakan Tetanggaku yang Seperti Malaikat[a] adalah sebuah seri novel ringan asal Jepang yang ditulis oleh Saekisan dan diilustrasikan oleh Hanekoto. Awalnya dipublikasikan secara daring melalui Shōsetsuka ni Narō, SB Creative merilis tiga belas volume dibawah label GA Bunko sejak Juni 2019.</p>
      <a href="deskripsi-anime.html" class="btn btn-primary">baca selengkapnya</a>
    </div>
  </div>
  <div class="card">
    <div class="card-body">
      <h5 class="card-title">gaikotsu kishi-sama tadaima isekai e odekakechuu</h5>
      <p class="card-text">Kesatria Tengkorak Berkelana di Dunia Lain (Jepang: 骸骨騎士様、只今異世界へお出掛け中, Hepburn: Gaikotsu Kishi-sama, Tadaima Isekai e Odekake-chū),[1] adalah seri novel ringan Jepang yang ditulis oleh Ennki Hakari dan diilustrasikan oleh KeG.</p>
      <a href="gaikotsu-kishi.html" class="btn btn-primary">baca selengkapnya</a>
    </div>
  </div>
  <div class="card">
    <div class="card-body">
      <h5 class="card-title">tensei kizoku no isekai boukenroku</h5>
      <p class="card-text">Chronicles of an Aristocrat Reborn in Another World ( Jepang :転生貴族の異世界冒険録 , Hepburn : Tensei Kizoku no Isekai Bōken Roku ) adalah seri novel ringan Jepang yang ditulis oleh Yashu. Serial ini berasal dari situs web Shōsetsuka ni Narō pada bulan Oktober 2016, sebelum diterbitkan dalam bentuk cetak dengan ilustrasi oleh Mo oleh Hifumi Shobō mulai bulan Juni 2017 di bawah cetakan Saga Forest mereka.</p>
      <a href="tensei-kizoku.html" class="btn btn-primary">baca selengkapnya</a>
    </div>
  </div>
  <div class="card">
    <div class="card-body">
      <h5 class="card-title">tensei shitara slime datta ken</h5>
      <p class="card-text">That Time I Got Reincarnated as a Slime ( Bahasa Jepang :転生したらスライムだった件, Hepburn : Tensei Shitara Suraimu Datta Ken ; lit. ' Kisah Reinkarnasiku sebagai Slime ' )  , juga dikenal sebagai Regarding Reincarnated to Slime [ a ] dan dengan singkatan TenSura (転スラ) , adalah seri novel ringan fantasi Jepang yang ditulis oleh Fuse , dan diilustrasikan oleh Mitz Vah . Kisah ini mengikuti Satoru Mikami, seorang karyawan yang dibunuh dan kemudian bereinkarnasi di dunia pedang dan sihir sebagai slime bernama Rimuru Tempest, yang kemudian mengumpulkan sekutu untuk membangun negara monsternya sendiri Cerita ini diserialkan secara online dari tahun 2013 hingga 2016 di situs penerbitan novel buatan pengguna Shōsetsuka ni Narō .</p>
      <a href="tensei-slime.html" class="btn btn-primary">baca selengkapnya</a>
    </div>
  </div>
  <div class="card">
    <div class="card-body">
      <h5 class="card-title">isekai wa smartphone to tomoni</h5>
      <p class="card-text">In Another World with My Smartphone (異世界はスマートフォンとともに。 , Isekai wa Sumātofon to Tomo ni ) , juga dikenal sebagai IseSuma (異世スマ) adalah seri novel ringan Jepang yang ditulis oleh Patora Fuyuhara dan diilustrasikan oleh Eiji Usatsuka . Novel tersebut diserialkan secara online di situs penerbitan novel buatan pengguna Shōsetsuka ni Narō dari April 2013 hingga November 2024.</p>
      <a href="isekai-smartphone.html" class="btn btn-primary">baca selengkapnya</a>
    </div>
  </div>
  <div class="card">
    <div class="card-body">
      <h5 class="card-title">Nukitashi</h5>
      <p class="card-text">Nukitashi (ぬきたし) , kependekan dari Nukige Mitai na Shima ni Sunderu Watashi wa Dō Surya Ii Desuka? (抜きゲーみたいな島に住んでるはどうすりゃいいですか?貧乳わたし ; terjemahan. "Apa yang Harus Dilakukan Gadis Berdada Rata Seperti Saya di Pulau yang Langsung Keluar dari Game Porno?") , adalah novel visual dewasa Jepang yang dikembangkan oleh Qruppo dan dirilis untuk Windows pada 27 Juli 2018. Visual novel versi bahasa Inggris dirilis oleh Shiravune pada Juni 2023.</p>
      <a href="nukitashi.html" class="btn btn-primary">baca selengkapnya</a>
    </div>
  </div>
</div>

</body>
</html>
