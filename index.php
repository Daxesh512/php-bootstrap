<?php 
$title = 'PHP WEBSITE';
require_once "../PHP website/header/header.php";?>

<?php require_once '../PHP website/navbar/nav.php'; ?>

<?php require_once '../PHP website/section/section.php'; ?>

    <?php
    $images = ["image/nature.jpg", "image/nature1.jpg", "image/nature3.jpg", "image/nature4.jpg", "image/nature5.jpg", "image/nature6.jpg", "image/nature7.jpg", "image/images.jpg", "image/images1.jpg"];
    foreach ($images as $image): ?>
        <div class="col-md-4">
          <div class="card mb-4 shadow-sm">
            <img class="bd-placeholder-img card-img-top" width="100%" height="225" src="<?= $image ?>" alt=""></img>
            <div class="card-body">
              <p class="card-text">Lorem ipsum dolor sit amet consectetur, adipisicing elit. Corporis nobis ex magni
                laudantium.</p>
              <div class="d-flex justify-content-between align-items-center">
                <div class="btn-group">
                  <button type="button" class="btn btn-sm btn-outline-secondary">Submit</button>
                  <button type="button" class="btn btn-sm btn-outline-secondary">Delete</button>
                </div>
              </div>
            </div>
          </div>
        </div>
        <?php endforeach; ?>

<?php require_once "../PHP website/footer/footer.php"; ?>