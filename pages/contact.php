<!DOCTYPE html>
<!--
Click nbfs://nbhost/SystemFileSystem/Templates/Licenses/license-default.txt to change this license
Click nbfs://nbhost/SystemFileSystem/Templates/Scripting/EmptyPHPWebPage.php to edit this template
-->
<html>
    <?php
    $basePath = '../';
        require_once __DIR__ . '/../includes/head.inc.php'; 

    require_once __DIR__ . '/../includes/connexion.inc.php';

    // ===================== TRAITEMENT DU FORMULAIRE DE CONTACT =====================

    $erreurs = [];
    $succes  = false;

    $firstname = '';
    $lastname  = '';
    $email     = '';
    $phone     = '';
    $message   = '';

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {

        // 1. Récupération des champs envoyés par le <form>
        $firstname = trim($_POST['firstname'] ?? '');
        $lastname  = trim($_POST['lastname'] ?? '');
        $email     = trim($_POST['email'] ?? '');
        $phone     = trim($_POST['phone'] ?? '');
        $message   = trim($_POST['message'] ?? '');
        $rgpd      = isset($_POST['rgpd']);

        // 2. Validation (à compléter selon tes besoins)
        if ($firstname === '') {
            $erreurs[] = "First name is required.";
        }
        if ($lastname === '') {
            $erreurs[] = "Last name is required.";
        }
        if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $erreurs[] = "Please enter a valid email address.";
        }
        if ($message === '') {
            $erreurs[] = "Message cannot be empty.";
        }
        if (!$rgpd) {
            $erreurs[] = "You must accept the data processing consent.";
        }

        // 3. Enregistrement en base (si pas d'erreur)
        if (empty($erreurs)) {
            try {
                $requete = $pdo->prepare(
                    "INSERT INTO customers (firstname, lastname, email, phone, message, date_envoi)
                     VALUES (:firstname, :lastname, :email, :phone, :message, NOW())"
                );
                $requete->execute([
                    ':firstname' => $firstname,
                    ':lastname'  => $lastname,
                    ':email'     => $email,
                    ':phone'     => $phone,
                    ':message'   => $message,
                ]);

                $succes = true;
                $firstname = $lastname = $email = $phone = $message = ''; // on vide le formulaire

            } catch (PDOException $e) {
                $erreurs[] = "Something went wrong, please try again later.";
                // error_log($e->getMessage()); // pour toi, pas pour l'utilisateur
            }
        }
    }
    ?>
    <body>
        <?php require_once __DIR__ . '/../includes/navBar.inc.php'; ?>
        <section class="contact">
            <div>
                <h1>Contact Cüppers</h1>
                <div class="country-select">
                    <h3>Select your country</h3>
                    <select id="pays" name="pays" required>
                        <option value="">Select…</option>
                        <option value="fr">France</option>
                        <option value="ge">Germany</option>
                    </select>
                </div>
            </div>

            <?php if ($succes): ?>
                <p class="message-succes">Your message has been sent, thank you!</p>
            <?php endif; ?>

            <?php if (!empty($erreurs)): ?>
                <ul class="message-erreurs">
                    <?php foreach ($erreurs as $erreur): ?>
                        <li><?= htmlspecialchars($erreur) ?></li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>

            <form class="contact-info" action="#" method="post">
                <h3>Contact information</h3>

                <div class="information-name">
                    <div class="field-firstname">
                        <label class="field-label" for="firstname">First name</label>
                        <div class="input-row">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-user-circle"><path stroke="none" d="M0 0h24v24H0z" fill="none" /><path d="M3 12a9 9 0 1 0 18 0a9 9 0 1 0 -18 0" /><path d="M9 10a3 3 0 1 0 6 0a3 3 0 1 0 -6 0" /><path d="M6.168 18.849a4 4 0 0 1 3.832 -2.849h4a4 4 0 0 1 3.834 2.855" /></svg>
                            <input type="text" id="firstname" name="firstname" value="<?= htmlspecialchars($firstname) ?>" required>
                        </div>
                    </div>
                    <div class="field-lastname">
                        <label class="field-label" for="lastname">Last name</label>
                        <div class="input-row">
                            <input type="text" id="lastname" name="lastname" value="<?= htmlspecialchars($lastname) ?>" required>
                        </div>
                    </div>
                </div>

                <label class="field-label" for="email">Email address</label>
                <div class="input-row">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-mail"><path stroke="none" d="M0 0h24v24H0z" fill="none" /><path d="M3 7a2 2 0 0 1 2 -2h14a2 2 0 0 1 2 2v10a2 2 0 0 1 -2 2h-14a2 2 0 0 1 -2 -2v-10" /><path d="M3 7l9 6l9 -6" /></svg>
                    <input type="email" id="email" name="email" value="<?= htmlspecialchars($email) ?>" required>
                </div>

                <label class="field-label" for="phone">Telephone or mobile</label>
                <div class="input-row">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-phone"><path stroke="none" d="M0 0h24v24H0z" fill="none" /><path d="M5 4h4l2 5l-2.5 1.5a11 11 0 0 0 5 5l1.5 -2.5l5 2v4a2 2 0 0 1 -2 2a16 16 0 0 1 -15 -15a2 2 0 0 1 2 -2" /></svg>
                    <input type="tel" id="phone" name="phone" value="<?= htmlspecialchars($phone) ?>">
                </div>

                <label class="field-label" for="message">Your message</label>
                <div class="input-row input-row--top">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-message"><path stroke="none" d="M0 0h24v24H0z" fill="none" /><path d="M8 9h8" /><path d="M8 13h6" /><path d="M18 4a3 3 0 0 1 3 3v8a3 3 0 0 1 -3 3h-5l-5 3v-3h-2a3 3 0 0 1 -3 -3v-8a3 3 0 0 1 3 -3h12" /></svg>
                    <textarea id="message" name="message" required><?= htmlspecialchars($message) ?></textarea>
                </div>

                <label class="case">
                    <input type="checkbox" name="rgpd" required>
                    Consent to the processing of personal data to manage the request and organize a reminder. Data may be shared
                    with Cüppers Centers or authorized service partners.
                </label>

                <button type="submit">Send</button>
            </form>
        </section>
        <?php require_once __DIR__ . '/../includes/footer.inc.php'; ?>
    </body>
</html>