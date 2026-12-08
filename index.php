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
        <section class="last-models">
            <div class="car-models">
                <img src="assets/models/Porsche_Mission_S.jpg" alt="alt"/>
                    <a href="url" class="car-name">
                        <h3>Porsche Mission S</h3>
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-arrow-narrow-right"><path stroke="none" d="M0 0h24v24H0z" fill="none" /><path d="M5 12l14 0" /><path d="M15 16l4 -4" /><path d="M15 8l4 4" /></svg>
                    </a>
            </div>
            <div class="car-models">
                <img src="assets/models/Shelby_GT_500.jpg" alt="alt"/>
                    <a href="url" class="car-name">
                        <h3>Shelby GT 500</h3>
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-arrow-narrow-right"><path stroke="none" d="M0 0h24v24H0z" fill="none" /><path d="M5 12l14 0" /><path d="M15 16l4 -4" /><path d="M15 8l4 4" /></svg>
                    </a>
            </div>
            <div class="car-models">
                <img src="assets/models/Ferrari_SF90_Spider.jpg" alt="alt"/>
                    <a href="url" class="car-name">
                        <h3>Ferrari SF90 Spider</h3>
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-arrow-narrow-right"><path stroke="none" d="M0 0h24v24H0z" fill="none" /><path d="M5 12l14 0" /><path d="M15 16l4 -4" /><path d="M15 8l4 4" /></svg>
                    </a>
            </div>
        </section>
        <section class="history">
            <h2>Your journey begins here.</h2>
            <div class="container-history">
                <div class="information-history">
                    <img src="assets/models/Porsche_911.jpg" alt="cars"/>
                    <div class="description">
                        <p>The first car sold by Cüppers Automotive was a Porsche 911 S Targa Classic. Since this first model, our passion for sports cars has never ceased.
                        We strive to offer our customers carefully selected vehicles, combining character, quality and driving pleasure, 
                        while seeking ever more competitive prices. Over the years, our offer has evolved, but our ambition remains the same: 
                        to share our passion and help each customer find the car that suits them.
                        </p>
                        <img src="assets/logo/Logo_Porsche.webp" alt="logo porsche" class="logo-description"/>
                    </div>
                </div>
            </div>
        </section>
        <section class="advertisement">
            
        </section>
        <?php require_once __DIR__ . '/includes/footer.inc.php'; ?>
    </body>
</html>
