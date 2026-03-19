<?php
$data = json_decode(file_get_contents("data.json"), true) ?? [];

usort($data, function ($a, $b) {
    return $b['likes'] <=> $a['likes'];
});

$preview = array_slice($data, 0, 5);
?>

<!DOCTYPE html>
<html>

<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Arachi</title>
    <link rel="icon" type="image/png" href="assets/Favicon.ico">
    <link rel="stylesheet" href="style.css">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>

<body>

    <div id="splash">
        <img id="splashImg" src="assets/Logo Vector-Long.png" alt="splash">
    </div>

    <header>
        <div class="logo">
            <img id="logoImg" src="assets/Logo Vector-Long.png" alt="logo">
        </div>

        <nav>
            <a href="#home">Home</a>
            <a href="#about">About</a>
            <a href="#creations">Artworks</a>
        </nav>

        <button class="theme-btn" onclick="toggleTheme()">
            <i class="fas fa-moon"></i>
        </button>
    </header>

    <section id="home" class="hero">
        <div class="logoHero">
            <img class="logoHero" id="logoHeroImg" src="assets/Logo Vector-Long.png" alt="logo">
        </div>
    </section>

    <section id="about" class="about">
        <img src="assets/Profile.png" alt="me">

        <div class="AboutCard">
            <div class="LeftAbout">
                <h1>About Me</h1>
                <p>
                    Hi Kenalin Aku Ara, Designer dan Illustrator.
                </p>
                <p>
                    Funfact: Aku suka sate sama kuah kacang dari lahir.
                </p>
                <div class="socials">
                    <a href="#"><i class="fab fa-instagram"></i></a>
                </div>
            </div>
            <div class="RightAbout">

            </div>

        </div>

    </section>

    <section id="creations" class="creations">
        <h1>Artworks</h1>

        <div class="gallery">
            <?php foreach ($preview as $art): ?>
                <a href="view.php?id=<?php echo $art['id']; ?>" class="card">

                    <img src="uploads/<?php echo $art['image']; ?>">

                    <div class="card-overlay">
                        <div class="likes">
                            <i class="fas fa-heart"></i>
                            <?php echo $art['likes']; ?>
                        </div>
                    </div>

                </a>
            <?php endforeach; ?>
        </div>

        <a href="creations.php" class="more-btn">View More</a>
    </section>

    <script src="script.js"></script>
</body>

</html>