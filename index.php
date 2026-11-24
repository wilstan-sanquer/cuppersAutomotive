<!DOCTYPE html>
<!--
Click nbfs://nbhost/SystemFileSystem/Templates/Licenses/license-default.txt to change this license
Click nbfs://nbhost/SystemFileSystem/Templates/Project/PHP/PHPProject.php to edit this template
-->
<html>
    <?php 
    $basePath = '';
    require_once __DIR__ . '/includes/head.inc.php'; 
    ?>
    <body>
        <?php require_once __DIR__ . '/includes/navBar.inc.php'; ?>
        <section class="hero">
            <div class="video">
                <video autoplay muted loop playsinline>
                    <source src="assets/videos/LamborghiniBlack.mp4" type="video/mp4">
                </video>
            </div>
            <div class="hero-overlay"></div>
            <div class="hero-content">
                <h1>Lamborghini<br>Aventador</h1>
                <h2><strong>Cüppers Automotive</strong></h2>
            </div>
        </section>
        <?php require_once __DIR__ . '/includes/footer.inc.php'; ?>
    </body>
</html>
