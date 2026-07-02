<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bissap d'Anjou | Accueil</title>
    <link rel="stylesheet" href="styles.css">
    <script defer src="js/menu-dropdown.js"></script>
    <script defer src="js/carousel-main.js"></script>
    <script defer src="js/burger-menu.js"></script>
    <script defer src="js/form-validation.js"></script>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Elms+Sans:ital,wght@0,100..900;1,100..900&family=Quicksand:wght@300..700&display=swap"
        rel="stylesheet">
</head>

<body>

    <div id="wrapper">
        <div id="sidebar-bg">
            <div id="sidebar">
                <header>
                    <?php require('reused/header.php'); ?>
                </header>
                <footer>
                    <?php require('reused/footer.php'); ?>
                </footer>
            </div>
        </div>
        <header id="mobile-header">
            <?php require('reused/mobile-menu.php'); ?>
        </header>

        <main>
            <div id="main-accueil">
                <div id="main-content-accueil">

                    <div id="banner-container">
                        <div id="banner-text">
                            <h1>L'AFRIQUE EN ANJOU</h1>
                        </div>
                    </div>

                    <div id="news-container">

                        <div class="carousel-wrapper">
                            <button class="carousel-btn prev-btn" id="prevBtn">
                                <svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960"
                                    width="24px" fill="#ffffff">
                                    <path d="M560-240 320-480l240-240 56 56-184 184 184 184-56 56Z" />
                                </svg>
                            </button>

                            <div id="new-products">
                                <div id="carousel-track">
                                    <div class="new-product-cell">
                                        <div class="new-product-image">
                                            <img src="images/new-product-image-1.jpg" alt="Nouveau produit 1">
                                        </div>
                                        <div class="new-product-detail">
                                            <h3>NOUVEAUTE</h3>
                                            <p>CECI EST UN TEST DE LA DESCRIPTION DES NOUVEAUX PRODUITS</p>
                                            <button class="new-product-detail-btn">DETAILS</button>
                                        </div>
                                    </div>
                                    <div class="new-product-cell">
                                        <div class="new-product-image">
                                            <img src="images/new-product-image-2.jpg" alt="Nouveau produit 2">
                                        </div>
                                        <div class="new-product-detail">
                                            <h3>NOUVEAUTE</h3>
                                            <p>CECI EST UN TEST DE LA DESCRIPTION DES NOUVEAUX PRODUITS</p>
                                            <button class="new-product-detail-btn">DETAILS</button>
                                        </div>
                                    </div>
                                    <div class="new-product-cell">
                                        <div class="new-product-image">
                                            <img src="images/new-product-image-3.jpg" alt="Nouveau produit 3">
                                        </div>
                                        <div class="new-product-detail">
                                            <h3>NOUVEAUTE</h3>
                                            <p>CECI EST UN TEST DE LA DESCRIPTION DES NOUVEAUX PRODUITS</p>
                                            <button class="new-product-detail-btn">DETAILS</button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <button class="carousel-btn next-btn" id="nextBtn"><svg xmlns="http://www.w3.org/2000/svg"
                                    height="24px" viewBox="0 -960 960 960" width="24px" fill="#ffffff">
                                    <path d="M504-480 320-664l56-56 240 240-240 240-56-56 184-184Z" />
                                </svg>
                            </button>
                        </div>
                    </div>

                    <div id="presentation">
                        <div id="product-type">
                            <div class="product-type-detail">
                                <div class="product-type-image">
                                    <img src="images/presentation-1.jpg" alt="Jus">
                                </div>
                                <div class="product-type-description">
                                    <h2>JUS</h2>
                                </div>
                            </div>
                            <div class="product-type-detail">
                                <div class="product-type-image">
                                    <img src="images/presentation-2.jpg" alt="Poudres">
                                </div>
                                <div class="product-type-description">
                                    <h2>POUDRES</h2>
                                </div>
                            </div>
                            <div class="product-type-detail">
                                <div class="product-type-image">
                                    <img src="images/presentation-3.jpg" alt="Beurres et pâtes">
                                </div>
                                <div class="product-type-description">
                                    <h2>BEURRES/PATES</h2>
                                </div>
                            </div>
                            <div class="product-type-detail">
                                <div class="product-type-image">
                                    <img src="images/presentation-4.jpg" alt="Ingrédients purs">
                                </div>
                                <div class="product-type-description">
                                    <h2>INGREDIENTS PURS</h2>
                                </div>
                            </div>
                        </div>
                    </div>


                    <aside>
                        <div id="newsletter-text-container">
                            <div id="newsletter-h4">
                                <h4>
                                    VOUS VOULEZ RESTER A JOUR ?
                                </h4>
                            </div>
                        </div>
                        <p>
                            Inscrivez vous a notre newsletter et ne ratez rien !
                        </p>
                        <form class="accueil-form" id="newsletter-form" novalidate>
                            <input type="email" id="newsletter-email" name="email" placeholder="Votre adresse email">

                            <span id="newsletter-error"
                                style="color: red; font-size: 0.85rem; display: block; margin-top: 5px;"></span>
                            <span id="newsletter-success"
                                style="color: green; font-size: 0.85rem; display: block; margin-top: 5px; font-weight: bold;"></span>

                            <button type="submit">s'inscrire</button>
                        </form>

                        </form>
                    </aside>

                </div>
            </div>
        </main>

        <footer id="main-footer">
            <?php require('reused/footer.php'); ?>
        </footer>
    </div>

</body>

</html>