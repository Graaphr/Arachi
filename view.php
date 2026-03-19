<?php
$data = json_decode(file_get_contents("data.json"), true) ?? [];
$id = $_GET['id'];

foreach ($data as $art) {
    if ($art['id'] == $id) {
        $current = $art;
        break;
    }
}

$others = array_filter($data, fn($a) => $a['id'] != $id);
shuffle($others);
$others = array_slice($others, 0, 6);

?>

<!DOCTYPE html>
<html>

<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?php echo $current['title']; ?></title>
    <link rel="icon" type="image/png" href="assets/Favicon.ico">
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>

<body>

    <header class="topbar">
        <nav>
            <a href="index.php">Home</a>
        </nav>
        
    </header>

    <div class="view-top">

        <div class="view-image-box">
            <img src="uploads/<?php echo $current['image']; ?>">
        </div>

        <div class="view-info">

            <div class="view-info-top">
                <h1><?php echo $current['title']; ?></h1>

                <p class="desc"><?php echo $current['description']; ?></p>

                <div class="tags">
                    <?php foreach ($current['tags'] ?? [] as $tag): ?>
                        <span>#<?php echo $tag; ?></span>
                    <?php endforeach; ?>
                </div>

                <div class="like-box">
                    <i class="fas fa-heart like-btn" id="like-<?php echo $current['id']; ?>"
                        onclick="likeArt(<?php echo $current['id']; ?>)">
                    </i>

                    <span id="likes-<?php echo $current['id']; ?>">
                        <?php echo $current['likes']; ?>
                    </span>
                </div>
            </div>

            <div class="comments-scroll">
                <h2>Comments</h2>

                <?php foreach ($current['comments'] ?? [] as $c): ?>
                    <div class="comment">
                        <b><?php echo $c['user']; ?></b>
                        <p><?php echo $c['text']; ?></p>
                    </div>
                <?php endforeach; ?>
            </div>

            <div class="comment-input">
                <form action="comment.php" method="POST" class="comment-form">
                    <input type="hidden" name="id" value="<?php echo $current['id']; ?>">

                    <input name="user" placeholder="Your name">
                    <input name="text" placeholder="Write a comment...">

                    <button type="submit">Send</button>
                </form>
            </div>

        </div>

    </div>

    <div class="more-section">
        <h2>More like this</h2>

        <div class="gallery">
            <?php foreach ($others as $art): ?>
                <a href="view.php?id=<?php echo $art['id']; ?>" class="card">
                    <img src="uploads/<?php echo $art['image']; ?>">
                </a>
            <?php endforeach; ?>
        </div>
    </div>
    
    <script src="script.js"></script>

    <script>
        function likeArt(id) {
            const heart = document.getElementById("like-" + id);

            fetch("like.php", {
                method: "POST",
                headers: { "Content-Type": "application/x-www-form-urlencoded" },
                body: "id=" + id
            })
                .then(res => res.text())
                .then(data => {
                    document.getElementById("likes-" + id).innerText = data;

                    heart.classList.toggle("liked");
                });
        }
    </script>

</body>

</html>