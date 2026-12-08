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

        <main class="store-page">

            <!-- En-tête de la boutique -->
            <section class="store-hero">
                <div class="store-hero-content">
                    <h1>Cüppers Store</h1>
                    <p>Handpicked French and German luxury cars available for purchase in our Paris and Munich showrooms.</p>
                </div>

                <button type="button" class="store-cart-btn" id="openCartBtn">
                    Cart (<span id="cartCount">0</span>)
                </button>
            </section>

            <!-- Section 1 : Voitures de luxe françaises -->
            <section class="store-section">
                <div class="store-section-header">
                    <span class="store-flag store-flag-fr" aria-hidden="true"></span>
                    <h2>French Luxury Cars</h2>
                </div>

                <div class="store-grid">

                    <!-- Bugatti Chiron Super Sport -->
                    <article class="store-card">
                        <img src="../assets/models/Bugatti_Chiron_Super_Sport.jpg" alt="Bugatti Chiron Super Sport">
                        <div class="store-card-body">
                            <span class="store-origin">France · Molsheim</span>
                            <h3>Bugatti Chiron Super Sport</h3>
                            <p class="store-desc">Hand-crafted hypercar with an 8.0L W16 quad-turbo engine built for high-speed luxury.</p>
                            <p class="store-specs">1,600 hp · 0–100 km/h in 2.4 s · 440 km/h</p>
                            <div class="store-card-footer">
                                <span class="store-price">€3,200,000</span>
                                <button type="button" class="store-buy-btn" data-name="Bugatti Chiron Super Sport" data-price="3200000">Buy</button>
                            </div>
                        </div>
                    </article>

                    <!-- Bugatti Tourbillon -->
                    <article class="store-card">
                        <img src="../assets/models/Bugatti_Tourbillon.jpg" alt="Bugatti Tourbillon">
                        <div class="store-card-body">
                            <span class="store-origin">France · Molsheim</span>
                            <h3>Bugatti Tourbillon</h3>
                            <p class="store-desc">Next-generation V16 hybrid hypercar inspired by Swiss haute horlogerie.</p>
                            <p class="store-specs">1,800 hp · 0–100 km/h in 2.0 s · 445 km/h</p>
                            <div class="store-card-footer">
                                <span class="store-price">€3,800,000</span>
                                <button type="button" class="store-buy-btn" data-name="Bugatti Tourbillon" data-price="3800000">Buy</button>
                            </div>
                        </div>
                    </article>

                    <!-- Alpine A110 R Ultime -->
                    <article class="store-card">
                        <img src="../assets/models/Alpine_A110_R_Ultime.jpg" alt="Alpine A110 R Ultime">
                        <div class="store-card-body">
                            <span class="store-origin">France · Dieppe</span>
                            <h3>Alpine A110 R Ultime</h3>
                            <p class="store-desc">Limited collector sports coupe with lightweight carbon bodywork and bespoke interior.</p>
                            <p class="store-specs">345 hp · 0–100 km/h in 3.8 s · 285 km/h</p>
                            <div class="store-card-footer">
                                <span class="store-price">€265,000</span>
                                <button type="button" class="store-buy-btn" data-name="Alpine A110 R Ultime" data-price="265000">Buy</button>
                            </div>
                        </div>
                    </article>

                    <!-- Delage D12 GT -->
                    <article class="store-card">
                        <img src="../assets/models/Delage_D12.jpg" alt="Delage D12 GT">
                        <div class="store-card-body">
                            <span class="store-origin">France · Magny-Cours</span>
                            <h3>Delage D12 GT</h3>
                            <p class="store-desc">Street-legal F1-inspired French hypercar featuring a fighter-jet canopy and V12 hybrid power.</p>
                            <p class="store-specs">1,100 hp · 0–100 km/h in 2.5 s · 360 km/h</p>
                            <div class="store-card-footer">
                                <span class="store-price">€2,000,000</span>
                                <button type="button" class="store-buy-btn" data-name="Delage D12 GT" data-price="2000000">Buy</button>
                            </div>
                        </div>
                    </article>

                </div>
            </section>

            <!-- Section 2 : Voitures de luxe allemandes -->
            <section class="store-section">
                <div class="store-section-header">
                    <span class="store-flag store-flag-de" aria-hidden="true"></span>
                    <h2>German Luxury Cars</h2>
                </div>

                <div class="store-grid">

                    <!-- Porsche 911 GT3 RS -->
                    <article class="store-card">
                        <img src="../assets/models/Porsche_911_GT3_RS.jpg" alt="Porsche 911 GT3 RS">
                        <div class="store-card-body">
                            <span class="store-origin">Germany · Stuttgart</span>
                            <h3>Porsche 911 GT3 RS</h3>
                            <p class="store-desc">Track-bred German icon with active DRS aerodynamics and a naturally aspirated flat-six.</p>
                            <p class="store-specs">525 hp · 0–100 km/h in 3.2 s · 296 km/h</p>
                            <div class="store-card-footer">
                                <span class="store-price">€253,450</span>
                                <button type="button" class="store-buy-btn" data-name="Porsche 911 GT3 RS" data-price="253450">Buy</button>
                            </div>
                        </div>
                    </article>

                    <!-- Mercedes-AMG GT 63 S E Performance -->
                    <article class="store-card">
                        <img src="../assets/models/Mercedes_AMG_GT_63_S.jpg" alt="Mercedes-AMG GT 63 S E Performance">
                        <div class="store-card-body">
                            <span class="store-origin">Germany · Affalterbach</span>
                            <h3>Mercedes-AMG GT 63 S E Performance</h3>
                            <p class="store-desc">Hand-assembled V8 biturbo hybrid combining Formula 1 tech with grand touring luxury.</p>
                            <p class="store-specs">816 hp · 0–100 km/h in 2.8 s · 320 km/h</p>
                            <div class="store-card-footer">
                                <span class="store-price">€218,000</span>
                                <button type="button" class="store-buy-btn" data-name="Mercedes-AMG GT 63 S E Performance" data-price="218000">Buy</button>
                            </div>
                        </div>
                    </article>

                    <!-- BMW M8 Competition Coupé -->
                    <article class="store-card">
                        <img src="../assets/models/BMW_M8_Competition.jpg" alt="BMW M8 Competition Coupé">
                        <div class="store-card-body">
                            <span class="store-origin">Germany · Munich</span>
                            <h3>BMW M8 Competition Coupé</h3>
                            <p class="store-desc">Flagship luxury grand tourer pairing Merino leather craftsmanship with V8 twin-turbo power.</p>
                            <p class="store-specs">625 hp · 0–100 km/h in 3.2 s · 305 km/h</p>
                            <div class="store-card-footer">
                                <span class="store-price">€178,500</span>
                                <button type="button" class="store-buy-btn" data-name="BMW M8 Competition Coupé" data-price="178500">Buy</button>
                            </div>
                        </div>
                    </article>

                    <!-- Audi R8 V10 Performance GT -->
                    <article class="store-card">
                        <img src="../assets/models/Audi_R8_V10_GT.jpg" alt="Audi R8 V10 Performance GT">
                        <div class="store-card-body">
                            <span class="store-origin">Germany · Ingolstadt</span>
                            <h3>Audi R8 V10 Performance GT</h3>
                            <p class="store-desc">Limited farewell edition supercar powered by an atmospheric 5.2L V10 engine.</p>
                            <p class="store-specs">620 hp · 0–100 km/h in 3.4 s · 320 km/h</p>
                            <div class="store-card-footer">
                                <span class="store-price">€225,000</span>
                                <button type="button" class="store-buy-btn" data-name="Audi R8 V10 Performance GT" data-price="225000">Buy</button>
                            </div>
                        </div>
                    </article>

                </div>
            </section>

        </main>

        <!-- Panier statique (fenêtre latérale) -->
        <div class="store-cart-overlay" id="cartOverlay">
            <aside class="store-cart-panel">
                <div class="store-cart-header">
                    <h2>Your Cart</h2>
                    <button type="button" class="store-cart-close" id="closeCartBtn">&times;</button>
                </div>

                <!-- Liste des voitures ajoutées -->
                <div class="store-cart-items" id="cartItems"></div>

                <!-- Formulaire de commande statique -->
                <form class="store-order-form" id="orderForm">
                    <label for="buyerName">Full name</label>
                    <input type="text" id="buyerName" placeholder="Alex Martin" required>

                    <label for="buyerEmail">Email</label>
                    <input type="email" id="buyerEmail" placeholder="alex.martin@example.com" required>

                    <label for="buyerShowroom">Delivery showroom</label>
                    <select id="buyerShowroom">
                        <option value="Paris — France">Paris — France</option>
                        <option value="Munich — Germany">Munich — Germany</option>
                    </select>

                    <div class="store-cart-total">
                        <span>Total</span>
                        <strong id="cartTotal">€0</strong>
                    </div>

                    <button type="submit" class="store-order-btn" id="orderBtn">Confirm Purchase</button>
                </form>

                <!-- Message de confirmation statique -->
                <div class="store-order-success" id="orderSuccess" hidden>
                    <h3>Order Confirmed</h3>
                    <p id="orderSuccessText"></p>
                    <button type="button" class="store-order-btn" id="newOrderBtn">Back to Store</button>
                </div>
            </aside>
        </div>

        <script src="../scripts/store.js" defer></script>
        <?php require_once __DIR__ . '/../includes/footer.inc.php'; ?>
    </body>
</html>
