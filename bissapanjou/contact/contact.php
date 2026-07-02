<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bissap d'Anjou | Contact</title>
    <link rel="stylesheet" href="/bissapanjou/styles.css">
    <script defer src="/bissapanjou/js/menu-dropdown.js"></script>
    <script defer src="/bissapanjou/js/burger-menu.js"></script>
    <script defer src="/bissapanjou/js/form-validation.js"></script>

    <!-- fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Elms+Sans:ital,wght@0,100..900;1,100..900&family=Quicksand:wght@300..700&display=swap"
        rel="stylesheet">
    <!-- fonts -->

</head>

<body>
    <div id="wrapper">
        <div id="sidebar-bg">
            <div id="sidebar">
                <header>
                    <?php require('../reused/header.php'); ?>
                </header>

                <footer>
                    <?php require('../reused/footer.php'); ?>
                </footer>
            </div>
        </div>

        <header id="mobile-header">
            <?php require('../reused/mobile-menu.php'); ?>
        </header>


        <main>
            <div id="main-contact">
                <div id="banner-container">
                    <div id="banner-text">
                        <h1>DES QUESTIONS ?</h1>
                        <h2>On vous ecoute</h2>
                    </div>
                </div>
                <div id="contact-container">
                    <section id="formulaire-contact">
                        <h3>Contactez-nous a l'aide du formulaire ci-dessous</h3>
                        <form class="formulaire" id="contact-form" novalidate>
                            <div>
                                <label for="lname">Nom*</label>
                                <input type="text" name="lname" id="lname" required>
                                <span id="error-lname" style="color: red; font-size: 0.85rem; display: block;"></span>
                            </div>
                            <div>
                                <label for="fname">Prenom</label>
                                <input type="text" name="fname" id="fname" required>
                            </div>
                            <div>
                                <label for="email">E-mail*</label>
                                <input type="email" name="email" id="email" required>
                                <span id="error-email" style="color: red; font-size: 0.85rem; display: block;"></span>
                            </div>
                            <div>
                                <label for="phone">Telephone</label>
                                <input type="tel" name="phone" id="phone" pattern="[0-9]{10}">
                            </div>
                            <div>
                                <label for="date">Date</label>
                                <input type="date" id="date" name="date">
                            </div>
                            <div>
                                <label for="genre">Sexe*</label>
                                <input type="radio" name="genre" id="femme" value="femme">Femme
                                <input type="radio" name="genre" id="homme" value="homme">Homme
                                <input type="radio" name="genre" id="autre" value="alien">Autre
                                <span id="error-genre" style="color: red; font-size: 0.85rem; display: block;"></span>
                            </div>
                            <div>
                                <label for="message">Message*</label>
                                <textarea name="message" id="message"></textarea>
                                <span id="error-message" style="color: red; font-size: 0.85rem; display: block;"></span>

                                <span id="contact-success"
                                    style="color: green; font-size: 1rem; display: block; margin: 10px 0; font-weight: bold;"></span>

                                <input type="submit" name="submit" id="contact-submit" value="Envoyer">
                                <input type="reset" name="reset" id="contact-reset" value="Reset">
                            </div>
                        </form>
                    </section>


                    <div class="coordonnees">
                        <h2>Ou nous trouver ?</h2>
                        <div class="map">
                            <iframe
                                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2696.6234103280776!2d-0.5915748000000001!3d47.4777676!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x48087f3c3e31ed2f%3A0x340f2f4bd5eec7fd!2sBISSAP%20D&#39;ANJOU!5e0!3m2!1sfr!2sfr!4v1782311267571!5m2!1sfr!2sfr"
                                style="border:0;" allowfullscreen="" loading="lazy"
                                referrerpolicy="strict-origin-when-cross-origin"></iframe>
                        </div>
                        <div class="contact-info">
                            <p class="bold">Adresse</p>
                            <p>
                                71 RUE EUGENIE MANSION <br>
                                49000 - ANGERS
                            </p>
                            <p class="bold">E-mail</p>
                            <p>contact@bissapdanjou.fr </p>
                            <p class="bold">Telephone</p>
                            <p>(+33) 07 89 26 49 16</p>
                        </div>
                    </div>
                </div>
            </div>
        </main>

        <footer id="main-footer">
            <?php require('../reused/footer.php'); ?>
        </footer>

    </div>
</body>


</html>