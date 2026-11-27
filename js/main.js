/* Digital Mony Global — single page behaviour (plain JavaScript) */
(function () {
  "use strict";
  var D = document, body = D.body, root = D.documentElement;
  root.classList.add("js");
  var $ = function (s, c) { return (c || D).querySelector(s); };
  var $$ = function (s, c) { return [].slice.call((c || D).querySelectorAll(s)); };

  /* ---------- Preloader ---------- */
  var pre = $("#preloader");
  function hidePre() { if (!pre) return; pre.classList.add("done"); setTimeout(function () { pre && pre.remove(); pre = null; }, 800); }
  window.addEventListener("load", function () { setTimeout(hidePre, 900); });
  setTimeout(hidePre, 3500);

  /* ---------- Header: shrink, progress, to-top, scroll spy ---------- */
  var hdr = $("#hdr"), prog = $("#progress"), topBtn = $("#to-top"), tl = $(".timeline");
  var spyLinks = $$("[data-spy]");

var sections = spyLinks.map(function (a) {
  var href = a.getAttribute("href") || "";

  // Ignore invalid links like # and index.php
  if (href.length < 2 || href.charAt(0) !== "#") {
    return null;
  }

  // Find section safely using its ID
  return document.getElementById(href.substring(1));
});
  function onScroll() {
    var y = window.pageYOffset, h = root.scrollHeight - window.innerHeight;
    prog.style.width = (h > 0 ? y / h * 100 : 0) + "%";
    hdr.classList.toggle("shrink", y > 40);
    topBtn.classList.toggle("show", y > 500);
    var cur = -1;
    sections.forEach(function (s, i) { if (s && s.getBoundingClientRect().top <= 140) cur = i; });
    spyLinks.forEach(function (a) { a.classList.toggle("active", spyLinks.indexOf(a) !== -1 && sections[spyLinks.indexOf(a)] === sections[cur]); });
    if (tl) {
      var r = tl.getBoundingClientRect(), p = Math.min(Math.max((window.innerHeight * .6 - r.top) / r.height, 0), 1);
      var line = $(".line", tl); if (line) line.style.height = (p * 100) + "%";
    }
  }
  window.addEventListener("scroll", onScroll, { passive: true }); onScroll();
  topBtn.addEventListener("click", function () { window.scrollTo({ top: 0, behavior: "smooth" }); });

  /* ---------- Mobile menu + accordion ---------- */
  var burger = $("#burger"), mm = $("#mobile-menu"), acc = $(".m-acc", mm);
  function closeMenu() {
    mm.classList.remove("open"); burger.classList.remove("on");
    burger.setAttribute("aria-expanded", "false"); body.classList.remove("lock");
  }
  burger.addEventListener("click", function () {
    var open = mm.classList.toggle("open");
    burger.classList.toggle("on", open);
    burger.setAttribute("aria-expanded", open ? "true" : "false");
    body.classList.toggle("lock", open);
  });
  acc.addEventListener("click", function () {
    var open = acc.classList.toggle("open");
    acc.setAttribute("aria-expanded", open ? "true" : "false");
  });
  $$("a", mm).forEach(function (a) { a.addEventListener("click", closeMenu); });
  window.addEventListener("resize", function () { if (window.innerWidth >= 1024) closeMenu(); });

  /* ---------- Desktop mega menu (touch support + Esc) ---------- */
  var dd = $(".has-drop");
  if (dd) {
    $(".nav-link", dd).addEventListener("click", function (e) {
      if (!window.matchMedia("(hover:hover)").matches && !dd.classList.contains("open")) { e.preventDefault(); dd.classList.add("open"); }
    });
    D.addEventListener("click", function (e) { if (!dd.contains(e.target)) dd.classList.remove("open"); });
    $$("a", dd).forEach(function (a) { a.addEventListener("click", function () { dd.classList.remove("open"); if (D.activeElement) D.activeElement.blur(); }); });
  }

  /* ---------- Service modal ---------- */
  var modal = $("#modal"), panel = $(".panel", modal), lastFocus = null;
  var SV = window.DMG_SERVICES || [];
  function svc(slug) { return SV.filter(function (s) { return s.slug === slug; })[0]; }
  function openService(slug, push) {
    var s = svc(slug); if (!s) return;
    lastFocus = D.activeElement;
    $("#m-icon").innerHTML = s.icon; $("#m-title").textContent = s.name; $("#m-tag").textContent = s.tag;
    $("#m-intro").textContent = s.intro;
    $("#m-feats").innerHTML = s.feats.map(function (f) { return "<li>" + f + "</li>"; }).join("");
    $("#m-steps").innerHTML = s.steps.map(function (t, i) { return "<div><span>" + (i + 1) + "</span>" + t + "</div>"; }).join("");
    $("#m-faq").innerHTML = s.faq.map(function (q, i) { return "<details" + (i === 0 ? " open" : "") + "><summary>" + q[0] + "</summary><p>" + q[1] + "</p></details>"; }).join("");
    modal.classList.add("open"); body.classList.add("lock"); panel.scrollTop = 0;
    $(".close", modal).focus();
    if (push && history.replaceState) history.replaceState(null, "", "#service-" + slug);
  }
  function closeModal() {
    modal.classList.remove("open"); body.classList.remove("lock");
    if (history.replaceState && location.hash.indexOf("#service-") === 0) history.replaceState(null, "", location.pathname + location.search);
    if (lastFocus && lastFocus.focus) lastFocus.focus();
  }
  D.addEventListener("click", function (e) {
    var t = e.target.closest("[data-service]");
    if (t) { e.preventDefault(); closeMenu(); openService(t.getAttribute("data-service"), true); return; }
    if (e.target === modal || e.target.closest("[data-close]")) closeModal();
    var go = e.target.closest("[data-goto]");
    if (go) { e.preventDefault(); closeModal(); var el = $(go.getAttribute("data-goto")); if (el) el.scrollIntoView({ behavior: "smooth" }); }
  });
  D.addEventListener("keydown", function (e) {
    if (e.key === "Escape") { if (modal.classList.contains("open")) closeModal(); closeMenu(); dd && dd.classList.remove("open"); }
    if (e.key === "Tab" && modal.classList.contains("open")) {
      var f = $$("a[href],button,summary,[tabindex]", panel).filter(function (x) { return x.offsetParent !== null; });
      if (!f.length) return;
      var first = f[0], last = f[f.length - 1];
      if (e.shiftKey && D.activeElement === first) { e.preventDefault(); last.focus(); }
      else if (!e.shiftKey && D.activeElement === last) { e.preventDefault(); first.focus(); }
    }
  });
  if (location.hash.indexOf("#service-") === 0) setTimeout(function () { openService(location.hash.slice(9), false); }, 1200);

  /* ---------- Hero slider ---------- */
  var hero = $("[data-slider]");
  if (hero) {
    var slides = $$(".slide", hero), dots = $(".dots", hero), cur = 0, timer, DUR = 6500, paused = false;
    hero.style.setProperty("--dur", DUR + "ms");
    slides.forEach(function (_, i) {
      var b = D.createElement("button"); b.className = "dot"; b.type = "button";
      b.setAttribute("aria-label", "Go to slide " + (i + 1)); b.innerHTML = "<i></i>";
      b.addEventListener("click", function () { go(i); }); dots.appendChild(b);
    });
    var dotEls = $$(".dot", dots);
    function go(n) {
      cur = (n + slides.length) % slides.length;
      slides.forEach(function (s, i) { s.classList.toggle("active", i === cur); s.setAttribute("aria-hidden", i !== cur); });
      dotEls.forEach(function (d, i) { d.classList.remove("active"); void d.offsetWidth; d.classList.toggle("active", i === cur); });
      clearTimeout(timer); if (!paused) timer = setTimeout(function () { go(cur + 1); }, DUR);
    }
    $("[data-prev]", hero).addEventListener("click", function () { go(cur - 1); });
    $("[data-next]", hero).addEventListener("click", function () { go(cur + 1); });
    hero.addEventListener("mouseenter", function () { paused = true; hero.classList.add("paused"); clearTimeout(timer); });
    hero.addEventListener("mouseleave", function () { paused = false; hero.classList.remove("paused"); go(cur); });
    var sx = 0;
    hero.addEventListener("touchstart", function (e) { sx = e.touches[0].clientX; }, { passive: true });
    hero.addEventListener("touchend", function (e) { var dx = e.changedTouches[0].clientX - sx; if (Math.abs(dx) > 50) go(cur + (dx < 0 ? 1 : -1)); }, { passive: true });
    setTimeout(function () { go(0); }, 300);
  }

  /* ---------- Carousels (arrows, dots, auto-advance) ---------- */
  $$("[data-carousel]").forEach(function (cw) {
    var track = $(".carousel", cw), dotsBox = $(".cdots", cw), pages = 1;
    function build() {
      pages = Math.max(1, Math.round(track.scrollWidth / track.clientWidth));
      dotsBox.innerHTML = "";
      for (var i = 0; i < pages; i++) (function (i) {
        var b = D.createElement("button"); b.type = "button"; b.setAttribute("aria-label", "Page " + (i + 1));
        b.addEventListener("click", function () { track.scrollTo({ left: i * (track.scrollWidth - track.clientWidth) / Math.max(1, pages - 1), behavior: "smooth" }); });
        dotsBox.appendChild(b);
      })(i);
      mark();
    }
    function mark() {
      var max = track.scrollWidth - track.clientWidth, idx = max > 0 ? Math.round(track.scrollLeft / max * (pages - 1)) : 0;
      $$("button", dotsBox).forEach(function (b, i) { b.classList.toggle("on", i === idx); });
    }
    track.addEventListener("scroll", mark, { passive: true });
    window.addEventListener("resize", build); build();
    $$("[data-dir]", cw).forEach(function (b) {
      b.addEventListener("click", function () { track.scrollBy({ left: (+b.getAttribute("data-dir")) * track.clientWidth * .8, behavior: "smooth" }); });
    });
    if (cw.hasAttribute("data-auto")) setInterval(function () {
      if (cw.matches(":hover") || modal.classList.contains("open")) return;
      var end = track.scrollLeft + track.clientWidth >= track.scrollWidth - 10;
      track.scrollTo({ left: end ? 0 : track.scrollLeft + 340, behavior: "smooth" });
    }, 4500);
  });

  /* ---------- Reveal on scroll + counters ---------- */
  function count(el) {
    var to = parseFloat(el.getAttribute("data-count")), dec = parseInt(el.getAttribute("data-decimals") || "0", 10), suf = el.getAttribute("data-suffix") || "", pre = el.getAttribute("data-prefix") || "", t0 = null, dur = 1800;
    function f(t) { if (!t0) t0 = t; var p = Math.min((t - t0) / dur, 1), v = to * (1 - Math.pow(1 - p, 3)); el.textContent = pre + (dec ? v.toFixed(dec) : Math.round(v).toLocaleString("en-IN")) + suf; if (p < 1) requestAnimationFrame(f); }
    requestAnimationFrame(f);
  }
  $$("[data-stagger]").forEach(function (p) {
    $$(":scope > *", p).forEach(function (c, i) {
      if (!c.hasAttribute("data-anim")) c.setAttribute("data-anim", p.getAttribute("data-stagger") || "up");
      c.style.setProperty("--d", (i * .09) + "s");
    });
  });
  var io = "IntersectionObserver" in window ? new IntersectionObserver(function (es) {
    es.forEach(function (e) {
      if (!e.isIntersecting) return;
      e.target.classList.add("in"); io.unobserve(e.target);
      if (e.target.hasAttribute("data-count")) count(e.target);
    });
  }, { threshold: .15, rootMargin: "0px 0px -40px 0px" }) : null;
  $$("[data-anim],[data-count]").forEach(function (el) { if (io) io.observe(el); else { el.classList.add("in"); if (el.hasAttribute("data-count")) count(el); } });

  /* ---------- Particles + cursor glow ---------- */
  $$("[data-particles]").forEach(function (box) {
    var n = window.innerWidth < 640 ? 8 : 16, g = ["\u20B9", "\u2022", "+"];
    for (var i = 0; i < n; i++) {
      var s = D.createElement("span"); s.textContent = g[i % 3];
      s.style.cssText = "left:" + (Math.random() * 100) + "%;font-size:" + (14 + Math.random() * 30) + "px;animation-duration:" + (12 + Math.random() * 14) + "s;animation-delay:-" + (Math.random() * 20) + "s";
      box.appendChild(s);
    }
  });

  /* ---------- Tilt cards (mouse devices only) ---------- */
  if (window.matchMedia("(hover:hover) and (pointer:fine)").matches) {
    $$("[data-tilt]").forEach(function (c) {
      c.addEventListener("mousemove", function (e) {
        var r = c.getBoundingClientRect(), x = (e.clientX - r.left) / r.width - .5, y = (e.clientY - r.top) / r.height - .5;
        c.style.transform = "perspective(800px) rotateY(" + (x * 8) + "deg) rotateX(" + (-y * 8) + "deg) translateY(-4px)";
      });
      c.addEventListener("mouseleave", function () { c.style.transform = ""; });
    });
  }

  /* ---------- Button ripple ---------- */
  D.addEventListener("click", function (e) {
    var b = e.target.closest(".btn"); if (!b) return;
    var r = b.getBoundingClientRect(), s = Math.max(r.width, r.height), sp = D.createElement("span");
    sp.className = "ripple"; sp.style.cssText = "width:" + s + "px;height:" + s + "px;left:" + (e.clientX - r.left - s / 2) + "px;top:" + (e.clientY - r.top - s / 2) + "px";
    b.appendChild(sp); setTimeout(function () { sp.remove(); }, 650);
  });

  /* ---------- Demo forms (connect to your backend) ---------- */
  $$("form[data-demo]").forEach(function (f) {
    f.addEventListener("submit", function (e) {
      e.preventDefault(); var n = $(".form-note", f);
      if (n) { n.classList.add("show"); n.textContent = "Thank you! We have received your details and will call you within one working day."; }
      f.reset();
    });
  });

  var yr = $("#yr"); if (yr) yr.textContent = new Date().getFullYear();
})();
