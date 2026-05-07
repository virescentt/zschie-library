<?php include './includes/header.inc.php'?>
    
    <?php if (!empty($_GET['message'])): ?>
    <div class="alert alert-success d-flex align-items-center justify-content-between">
        <?= htmlspecialchars($_GET['message']) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    <?php endif; ?>
    <?php include './includes/frontend/homeButtons.php' ?>
    <?php include './includes/frontend/carousel.php' ?>
    <section class="">
        <?php include 'includes/frontend/filtration.php';?>
        <!-- <div class="books_container"> -->
            <!-- <?php include './includes/frontend/carousel.php' ?> -->
        <!-- </div> -->
    </section>


<?php include './includes/footer.inc.php'?>