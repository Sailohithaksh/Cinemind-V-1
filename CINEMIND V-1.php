
<?php

// ========================================
// CINEMIND AI - PHP TO PYTHON CONNECTION
// ========================================

if (
    $_SERVER["REQUEST_METHOD"] === "POST" &&
    ($_POST["action"] ?? "") === "ai_search"
) {
    header("Content-Type: application/json; charset=UTF-8");

    $query = trim($_POST["query"] ?? "");

    if ($query === "") {
        http_response_code(400);
        echo json_encode(["error" => "Please enter a search query"]);
        exit;
    }

    $data = json_encode(["query" => $query]);

    $options = [
        "http" => [
            "header" => "Content-Type: application/json\r\n",
            "method" => "POST",
            "content" => $data,
            "timeout" => 15,
            "ignore_errors" => true
        ]
    ];

    $context = stream_context_create($options);

    $response = @file_get_contents(
        "http://127.0.0.1:5000/recommend",
        false,
        $context
    );

    if ($response === false) {
        http_response_code(502);
        echo json_encode([
            "error" => "Python AI is not responding. Check Flask server."
        ]);
        exit;
    }

    echo $response;
    exit;
}

if (
    $_SERVER["REQUEST_METHOD"] === "POST" &&
    ($_POST["action"] ?? "") === "all_movies"
) {
    header("Content-Type: application/json; charset=UTF-8");

    $options = [
        "http" => [
            "method" => "GET",
            "timeout" => 15,
            "ignore_errors" => true
        ]
    ];

    $context = stream_context_create($options);

    $response = @file_get_contents(
        "http://127.0.0.1:5000/movies",
        false,
        $context
    );

    if ($response === false) {
        http_response_code(502);
        echo json_encode(["error" => "Python AI is not responding."]);
        exit;
    }

    echo $response;
    exit;
}




// ========================================
// MOVIE DATASET
// ========================================

$movies = [

    [
        "title" => "RRR",
        "year" => 2022,
        "language" => "Telugu",
        "genre" => "Action",
        "rating" => "8.0",
        "emoji" => "🔥",
        "description" => "Two legendary revolutionaries fight for freedom and friendship.",
        "color" => "linear-gradient(145deg,#8b1e16,#f59e0b)"
    ],

    [
        "title" => "Baahubali",
        "year" => 2015,
        "language" => "Telugu",
        "genre" => "Fantasy",
        "rating" => "8.0",
        "emoji" => "⚔️",
        "description" => "A young warrior discovers his royal legacy.",
        "color" => "linear-gradient(145deg,#172554,#0e7490)"
    ],

    [
        "title" => "Eega",
        "year" => 2012,
        "language" => "Telugu",
        "genre" => "Fantasy",
        "rating" => "7.7",
        "emoji" => "🪰",
        "description" => "A unique revenge story with an unexpected hero.",
        "color" => "linear-gradient(145deg,#064e3b,#16a34a)"
    ],

    [
        "title" => "Jersey",
        "year" => 2019,
        "language" => "Telugu",
        "genre" => "Drama",
        "rating" => "8.5",
        "emoji" => "🏏",
        "description" => "A father tries to fulfil his dream of becoming a cricketer.",
        "color" => "linear-gradient(145deg,#334155,#64748b)"
    ],

    [
        "title" => "Interstellar",
        "year" => 2014,
        "language" => "English",
        "genre" => "Sci-Fi",
        "rating" => "8.7",
        "emoji" => "🚀",
        "description" => "An incredible journey through space and time.",
        "color" => "linear-gradient(145deg,#111827,#4338ca)"
    ],

    [
        "title" => "Inception",
        "year" => 2010,
        "language" => "English",
        "genre" => "Sci-Fi",
        "rating" => "8.8",
        "emoji" => "🌀",
        "description" => "A thief enters people's dreams to steal secrets.",
        "color" => "linear-gradient(145deg,#312e81,#9333ea)"
    ],

    [
        "title" => "3 Idiots",
        "year" => 2009,
        "language" => "Hindi",
        "genre" => "Comedy",
        "rating" => "8.4",
        "emoji" => "🎓",
        "description" => "Three friends discover the real meaning of education.",
        "color" => "linear-gradient(145deg,#14532d,#65a30d)"
    ],

    [
        "title" => "Dangal",
        "year" => 2016,
        "language" => "Hindi",
        "genre" => "Drama",
        "rating" => "8.3",
        "emoji" => "🏅",
        "description" => "A father trains his daughters to become wrestlers.",
        "color" => "linear-gradient(145deg,#7c2d12,#ea580c)"
    ]

];

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>CineMind AI | Smart Movie Recommendations</title>

<style>

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    background: #080b14;
    color: white;
    font-family: Arial, sans-serif;
}

/* NAVBAR */

nav {
    height: 75px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 0 8%;
    background: #101522;
    border-bottom: 1px solid #252c3d;
}

.logo {
    font-size: 25px;
    font-weight: bold;
    color: #a78bfa;
}

.logo span {
    color: white;
}

nav a {
    color: #cbd5e1;
    text-decoration: none;
    margin-left: 25px;
    font-size: 14px;
}

nav a:hover {
    color: #a78bfa;
}

/* HERO */

.hero {
    min-height: 420px;
    padding: 100px 8%;
    background:
    radial-gradient(circle at 80% 30%, #4338ca55, transparent 35%),
    linear-gradient(120deg, #111827, #080b14);
}

.tag {
    color: #a78bfa;
    letter-spacing: 3px;
    font-size: 12px;
    margin-bottom: 20px;
}

.hero h1 {
    font-size: clamp(38px, 6vw, 65px);
    max-width: 700px;
    line-height: 1.1;
}

.hero h1 span {
    color: #a78bfa;
}

.hero p {
    color: #aab3c5;
    margin-top: 20px;
    max-width: 550px;
    line-height: 1.7;
}

/* SEARCH */

.search-box {
    display: flex;
    max-width: 600px;
    margin-top: 30px;
    background: #1a2233;
    border: 1px solid #414b65;
    border-radius: 10px;
    overflow: hidden;
}

.search-box input {
    flex: 1;
    padding: 17px;
    background: transparent;
    color: white;
    border: none;
    outline: none;
    font-size: 15px;
    min-width: 0;
}

.search-box button {
    padding: 0 25px;
    border: none;
    background: #8b5cf6;
    color: white;
    font-weight: bold;
    cursor: pointer;
}

.search-box button:hover {
    background: #7c3aed;
}

/* SECTIONS */

.section {
    padding: 55px 8%;
}

.section-heading {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 15px;
    margin-bottom: 25px;
}

.section-heading h2 {
    font-size: 27px;
}

.section-heading p {
    color: #929db2;
    font-size: 13px;
    margin-top: 8px;
}

/* FILTERS */

.filters {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
    margin-bottom: 30px;
}

.filter-btn {
    background: #171e2e;
    color: #cbd5e1;
    border: 1px solid #30394d;
    border-radius: 25px;
    padding: 10px 19px;
    cursor: pointer;
}

.filter-btn.active,
.filter-btn:hover {
    background: #8b5cf6;
    border-color: #8b5cf6;
    color: white;
}

/* MOVIE GRID */

.movie-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(190px, 1fr));
    gap: 22px;
}

.movie-card {
    background: #141b29;
    border: 1px solid #293246;
    border-radius: 13px;
    overflow: hidden;
    transition: 0.3s;
}

.movie-card:hover {
    transform: translateY(-7px);
    border-color: #8b5cf6;
    box-shadow: 0 12px 30px #0006;
}

.poster {
    height: 240px;
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
    text-align: center;
    padding: 15px;
}

.poster .emoji {
    font-size: 65px;
    margin-bottom: 20px;
}

.poster h3 {
    font-size: 24px;
    text-shadow: 0 2px 8px #0008;
}

.movie-info {
    padding: 17px;
}

.movie-info h3 {
    font-size: 17px;
    margin-bottom: 10px;
}

.movie-meta {
    display: flex;
    justify-content: space-between;
    color: #aab3c5;
    font-size: 12px;
}

.rating {
    color: #facc15;
}

.genre {
    display: inline-block;
    margin-top: 13px;
    background: #29213f;
    color: #c4b5fd;
    padding: 5px 10px;
    border-radius: 15px;
    font-size: 11px;
}

.movie-info p {
    color: #9ba6ba;
    font-size: 12px;
    line-height: 1.5;
    margin-top: 12px;
}

.empty {
    color: #9ba6ba;
    padding: 25px 0;
    display: none;
}

/* AI SECTION */

.ai-section {
    margin: 20px 8% 60px;
    padding: 45px;
    background: linear-gradient(120deg,#28205a,#151b35);
    border: 1px solid #51418a;
    border-radius: 18px;
}

.ai-section h2 {
    font-size: 28px;
    margin-bottom: 15px;
}

.ai-section p {
    color: #c3c9d8;
    line-height: 1.7;
    max-width: 650px;
}

.ai-btn {
    margin-top: 22px;
    background: #a78bfa;
    color: #100d20;
    border: none;
    padding: 13px 23px;
    border-radius: 8px;
    font-weight: bold;
    cursor: pointer;
}

/* FOOTER */

footer {
    padding: 30px 8%;
    text-align: center;
    color: #788397;
    border-top: 1px solid #252c3d;
    font-size: 13px;
}

@media(max-width:600px) {

    nav {
        padding: 0 5%;
    }

    nav a {
        margin-left: 10px;
        font-size: 12px;
    }

    .hero {
        padding: 75px 6%;
    }

    .section {
        padding: 40px 6%;
    }

    .ai-section {
        margin: 10px 6% 40px;
        padding: 25px;
    }

    .search-box button {
        padding: 0 13px;
    }

}

</style>

</head>

<body>

<!-- NAVBAR -->

<nav>

    <div class="logo">
        🎬 Cine<span>Mind AI</span>
    </div>

    <div>
        <a href="#home">Home</a>
        <a href="#movies">Movies</a>
        <a href="#about">About</a>
    </div>

</nav>


<!-- HERO -->

<section class="hero" id="home">

    <div class="tag">
        YOUR PERSONAL AI MOVIE GUIDE
    </div>

    <h1>
        Discover Movies<br>
        Beyond Your <span>Imagination.</span>
    </h1>

    <p>
        Find your next favourite movie with intelligent
        recommendations. Explore Telugu, Hindi and English cinema.
    </p>

    <div class="search-box">

        <input
            type="text"
            id="searchInput"
            placeholder="Describe the movie you want..."
        >

        <button onclick="searchMovies()">
            Search
        </button>

    </div>

</section>


<!-- MOVIES -->

<section class="section" id="movies">

    <div class="section-heading">

        <div>
            <h2>Explore Movies 🍿</h2>
            <p>Discover something amazing to watch.</p>
        </div>

    </div>


    <!-- FILTERS -->

    <div class="filters">

        <button class="filter-btn active"
                onclick="filterMovies('All',this)">
            All
        </button>

        <button class="filter-btn"
                onclick="filterMovies('Telugu',this)">
            Telugu
        </button>

        <button class="filter-btn"
                onclick="filterMovies('Hindi',this)">
            Hindi
        </button>

        <button class="filter-btn"
                onclick="filterMovies('English',this)">
            English
        </button>

        <button class="filter-btn"
                onclick="filterMovies('Action',this)">
            Action
        </button>

        <button class="filter-btn"
                onclick="filterMovies('Sci-Fi',this)">
            Sci-Fi
        </button>

        <button class="filter-btn"
                onclick="filterMovies('Drama',this)">
            Drama
        </button>

    </div>



<!-- MOVIE CARDS -->

<div class="movie-grid" id="movieGrid">
    <p>Loading all movies...</p>
</div>

<p class="empty" id="emptyMessage">
    No movies found. Try another search!
</p>

</section>




<!-- AI FEATURE -->

<section class="ai-section" id="about">

    <h2>🤖 Meet Your AI Movie Assistant</h2>

    <p>
        CineMind AI understands your movie interests
        and helps you discover movies using a Python
        machine learning recommendation engine.
    </p>

    <button class="ai-btn" onclick="showAIMessage()">
        Explore AI Features →
    </button>

</section>


<!-- FOOTER -->

<footer>

    <p>
        © 2026 CineMind AI | Created with ❤️ by CineMind Team
    </p>

    <p style="margin-top:10px;">
        Discover. Explore. Enjoy.
    </p>

</footer>


<script>

// ========================================
// CINEMIND AI - COMPLETE JAVASCRIPT
// ========================================

const searchInput = document.getElementById("searchInput");
const movieGrid = document.getElementById("movieGrid");
const emptyMessage = document.getElementById("emptyMessage");
let allMovies = [];

// ========================================
// AI MOVIE SEARCH
// ========================================

async function searchMovies() {

    const query = searchInput.value.trim();

    if (!query) {
        alert("Please enter a movie search query!");
        return;
    }

    movieGrid.innerHTML =
        "<p>🤖 CineMind AI is searching...</p>";

    emptyMessage.style.display = "none";

    const formData = new FormData();

    formData.append("action", "ai_search");
    formData.append("query", query);

    try {

        const response = await fetch(window.location.pathname, {
            method: "POST",
            body: formData
        });

        const rawResponse = await response.text();

        let data;

        try {
            data = JSON.parse(rawResponse);
        } catch (error) {
            throw new Error(
                "PHP returned invalid JSON. Check your PHP connection."
            );
        }

        if (!response.ok) {
            throw new Error(data.error || "AI request failed");
        }

        // Support both direct arrays and object responses

        const results = Array.isArray(data)
            ? data
            : (data.results || data.recommendations || []);

        displayResults(results);

    } catch (error) {

        movieGrid.innerHTML = "";

        emptyMessage.textContent = "Error: " + error.message;
        emptyMessage.style.display = "block";

        console.error(error);
    }
}


// ========================================
// DISPLAY AI RECOMMENDATIONS
// ========================================

function displayResults(results) {

    movieGrid.innerHTML = "";

    if (!results || results.length === 0) {

        emptyMessage.textContent =
            "No matching movies found. Try another description!";

        emptyMessage.style.display = "block";

        return;
    }

    emptyMessage.style.display = "none";

    results.forEach(movie => {

        const card = document.createElement("div");
        card.className = "movie-card";

        const poster = document.createElement("div");
        poster.className = "poster";
        poster.style.background =
            "linear-gradient(145deg,#312e81,#4338ca)";

        const emoji = document.createElement("div");
        emoji.className = "emoji";
        emoji.textContent = "🎬";

        const posterTitle = document.createElement("h3");
        posterTitle.textContent = movie.title || "Unknown Movie";

        poster.append(emoji, posterTitle);

        const info = document.createElement("div");
        info.className = "movie-info";

        const title = document.createElement("h3");
        title.textContent = movie.title || "Unknown Movie";

        const meta = document.createElement("div");
        meta.className = "movie-meta";

        const language = document.createElement("span");
        language.textContent = movie.language || "Unknown";

        const match = document.createElement("span");
        match.className = "rating";

        const score = movie.match ?? movie.score;

        match.textContent =
            score !== undefined
                ? "AI Match: " + Number(score).toFixed(2) + "%"
                : "AI Recommended";

        meta.append(language, match);

        const genre = document.createElement("span");
        genre.className = "genre";
        genre.textContent = movie.genre || "Movie";

        const overview = document.createElement("p");
        overview.textContent =
            movie.overview || movie.description || "No description available.";

        info.append(title, meta, genre, overview);

        card.append(poster, info);

        movieGrid.appendChild(card);

    });

    document.getElementById("movies").scrollIntoView({
        behavior: "smooth"
    });
}


// ========================================
// ENTER KEY SEARCH
// ========================================

searchInput.addEventListener("keydown", function(event) {

    if (event.key === "Enter") {
        searchMovies();
    }

});


// ========================================
// LANGUAGE AND GENRE FILTERS
// ========================================

function filterMovies(value, button) {

    const cards = document.querySelectorAll(".movie-card");

    let count = 0;

    document.querySelectorAll(".filter-btn").forEach(btn => {
        btn.classList.remove("active");
    });

    button.classList.add("active");

    cards.forEach(card => {

        const language = card.dataset.language || "";
        const genre = card.dataset.genre || "";

        const matches =
            value === "All" ||
            language.toLowerCase() === value.toLowerCase() ||
            genre.toLowerCase().includes(value.toLowerCase());

        card.style.display = matches ? "" : "none";

        if (matches) {
            count++;
        }

    });

    emptyMessage.style.display =
        count === 0 ? "block" : "none";

}


// ========================================
// AI FEATURES BUTTON
// ========================================

function showAIMessage() {

    alert(
        "CineMind AI uses a Python machine learning engine to recommend movies!"
    );

async function loadAllMovies() {
    const formData = new FormData();
    formData.append("action", "all_movies");

    try {
        const response = await fetch(window.location.pathname, {
            method: "POST",
            body: formData
        });

        const data = await response.json();

        if (!response.ok) {
            throw new Error(data.error || "Unable to load movies");
        }

        allMovies = data.movies || [];
        renderAllMovies("All");

        console.log("Total movies loaded:", allMovies.length);

    } catch (error) {
        movieGrid.innerHTML = "";
        emptyMessage.textContent = "Error loading movies: " + error.message;
        emptyMessage.style.display = "block";
    }
}


function renderAllMovies(filter = "All") {
    movieGrid.innerHTML = "";

    const filteredMovies = allMovies.filter(movie => {
        return filter === "All" ||
            (movie.language || "").toLowerCase() === filter.toLowerCase() ||
            (movie.genre || "").toLowerCase().includes(filter.toLowerCase());
    });

    emptyMessage.style.display =
        filteredMovies.length === 0 ? "block" : "none";

    filteredMovies.forEach(movie => {

        const card = document.createElement("div");
        card.className = "movie-card";

        card.dataset.language = movie.language || "";
        card.dataset.genre = movie.genre || "";

        const poster = document.createElement("div");
        poster.className = "poster";
        poster.style.background = "linear-gradient(145deg,#312e81,#4338ca)";

        const emoji = document.createElement("div");
        emoji.className = "emoji";
        emoji.textContent = "🎬";

        const posterTitle = document.createElement("h3");
        posterTitle.textContent = movie.title;

        poster.append(emoji, posterTitle);

        const info = document.createElement("div");
        info.className = "movie-info";

        const title = document.createElement("h3");
        title.textContent = movie.title;

        const meta = document.createElement("div");
        meta.className = "movie-meta";

        const language = document.createElement("span");
        language.textContent = movie.language || "";

        const rating = document.createElement("span");
        rating.className = "rating";
        rating.textContent = "CineMind AI";

        meta.append(language, rating);

        const genre = document.createElement("span");
        genre.className = "genre";
        genre.textContent = movie.genre || "";

        const overview = document.createElement("p");
        overview.textContent = movie.overview || "";

        info.append(title, meta, genre, overview);
        card.append(poster, info);

        movieGrid.appendChild(card);
    });
}


function filterMovies(value, button) {
    document.querySelectorAll(".filter-btn").forEach(btn => {
        btn.classList.remove("active");
    });

    button.classList.add("active");

    renderAllMovies(value);
}

 loadAllMovies();
}



</script>

</body>
</html>
