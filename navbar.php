<?php
// Navbar bersama. Set $halaman = 'home' | 'artikel' | 'profil' sebelum include.
$halaman = $halaman ?? 'home';
function navActive($nama, $halaman)
{
    return $nama === $halaman ? ' active' : '';
}
?>
<nav class="navbar navbar-expand-lg bg-body-tertiary">
  <div class="container-fluid">
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarTogglerDemo01" aria-controls="navbarTogglerDemo01" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarTogglerDemo01">
      <a class="navbar-brand" href="login_b.php">My Anime</a>
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item">
          <a class="nav-link<?= navActive('home', $halaman) ?>" href="login_b.php">Home</a>
        </li>
        <li class="nav-item">
          <a class="nav-link<?= navActive('artikel', $halaman) ?>" href="artikel.php">Artikel</a>
        </li>
        <li class="nav-item">
          <a class="nav-link<?= navActive('profil', $halaman) ?>" href="profil.php">Profil</a>
        </li>
      </ul>
      <form class="d-flex" role="search">
        <input class="form-control me-2" type="search" placeholder="Search" aria-label="Search"/>
        <button class="btn btn-outline-success" type="submit">Search</button>
        <div class="input-group">
          <a href="logout.php" class="btn">Logout</a>
        </div>
      </form>
    </div>
  </div>
</nav>
