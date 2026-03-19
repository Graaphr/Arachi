// ⚡ APPLY THEME EARLY (before UI shows)
const savedTheme = localStorage.getItem("theme") || "dark";

if (savedTheme === "light") {
    document.body.classList.add("light");
}

document.addEventListener("DOMContentLoaded", () => {
    applyThemeAssets(savedTheme);
});

function preview(event) {
    const img = document.getElementById('preview');
    img.src = URL.createObjectURL(event.target.files[0]);
}

// ⚡ Splash screen
window.addEventListener("load", () => {
    const splash = document.getElementById("splash");

    setTimeout(() => {
        splash.classList.add("hide");
    }, 1500); // duration
});

// 🌙 Theme toggle (optional improvement)
function toggleTheme() {
    const icon = document.querySelector(".theme-btn i");

    document.body.classList.toggle("light");

    let theme = "dark";

    if (document.body.classList.contains("light")) {
        theme = "light";
        icon.classList.replace("fa-moon", "fa-sun");
    } else {
        icon.classList.replace("fa-sun", "fa-moon");
    }

    localStorage.setItem("theme", theme);

    applyThemeAssets(theme); // 🔥 switch images
}

function applyThemeAssets(theme) {
    const logo = document.getElementById("logoImg");
    const Hero = document.getElementById("logoHeroImg");
    const splash = document.getElementById("splashImg");

    if (theme === "light") {
        logo.src = "assets/Logo Colored-Long.png";
        Hero.src = "assets/Logo Colored-Long.png";
        splash.src = "assets/Logo Colored-Long.png";
    } else {
        logo.src = "assets/Logo Vector-Long.png";
        Hero.src = "assets/Logo Vector-Long.png";
        splash.src = "assets/Logo Vector-Long.png";
    }
}

function openModal(src) {
    document.getElementById("modal").style.display = "flex";
    document.getElementById("modalImg").src = src;
}

function closeModal() {
    document.getElementById("modal").style.display = "none";
}

let activeTags = new Set();
let activeYears = new Set();

// 🔍 SEARCH
const title = card.dataset.title || "";
const tags = card.dataset.tags || "";

if (search && !(title.includes(search) || tags.includes(search))) {
    show = false;
}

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

// 🔁 RESET
function resetFilter() {
    activeTags.clear();
    activeYears.clear();

    document.querySelectorAll(".filter-group button").forEach(b => {
        b.classList.remove("active");
    });

    applyFilters();
}

// 🔥 CORE FILTER ENGINE
function applyFilters() {
    const search = document.getElementById("search").value.toLowerCase();

    document.querySelectorAll(".card").forEach(card => {
        const title = card.dataset.title || "";
        const tags = card.dataset.tags || "";
        const year = card.dataset.year;

        let show = true;

        // 🔎 search title + tags
        if (search && !(title.includes(search) || tags.includes(search))) {
            show = false;
        }

        // 🎯 tags
        if (activeTags.size > 0) {
            let match = [...activeTags].some(tag => tags.includes(tag));
            if (!match) show = false;
        }

        // 📅 year
        if (activeYears.size > 0) {
            if (!activeYears.has(year)) show = false;
        }

        card.style.display = show ? "inline-block" : "none";
    });
}