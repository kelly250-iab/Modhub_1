// ==============================
// AN1 Clone - Main JavaScript
// ==============================

// ---- Analytics Tracking ----
(function initTracking() {
    // Notify PHP session has started
    fetch('track_session.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ action: 'start' })
    }).catch(() => {});

    // Send heartbeat every 10 seconds to track stay duration
    setInterval(function () {
        fetch('track_session.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ action: 'heartbeat' })
        }).catch(() => {});
    }, 10000);
})();


// ---- Slideshow Logic ----
var currentSlide = 0;
var slides = document.querySelectorAll('.slide');
var slideTimer = null;

function showSlide(index) {
    slides.forEach(function (s) { s.classList.remove('active'); });
    currentSlide = (index + slides.length) % slides.length;
    slides[currentSlide].classList.add('active');
}

function moveSlide(direction) {
    showSlide(currentSlide + direction);
    resetSlideTimer();
}

function resetSlideTimer() {
    clearInterval(slideTimer);
    if (slides.length > 1) {
        slideTimer = setInterval(function () {
            showSlide(currentSlide + 1);
        }, 5000);
    }
}

if (slides.length > 1) {
    resetSlideTimer();
}


// ---- Screenshot Aspect Ratio Detector ----
function detectAspectRatio(img) {
    if (!img.complete) {
        img.addEventListener('load', function () {
            applyAspectClass(img);
        });
    } else {
        applyAspectClass(img);
    }
}

function applyAspectClass(img) {
    if (img.naturalHeight > img.naturalWidth) {
        img.classList.add('portrait');
        img.classList.remove('landscape');
    } else {
        img.classList.add('landscape');
        img.classList.remove('portrait');
    }
}

// Run on any screenshots already in the DOM on page load
document.addEventListener('DOMContentLoaded', function () {
    var screenshots = document.querySelectorAll('.screenshot-img');
    screenshots.forEach(function (img) {
        detectAspectRatio(img);
    });
});


// ---- Download Countdown Timer ----
function startDownloadTimer() {
    var preState = document.getElementById('dl-pre-state');
    var timerState = document.getElementById('dl-timer-state');
    var readyState = document.getElementById('dl-ready-state');
    var countVal = document.getElementById('countdown-val');

    if (!preState || !timerState || !readyState || !countVal) return;

    preState.style.display = 'none';
    timerState.style.display = 'block';
    readyState.style.display = 'none';

    var count = 5;
    countVal.textContent = count;

    var countdownInterval = setInterval(function () {
        count--;
        countVal.textContent = count;

        if (count <= 0) {
            clearInterval(countdownInterval);
            timerState.style.display = 'none';
            readyState.style.display = 'block';
        }
    }, 1000);
}


// ---- Client-side Navbar Search Filtering ----
// Live filter on search input (if admin dashboard table is present)
var searchField = document.getElementById('admin-search');
if (searchField) {
    searchField.addEventListener('input', function () {
        var query = this.value.toLowerCase();
        var rows = document.querySelectorAll('.admin-table tbody tr');
        rows.forEach(function (row) {
            var text = row.innerText.toLowerCase();
            row.style.display = text.includes(query) ? '' : 'none';
        });
    });
}


// ---- Hamburger Mobile Nav Toggle ----
document.addEventListener('DOMContentLoaded', function () {
    var hamburger = document.getElementById('hamburger-btn');
    var siteNav = document.getElementById('site-nav');
    var overlay = document.getElementById('mobile-overlay');

    function openNav() {
        if (hamburger) hamburger.classList.add('open');
        if (siteNav) siteNav.classList.add('nav-open');
        if (overlay) overlay.classList.add('open');
        document.body.style.overflow = 'hidden';
    }

    function closeNav() {
        if (hamburger) hamburger.classList.remove('open');
        if (siteNav) siteNav.classList.remove('nav-open');
        if (overlay) overlay.classList.remove('open');
        document.body.style.overflow = '';
    }

    if (hamburger) {
        hamburger.addEventListener('click', function () {
            if (siteNav && siteNav.classList.contains('nav-open')) {
                closeNav();
            } else {
                openNav();
            }
        });
    }

    // Close when clicking the overlay
    if (overlay) {
        overlay.addEventListener('click', closeNav);
    }

    // Close nav on window resize to desktop
    window.addEventListener('resize', function () {
        if (window.innerWidth > 768) {
            closeNav();
        }
    });
});


// ---- Admin Sidebar Toggle (Mobile) ----
document.addEventListener('DOMContentLoaded', function () {
    var adminToggleBtn = document.getElementById('admin-menu-toggle');
    var adminNav = document.querySelector('.admin-nav');

    if (adminToggleBtn && adminNav) {
        adminToggleBtn.addEventListener('click', function () {
            adminNav.classList.toggle('open');
        });

        // Close on outside click
        document.addEventListener('click', function (e) {
            if (!e.target.closest('.admin-sidebar')) {
                adminNav.classList.remove('open');
            }
        });
    }
});


// ---- Dropdown Navigation Toggle (Desktop Fallback) ----
document.addEventListener('DOMContentLoaded', function () {
    var dropdownToggles = document.querySelectorAll('.dropdown-toggle');
    dropdownToggles.forEach(function (toggle) {
        toggle.addEventListener('click', function (e) {
            // On desktop the CSS hover handles it; on mobile we toggle via click
            if (window.innerWidth <= 768) {
                var menu = this.parentElement.querySelector('.dropdown-menu');
                if (menu) {
                    var isVisible = menu.style.display === 'block';
                    document.querySelectorAll('.dropdown-menu').forEach(function (m) {
                        m.style.display = 'none';
                    });
                    menu.style.display = isVisible ? 'none' : 'block';
                }
            }
        });
    });

    // Close dropdowns when clicking outside (desktop)
    document.addEventListener('click', function (e) {
        if (window.innerWidth > 768 && !e.target.closest('.nav-dropdown')) {
            document.querySelectorAll('.dropdown-menu').forEach(function (m) {
                m.style.display = 'none';
            });
        }
    });
});
