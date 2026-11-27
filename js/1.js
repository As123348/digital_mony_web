/* Domestic Money Transfer page — light behaviour (plain JavaScript) */
(function () {
  "use strict";
  var D = document, body = D.body, root = D.documentElement;
  root.classList.add("js");
  var $ = function (s, c) { return (c || D).querySelector(s); };
  var $$ = function (s, c) { return [].slice.call((c || D).querySelectorAll(s)); };

  /* header shrink, progress bar, back-to-top */
  var hdr = $("#hdr"), prog = $("#progress"), topBtn = $("#to-top");
  function onScroll() {
    var y = window.pageYOffset, h = root.scrollHeight - window.innerHeight;
    if (prog) prog.style.width = (h > 0 ? y / h * 100 : 0) + "%";
    if (hdr) hdr.classList.toggle("shrink", y > 40);
    if (topBtn) topBtn.classList.toggle("show", y > 500);
  }
  window.addEventListener("scroll", onScroll, { passive: true }); onScroll();
  if (topBtn) topBtn.addEventListener("click", function () { window.scrollTo({ top: 0, behavior: "smooth" }); });

  /* mobile menu + accordion */
  var burger = $("#burger"), mm = $("#mobile-menu"), acc = mm && $(".m-acc", mm);
  function closeMenu() {
    mm.classList.remove("open"); burger.classList.remove("on");
    burger.setAttribute("aria-expanded", "false"); body.classList.remove("lock");
  }
  if (burger && mm) {
    burger.addEventListener("click", function () {
      var open = mm.classList.toggle("open");
      burger.classList.toggle("on", open);
      burger.setAttribute("aria-expanded", open ? "true" : "false");
      body.classList.toggle("lock", open);
    });
    $$("a", mm).forEach(function (a) { a.addEventListener("click", closeMenu); });
    window.addEventListener("resize", function () { if (window.innerWidth >= 1024) closeMenu(); });
    D.addEventListener("keydown", function (e) { if (e.key === "Escape") closeMenu(); });
  }
  if (acc) acc.addEventListener("click", function () {
    var open = acc.classList.toggle("open");
    acc.setAttribute("aria-expanded", open ? "true" : "false");
  });

  /* desktop mega menu: tap support on touch devices */
  var dd = $(".has-drop");
  if (dd) {
    var trigger = $(".nav-link", dd);
    trigger.addEventListener("click", function (e) {
      if (!window.matchMedia("(hover:hover)").matches && !dd.classList.contains("open")) { e.preventDefault(); dd.classList.add("open"); }
    });
    D.addEventListener("click", function (e) { if (!dd.contains(e.target)) dd.classList.remove("open"); });
  }

  /* reveal on scroll */
  var items = $$(".rv");
  if ("IntersectionObserver" in window) {
    var io = new IntersectionObserver(function (es) {
      es.forEach(function (e) { if (e.isIntersecting) { e.target.classList.add("in"); io.unobserve(e.target); } });
    }, { threshold: .12, rootMargin: "0px 0px -40px 0px" });
    items.forEach(function (el) { io.observe(el); });
  } else { items.forEach(function (el) { el.classList.add("in"); }); }

  var yr = $("#yr"); if (yr) yr.textContent = new Date().getFullYear();
})();
