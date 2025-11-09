<nav class="navbar navbar-expand-lg navbar-light bg-body-tertiary bg-primary">
    <div class="container-fluid">
      <button data-mdb-collapse-init class="navbar-toggler" type="button" 
        aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
        <i class="fas fa-bars"></i>
      </button>

      <div class="collapse navbar-collapse">

        <a class="navbar-brand mt-2 mt-lg-0" href="#">
          <img src="image/paris.jpg" height="15" alt="Paris" />
        </a>

        <ul class="navbar-nav me-auto mb-2 mb-lg-0">
          <?php
          $arrays = ['Home', 'About', 'News', 'Contact', 'Footer'];
          foreach ($arrays as $array): ?>
            <li class="nav-item">
              <a class="nav-link" href="#">
                <?= $array ?>
              </a>
            </li>
          <?php endforeach; ?>

        </ul>

      </div>
      <div class="d-flex align-items-center">
        <a class="text-reset me-3" href="#">
          <i class="fas fa-shopping-cart"></i>
        </a>
      </div>
    </div>
  </nav>
  <main>