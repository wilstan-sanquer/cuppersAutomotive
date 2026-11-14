<!DOCTYPE html>
<!--
Click nbfs://nbhost/SystemFileSystem/Templates/Licenses/license-default.txt to change this license
Click nbfs://nbhost/SystemFileSystem/Templates/Scripting/EmptyPHPWebPage.php to edit this template
-->
<html>
    <body>
        <nav>
            <!--Zone gauche de la bar de navigation (logo)-->
            <div class="logo">
                <a href="<?= $basePath ?>index.php">
                    <img src="src" alt="logo"/>
                </a>
            </div>
            
            <!--Zone droite de la bar de navigation (menu)-->
            <div class="menu">
                <a href="<?= $basePath ?>pages/store.php">Store</a>
                <a href="<?= $basePath ?>pages/company.php">Company</a>
                <a href="<?= $basePath ?>pages/contact.php">Contact</a>
                <a href="<?= $basePath ?>pages/login.php">Login</a>
            </div>
        </nav>
    </body>
</html>
