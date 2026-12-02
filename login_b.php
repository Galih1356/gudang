<?php

session_start();

if (!isset($_SESSION['username'])) {
    header("Location: index.php");
    exit;
}
$halaman = 'home';
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/fontawesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" type="text/css" href="style-gabungan.css">
    <title>Berhasil Login</title>
</head>

<body>
<?php include 'navbar.php'; ?>

<h2 class="section-title">Galeri Anime</h2>
<p class="section-subtitle">Daftar Anime Kesukaanku.</p>

<div class="gallery-grid">

  <div class="gallery-card">
    <div class="gallery-img">
      <img src="images/1.jpg" alt="Judul 1" loading="lazy">
    </div>
    <div class="gallery-body">
      <h3>Otonari No Tenshi</h3>
      <p>Aku Dimanjakan Tetanggaku yang Seperti Malaikat[a] adalah sebuah seri novel ringan asal Jepang yang ditulis oleh Saekisan dan diilustrasikan oleh Hanekoto. Awalnya dipublikasikan secara daring melalui Shōsetsuka ni Narō, SB Creative merilis tiga belas volume dibawah label GA Bunko sejak Juni 2019. Yen Press memegang lisensi penerbitan dalam bahasa Inggris. Sebuah adaptasi manga yang digambar oleh Wan Shibata diserialisasi di majalah daring milik Square Enix, Manga Up! sejak Januari 2022. Hingga Juni 2026, bab-babnya telah dikumpulkan dalam tujuh jilid tankōbon. Seri anime televisi yang diadaptasi dari karya ini, yang diproduksi oleh Project No.9, ditayangkan dari Januari hingga Maret 2023. Musim kedua tayang perdana pada April 2026.</p>
    </div>
  </div>

  <div class="gallery-card">
    <div class="gallery-img">
      <img src="images/2.jpg" alt="Judul 2" loading="lazy">
    </div>
    <div class="gallery-body">
      <h3>gaikotsu kishi-sama tadaima isekai e odekakechuu</h3>
      <p>Kesatria Tengkorak Berkelana di Dunia Lain (Jepang: 骸骨騎士様、只今異世界へお出掛け中, Hepburn: Gaikotsu Kishi-sama, Tadaima Isekai e Odekake-chū),[1] adalah seri novel ringan Jepang yang ditulis oleh Ennki Hakari dan diilustrasikan oleh KeG. Novel ringan ini dimuat secara daring mulai bulan Oktober 2014 di situs web Shōsetsuka ni Narō, kemudian diakuisisi oleh Overlap, yang telah menerbitkannya mulai bulan Juni 2015 di bawah cetakan Overlap Novels. Adaptasi manga dari novel ringan ini diilustrasikan oleh Akira Sawano dan telah dimuat secara daring melalui situs web Comic Gardo milik Overlap mulai bulan Februari 2017.</p>
    </div>
  </div>

  <div class="gallery-card">
    <div class="gallery-img">
      <img src="images/3.jpg" alt="Judul 3" loading="lazy">
    </div>
    <div class="gallery-body">
      <h3>tensei kizoku no isekai boukenroku</h3>
      <p>Chronicles of an Aristocrat Reborn in Another World ( Jepang :転生貴族の異世界冒険録 , Hepburn : Tensei Kizoku no Isekai Bōken Roku ) adalah seri novel ringan Jepang yang ditulis oleh Yashu. Serial ini berasal dari situs web Shōsetsuka ni Narō pada bulan Oktober 2016, sebelum diterbitkan dalam bentuk cetak dengan ilustrasi oleh Mo oleh Hifumi Shobō mulai bulan Juni 2017 di bawah cetakan Saga Forest mereka. Hingga Desember 2019, enam volume telah dirilis.manga , yang diilustrasikan oleh Nini, memulai serialisasi diMag Comi Mag Garden pada bulan Maret 2018. Pada Mei 2026, masing-masing bab manga telah dikumpulkan menjadi lima belas volume.serialtelevisi anime oleh EMT Squared dan Magic Bus ditayangkan mulai April hingga Juni 2023.</p>
    </div>
  </div>

  <div class="gallery-card">
    <div class="gallery-img">
      <img src="images/4.jpg" alt="Judul 3" loading="lazy">
    </div>
    <div class="gallery-body">
      <h3>tensei shitara slime datta ken</h3>
      <p>That Time I Got Reincarnated as a Slime ( Bahasa Jepang :転生したらスライムだった件, Hepburn : Tensei Shitara Suraimu Datta Ken ; lit. ' Kisah Reinkarnasiku sebagai Slime ' )  , juga dikenal sebagai Regarding Reincarnated to Slime [ a ] dan dengan singkatan TenSura (転スラ) , adalah seri novel ringan fantasi Jepang yang ditulis oleh Fuse , dan diilustrasikan oleh Mitz Vah . Kisah ini mengikuti Satoru Mikami, seorang karyawan yang dibunuh dan kemudian bereinkarnasi di dunia pedang dan sihir sebagai slime bernama Rimuru Tempest, yang kemudian mengumpulkan sekutu untuk membangun negara monsternya sendiri Cerita ini diserialkan secara online dari tahun 2013 hingga 2016 di situs penerbitan novel buatan pengguna Shōsetsuka ni Narō . Kemudian, cerita ini diakuisisi oleh Micro Magazine , yang menerbitkannya sebagai seri novel ringan dari tahun 2014 hingga 2025 sebanyak dua puluh tiga volume. Novel ringan tersebut telah dilisensikan di Amerika Utara oleh Yen Press , yang menerbitkan volume pertama pada Desember 2017. Cerita ini juga telah diadaptasi menjadi manga yang diterbitkan oleh Kodansha, bersama dengan lima manga spin-off yang diterbitkan oleh Micro Magazine dan Kodansha. Manga ini telah diadaptasi menjadi serial televisi anime , yang diproduksi oleh Eight Bit , dan ditayangkan dari Oktober 2018 hingga Maret 2019. Musim kedua serial anime tersebut ditayangkan dari Januari hingga September 2021, dan adaptasi anime dari manga spin-off kedua ditayangkan dari April hingga Juni 2021. Sebuah film anime dirilis pada November 2022. Sebuah spin-off animasi daring (ONA) tiga episode, berjudul Visions of Coleus, dirilis pada November 2023. Musim ketiga ditayangkan dari April hingga September 2024. Musim keempat ditayangkan perdana pada April 2026. Film kedua dirilis pada Februari 2026. Adaptasi anime dari manga spin-off keenam dijadwalkan tayang perdana pada April 2027.</p>
    </div>
  </div>

  <div class="gallery-card">
    <div class="gallery-img">
      <img src="images/5.jpg" alt="Judul 3" loading="lazy">
    </div>
    <div class="gallery-body">
      <h3> isekai wa smartphone to tomoni</h3>
      <p>In Another World with My Smartphone (異世界はスマートフォンとともに。 , Isekai wa Sumātofon to Tomo ni ) , juga dikenal sebagai IseSuma (異世スマ) adalah seri novel ringan Jepang yang ditulis oleh Patora Fuyuhara dan diilustrasikan oleh Eiji Usatsuka . Novel tersebut diserialkan secara online di situs penerbitan novel buatan pengguna Shōsetsuka ni Narō dari April 2013 hingga November 2024. Novel ini kemudian diakuisisi oleh Hobby Japan untuk menerbitkan edisi cetaknya sebagai novel ringan. J-Novel Club telah melisensikan seri ini untuk rilis bahasa Inggris, merilis setiap novel dalam enam bagian mingguan sejak Februari 2017. Adaptasi manga oleh Soto memulai serialisasinya di Comp Ace milik Kadokawa Shoten pada November 2016. Manga ini dilisensikan dalam bahasa Inggris oleh Yen Press .serialtelevisi anime oleh Production Reed ditayangkan dari Juli hingga September 2017. Musim kedua oleh JCStaff ditayangkan dari April hingga Juni 2023.</p>
    </div>
  </div>

  <div class="gallery-card">
    <div class="gallery-img">
      <img src="images/6.jpg" alt="Judul 3" loading="lazy">
    </div>
    <div class="gallery-body">
      <h3>Nukitashi</h3>
      <p>Nukitashi (ぬきたし) , kependekan dari Nukige Mitai na Shima ni Sunderu Watashi wa Dō Surya Ii Desuka? (抜きゲーみたいな島に住んでるはどうすりゃいいですか?貧乳わたし ; terjemahan. "Apa yang Harus Dilakukan Gadis Berdada Rata Seperti Saya di Pulau yang Langsung Keluar dari Game Porno?") , adalah novel visual dewasa Jepang yang dikembangkan oleh Qruppo dan dirilis untuk Windows pada 27 Juli 2018. Visual novel versi bahasa Inggris dirilis oleh Shiravune pada Juni 2023. Sekuel dari visual novel berjudul Nukitashi 2 dirilis pada Juli 2019, dengan versi bahasa Inggris dirilis oleh Shiravune pada Februari 2024.

Adaptasi manga dengan ilustrasi karya Mameojitan diserialkan secara online melalui situs web Manga Ōkoku milik Beaglee dari Desember 2020 hingga Desember 2023 dan kemudian juga di majalah manga seinen Ultra Jump milik Shueisha dari November 2021 hingga Februari 2024. Manga ini dikumpulkan dalam enam volume tankōbon . Adaptasi manga kedua berjudul Nukitashi R , juga dengan ilustrasi karya Mameojitan, mulai diserialkan oleh Beaglee di situs web Comic CMoa pada 1 Mei 2025. Kadokawa Shoten , di bawah imprint Dragon Comic Age, mengumpulkan manga tersebut menjadi dua volume tankōbon pada Agustus 2026.

Adaptasi serial televisi anime yang diproduksi oleh Passione , berjudul Nukitashi the Animation , ditayangkan dari Juli hingga September 2025.</p>
    </div>
  </div>

</div>
</body>
</html>
