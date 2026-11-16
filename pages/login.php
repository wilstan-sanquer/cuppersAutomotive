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
        <div class="login-global">
            <div class="login-left">
                <img src="<?= $basePath ?>assets/ajc_logo.png" alt="ajc logo"/>
                <img src="<?= $basePath ?>assets/stfl_logo.png" alt="stfl logo"/>
            </div>
            
            <div class="login-right">
                <h2>Sign in with your Cüppers ID</h2>
                <div class="login-input">
                    <span>User ID :</span>
                    <input type="text">
                    <span>Password :</span>
                    <input type="password"> 
                </div>
                <button>Sign-in</button>
                <p><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-info-octagon"><path stroke="none" d="M0 0h24v24H0z" fill="none" /><path d="M3 9.101v5.798c0 .53 .211 1.039 .586 1.415l4.1 4.1c.375 .375 .884 .586 1.415 .586h5.799c.53 0 1.039 -.211 1.414 -.586l4.1 -4.1c.375 -.375 .586 -.884 .586 -1.415v-5.798c0 -.53 -.211 -1.039 -.586 -1.415l-4.1 -4.1c-.375 -.375 -.884 -.586 -1.414 -.586l-5.799 0c-.53 0 -1.039 .211 -1.415 .586l-4.1 4.1c-.375 .375 -.586 .884 -.586 1.415" /><path d="M12 9h.01" /><path d="M11 12h1v4h1" /></svg> 
                    This page is exclusively reserved and for the use of members of Cüppers Automotive
                </p>
            </div>
        </div>
        <?php require_once __DIR__ . '/../includes/footer.inc.php'; ?>
    </body>
</html>
