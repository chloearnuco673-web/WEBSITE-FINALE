
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Heneral Luna | Gallery</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
    <a href="index.php" class="logo">HENERAL <span>LUNA</span></a>
    <nav>
        <a href="index.php">Home</a>
        <a href="about.php">About</a>
        <a href="characters.php">Characters</a>
        <a href="gallery.php" class="active">Gallery</a>
        <a href="contact.php">Contact</a>
    </nav>
</header>

<section class="page-banner">
    <h1>MOVIE GALLERY</h1>
    <p>Explore memorable scenes and movie highlights.</p>
</section>

<section class="gallery-section">

    <div class="gallery-filters">
        <button class="filter-btn active" data-filter="all">All</button>
        <button class="filter-btn" data-filter="photo">Photos</button>
        <button class="filter-btn" data-filter="video">Videos</button>
    </div>

    <div class="gallery-grid">

        <div class="gallery-item photo">
            <img src="images/poster.jpg" alt="Heneral Luna poster">
            <h3>Official Movie Poster</h3>
        </div>

        <div class="gallery-item photo">
            <img src="images/scene1.jpg" alt="General Antonio Luna">
            <h3>General Antonio Luna</h3>
        </div>

        <div class="gallery-item photo">
            <img src="images/scene2.jpg" alt="Filipino soldiers">
            <h3>Filipino Soldiers</h3>
        </div>

        <div class="gallery-item photo">
            <img src="images/scene3.jpg" alt="Battlefield scene">
            <h3>Battlefield Scene</h3>
        </div>

        <div class="gallery-item video video-card" data-video="smK5uOaTFyg">
            <div class="video-thumb">
                <img src="https://img.youtube.com/vi/smK5uOaTFyg/hqdefault.jpg"
                     alt="Movie Highlight 1">
                <div class="play-button">▶</div>
            </div>
            <h3>Movie Highlight 1</h3>
        </div>

        <div class="gallery-item video video-card" data-video="WIc1VuKhjAI">
            <div class="video-thumb">
                <img src="https://img.youtube.com/vi/WIc1VuKhjAI/hqdefault.jpg"
                     alt="Official Heneral Luna trailer">
                <div class="play-button">▶</div>
            </div>
            <h3>Official Trailer</h3>
        </div>

        <div class="gallery-item video video-card" data-video="2Lx-W3mSevw">
            <div class="video-thumb">
                <img src="https://img.youtube.com/vi/2Lx-W3mSevw/hqdefault.jpg"
                     alt="Movie Highlight 3">
                <div class="play-button">▶</div>
            </div>
            <h3>Movie Highlight 3</h3>
        </div>

        <div class="gallery-item video video-card" data-video="O7Y_wX3czfg">
            <div class="video-thumb">
                <img src="https://img.youtube.com/vi/O7Y_wX3czfg/hqdefault.jpg"
                     alt="Movie Highlight 4">
                <div class="play-button">▶</div>
            </div>
            <h3>Movie Highlight 4</h3>
        </div>

    </div>
</section>

<div class="video-modal" id="videoModal">
    <div class="video-container">
        <button class="close-video" id="closeVideo" aria-label="Close video">×</button>
        <iframe id="videoFrame"
                src=""
                title="Heneral Luna video"
                allow="autoplay; encrypted-media; picture-in-picture"
                allowfullscreen>
        </iframe>
    </div>
</div>

<footer>
    © 2026 Heneral Luna Movie Website | Educational Project
</footer>

<script src="script.js"></script>
</body>
</html>
