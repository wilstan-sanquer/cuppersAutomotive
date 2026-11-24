<!DOCTYPE html>
<!--
Click nbfs://nbhost/SystemFileSystem/Templates/Licenses/license-default.txt to change this license
Click nbfs://nbhost/SystemFileSystem/Templates/Scripting/EmptyPHPWebPage.php to edit this template
-->
<html>
    <?php 
    $basePath = '../';
    require_once __DIR__ . '/../includes/head.inc.php'; 
    ?>
    <body>
        <?php require_once __DIR__ . '/../includes/navBar.inc.php'; ?>
        <section class="about">
            <div class="about-left">
                <img src="<?= $basePath ?>assets/illustrations/entreprise.jpg" alt="alt"/>
            </div>
            
            <div class="about-right">
                <h1>Cüppers Automotive</h1>
                <p>At Cüppers Automotive, we don't just sell sports cars-we deliver adrenaline, heritage, and mechanical perfection. 
                    Our catalog features a handpicked selection of high-performance coupes, supercars, and limited-edition models. 
                    Backed by deep technical expertise and a commitment to excellence, we connect discerning drivers with machines 
                    built to dominate both the open road and the circuit.
                </p>
                <p>Born from decades of motorsport passion, Cüppers Automotive was established to bridge the gap between track 
                    engineering and private ownership. What started as a private collection of iconic performance machines has 
                    evolved into a premier dealership trusted by enthusiasts worldwide.
                </p>
                <ul>
                    <li><strong>15+</strong> Years of Automotive Expertise</li>
                    <li><strong>100%</strong> Certified & Inspected Cars</li>
                    <li><strong>350+</strong> Exclusive Vehicles Delivered</li>
                </ul>

            </div>
        </section>
        <?php require_once __DIR__ . '/../includes/footer.inc.php'; ?>
    </body>
</html>
