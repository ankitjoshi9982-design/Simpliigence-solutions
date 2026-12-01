/* Simpliigence Solutions — progressive enhancement only. Site works fully without JS. */
(function () {
  "use strict";
  var doc = document.documentElement;

  /* Sticky header state */
  var header = document.querySelector(".site-header");
  var onScroll = function () { header && header.classList.toggle("is-scrolled", window.scrollY > 8); };
  onScroll();
  window.addEventListener("scroll", onScroll, { passive: true });

  /* Mobile navigation */
  var toggle = document.querySelector(".nav__toggle");
  var links = document.getElementById("nav-links");
  if (toggle && links) {
    var setOpen = function (open) {
      toggle.setAttribute("aria-expanded", String(open));
      toggle.setAttribute("aria-label", open ? "Close menu" : "Open menu");
      links.classList.toggle("is-open", open);
    };
    toggle.addEventListener("click", function () { setOpen(toggle.getAttribute("aria-expanded") !== "true"); });
    document.addEventListener("keydown", function (e) { if (e.key === "Escape") setOpen(false); });
    links.addEventListener("click", function (e) { if (e.target.closest("a")) setOpen(false); });
    window.matchMedia("(min-width: 861px)").addEventListener("change", function (m) { if (m.matches) setOpen(false); });
  }

  /* Reveal on scroll */
  var items = document.querySelectorAll(".reveal");
  if ("IntersectionObserver" in window && items.length) {
    var io = new IntersectionObserver(function (entries) {
      entries.forEach(function (en) {
        if (en.isIntersecting) { en.target.classList.add("is-in"); io.unobserve(en.target); }
      });
    }, { rootMargin: "0px 0px -8% 0px", threshold: 0.08 });
    items.forEach(function (el) { io.observe(el); });
  } else {
    items.forEach(function (el) { el.classList.add("is-in"); });
  }

  /* Card spotlight follows pointer (fine pointers only) */
  if (window.matchMedia("(hover: hover) and (pointer: fine)").matches) {
    document.querySelectorAll(".card").forEach(function (card) {
      card.addEventListener("pointermove", function (e) {
        var r = card.getBoundingClientRect();
        card.style.setProperty("--mx", (e.clientX - r.left) + "px");
        card.style.setProperty("--my", (e.clientY - r.top) + "px");
      });
    });
  }

  /* Contact form: validate, then open the visitor's email client with the details filled in.
     Swap this for a form endpoint (e.g. your CRM or a form service) when one is ready. */
  var form = document.getElementById("contact-form");
  if (form) {
    var emailRe = /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/;
    var check = function (field) {
      var input = field.querySelector(".input");
      if (!input) return true;
      var v = input.value.trim();
      var ok = !input.required || v.length > 0;
      if (ok && input.type === "email" && v) ok = emailRe.test(v);
      if (ok && input.type === "tel" && v) ok = /^[+()\-\s\d]{7,20}$/.test(v);
      field.classList.toggle("is-invalid", !ok);
      input.setAttribute("aria-invalid", String(!ok));
      return ok;
    };
    form.querySelectorAll(".field").forEach(function (f) {
      var input = f.querySelector(".input");
      if (input) input.addEventListener("blur", function () { if (input.value) check(f); });
      if (input) input.addEventListener("input", function () { if (f.classList.contains("is-invalid")) check(f); });
    });
    form.addEventListener("submit", function (e) {
      e.preventDefault();
      var fields = form.querySelectorAll(".field");
      var firstBad = null;
      fields.forEach(function (f) { if (!check(f) && !firstBad) firstBad = f; });
      if (firstBad) { firstBad.querySelector(".input").focus(); return; }
      var d = new FormData(form);
      var g = function (k) { return (d.get(k) || "").toString().trim(); };
      var subject = "Website enquiry: " + g("topic") + " — " + g("name") + (g("company") ? " (" + g("company") + ")" : "");
      var body = [
        "Name: " + g("name"),
        "Company: " + (g("company") || "-"),
        "Work email: " + g("email"),
        "Phone: " + (g("phone") || "-"),
        "Topic: " + g("topic"),
        "",
        g("message")
      ].join("\n");
      window.location.href = "mailto:" + form.getAttribute("data-to") +
        "?subject=" + encodeURIComponent(subject) + "&body=" + encodeURIComponent(body);
    });
  }

  doc.classList.add("js-ready");
})();
