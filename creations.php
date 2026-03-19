<?php
$data = json_decode(file_get_contents("data.json"), true) ?? [];

$tags = [];
$years = [];

foreach ($data as $art) {
    foreach ($art['tags'] ?? [] as $t) {
        $tags[$t] = true;
    }
    $years[$art['year']] = true;
}
?>

<!DOCTYPE html>
<html>

<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Artworks</title>
    <link rel="icon" type="image/png" href="assets/Favicon.ico">
    <link rel="stylesheet" href="style.css">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>

<body>

    <header class="topbar">
        <nav>
            <a href="index.php">Back</a>
        </nav>
    </header>

    <div class="search-hero">
        <h1>Artworks</h1>
        <input type="text" id="search" placeholder="Search artworks...">
    </div>

    <div class="filters">

        <div class="filter-group">
            <span>Tags:</span>
            <?php foreach ($tags as $tag => $_): ?>
                <button onclick="filterTag('<?php echo $tag; ?>', this)">
                    <?php echo $tag; ?>
                </button>
            <?php endforeach; ?>
            <button onclick="resetFilter()">All</button>
        </div>

        <div class="filter-group">
            <span>Year:</span>
            <?php foreach ($years as $year => $_): ?>
                <button onclick="filterYear('<?php echo $year; ?>', this)">
                    <?php echo $year; ?>
                </button>
            <?php endforeach; ?>
        </div>

    </div>

    <div class="gallery" id="gallery">
        <?php foreach ($data as $art): ?>
            <a href="view.php?id=<?php echo $art['id']; ?>" class="card"
                data-title="<?php echo strtolower($art['title']); ?>"
                data-tags="<?php echo implode(',', $art['tags'] ?? []); ?>" data-year="<?php echo $art['year']; ?>">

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

    <script src="script.js"></script>

    <script>
        let activeTag = null;
        let activeYear = null;

        document.getElementById("search").addEventListener("input", function () {
            applyFilters();
        });

        function filterTag(tag, btn) {
            activeTag = tag;

            document.querySelectorAll(".filter-group button").forEach(b => b.classList.remove("active"));
            btn.classList.add("active");

            applyFilters();
        }

        function filterYear(year, btn) {
            activeYear = year;

            document.querySelectorAll(".filter-group button").forEach(b => b.classList.remove("active"));
            btn.classList.add("active");

            applyFilters();
        }

        function resetFilter() {
            activeTag = null;
            activeYear = null;
            applyFilters();
        }

        function applyFilters() {
            const search = document.getElementById("search").value.toLowerCase();

            document.querySelectorAll(".card").forEach(card => {
                const title = card.dataset.title || "";
                const tags = card.dataset.tags;
                const year = card.dataset.year;

                let show = true;

                if (search && !(title.includes(search) || tags.includes(search))) {
                    show = false;
                }
                if (activeTag && !tags.includes(activeTag)) show = false;
                if (activeYear && year != activeYear) show = false;

                card.style.display = show ? "block" : "none";
            });
        }
    </script>

</body>

</html>