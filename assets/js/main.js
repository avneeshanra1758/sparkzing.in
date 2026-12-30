(function () {
  var toggle = document.getElementById("nav-toggle");
  var nav = document.getElementById("site-nav");
  if (toggle && nav) {
    toggle.addEventListener("click", function () {
      var open = nav.classList.toggle("is-open");
      toggle.setAttribute("aria-expanded", open ? "true" : "false");
      toggle.textContent = open ? "Close" : "Menu";
    });
  }

  document.querySelectorAll("[data-photo-src]").forEach(function (button) {
    button.addEventListener("click", function () {
      var photo = document.getElementById("product-photo");
      if (!photo) return;
      photo.src = button.getAttribute("data-photo-src");
      document.querySelectorAll("[data-photo-src]").forEach(function (item) {
        item.classList.remove("ring-2", "ring-ember");
      });
      button.classList.add("ring-2", "ring-ember");
    });
  });

  var revealables = document.querySelectorAll("[data-reveal]");
  if ("IntersectionObserver" in window && revealables.length) {
    var io = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        if (!entry.isIntersecting) return;
        entry.target.classList.add("animate-rise");
        io.unobserve(entry.target);
      });
    }, { threshold: 0.16 });
    revealables.forEach(function (el) { io.observe(el); });
  } else {
    revealables.forEach(function (el) { el.classList.add("animate-rise"); });
  }

  document.querySelectorAll("[data-product-thumb]").forEach(function (thumb) {
    thumb.addEventListener("click", function () {
      var photo = document.getElementById("product-photo");
      if (!photo) return;
      photo.src = thumb.getAttribute("data-src");
      document.querySelectorAll("[data-product-thumb]").forEach(function (item) {
        item.classList.remove("border-ember");
        item.classList.add("border-transparent");
      });
      thumb.classList.add("border-ember");
      thumb.classList.remove("border-transparent");
    });
  });

  var track = document.querySelector("[data-reel-track]");
  if (!track) return;
  var feed = track.getAttribute("data-feed") || "reels-feed.php";

  function card(reel) {
    if (!reel.video) return null;
    var frame = document.createElement("article");
    frame.className = "reel-card";
    var video = document.createElement("video");
    video.src = reel.video;
    video.autoplay = true;
    video.muted = true;
    video.loop = true;
    video.playsInline = true;
    video.setAttribute("playsinline", "");
    video.preload = "auto";
    if (reel.poster) video.poster = reel.poster;
    frame.appendChild(video);
    video.play().catch(function () {});
    return frame;
  }

  function paint(reels) {
    if (!reels || !reels.length) return;
    track.innerHTML = "";
    reels.concat(reels).forEach(function (reel) {
      var node = card(reel);
      if (node) track.appendChild(node);
    });
  }

  function pull() {
    fetch(feed, { headers: { Accept: "application/json" } })
      .then(function (res) { return res.json(); })
      .then(function (data) {
        if (!data || !data.reels || !data.reels.length) return;
        if (data.reels.length * 2 !== track.querySelectorAll(".reel-card").length) paint(data.reels);
      })
      .catch(function () {});
  }

  pull();
  setInterval(pull, 10 * 60 * 1000);
})();
