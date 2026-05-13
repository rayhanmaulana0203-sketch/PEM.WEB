<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container-fluid">

    <a class="navbar-brand" href="index.php?hal=home">My Profile</a>

    <button class="navbar-toggler" type="button"
            data-bs-toggle="collapse"
            data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarNav">

      <!-- Menu kiri -->
      <ul class="navbar-nav">

        <li class="nav-item">
          <a class="nav-link" href="index.php?hal=home">Home</a>
        </li>

        <li class="nav-item">
          <a class="nav-link" href="index.php?hal=about">About</a>
        </li>

        <li class="nav-item">
          <a class="nav-link" href="index.php?hal=contact">Contact</a>
        </li>

        <li class="nav-item dropdown">

                    <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">

                        My Studies

                    </a>

                    <ul class="dropdown-menu">

                        <li>
                            <a class="dropdown-item" href="index.php?hal=level_list">

                                Level

                            </a>
                        </li>

                        <li>
                            <a class="dropdown-item" href="index.php?hal=studies_list">

                                Studies

                            </a>
                        </li>

                    </ul>

                </li>

            </ul>

        <?php if(isset($_SESSION['login']) && $_SESSION['login']) { ?>

          <!-- Username tampil -->
          <li class="nav-item">
            <a class="nav-link text-info">
              Halo, <?= $_SESSION['username']; ?>
            </a>
          </li>

        <?php } else { ?>

          <!-- Login jika belum login -->
          <li class="nav-item">
            <a class="nav-link" href="index.php?hal=login">
              Login
            </a>
          </li>

        <?php } ?>

      </ul>

      <!-- Logout di kanan -->
      <?php if(isset($_SESSION['login']) && $_SESSION['login']) { ?>

      <ul class="navbar-nav ms-auto">
        <li class="nav-item">
          <a class="btn btn-outline-light"
             href="logout.php"
             onclick="return confirm('Yakin logout?')">
             LOGOUT
          </a>
        </li>
      </ul>

      <?php } ?>

    </div>
  </div>
</nav>