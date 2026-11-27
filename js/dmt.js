/* Domestic Money Transfer page — light behaviour (plain JavaScript) */
(function () {
  "use strict";
  if (window.__dmtInit) return; /* guard: never initialise twice */
  window.__dmtInit = true;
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

  /* mobile menu + accordion
     Works even if another script (e.g. main.js) also handles the same buttons, in either load order:
     the state BEFORE the click is read in the capture phase (before any other handler runs),
     and the final state is applied once all handlers have finished. */
  var burger = $("#burger"), mm = $("#mobile-menu"), acc = mm && $(".m-acc", mm);
  function setMenu(open) {
    mm.classList.toggle("open", open);
    burger.classList.toggle("on", open);
    burger.setAttribute("aria-expanded", open ? "true" : "false");
    body.classList.toggle("lock", open);
  }
  function setAcc(open) {
    acc.classList.toggle("open", open);
    acc.setAttribute("aria-expanded", open ? "true" : "false");
  }
  if (burger && mm) {
    D.addEventListener("click", function (e) {
      var t = e.target;
      if (burger.contains(t)) {
        var next = !mm.classList.contains("open");
        setTimeout(function () { setMenu(next); }, 0);
      } else if (acc && acc.contains(t)) {
        var nextAcc = !acc.classList.contains("open");
        setTimeout(function () { setAcc(nextAcc); }, 0);
      } else if (mm.classList.contains("open") && !mm.contains(t)) {
        setTimeout(function () { setMenu(false); }, 0);
      } else if (mm.contains(t) && t.closest && t.closest("a")) {
        setTimeout(function () { setMenu(false); }, 0);
      }
    }, true);
    window.addEventListener("resize", function () { if (window.innerWidth >= 1024) setMenu(false); });
    D.addEventListener("keydown", function (e) { if (e.key === "Escape") setMenu(false); });
  }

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
