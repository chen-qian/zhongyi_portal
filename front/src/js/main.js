 import "../css/main.css";

 // Lucide icons
 import { createIcons, icons } from "lucide";

 document.addEventListener("DOMContentLoaded", () => {
   createIcons({ icons });

   // Mobile nav toggle
   const toggle = document.getElementById("nav-toggle");
   const menu = document.getElementById("nav-menu");
   if (toggle && menu) {
     toggle.addEventListener("click", () => {
       menu.classList.toggle("hidden");
     });
   }

   // Sticky header on scroll
   const header = document.getElementById("site-header");
   if (header) {
     let prevScroll = window.scrollY;
     window.addEventListener("scroll", () => {
       const current = window.scrollY;
       if (current > 100) {
         header.classList.add("shadow-md", "bg-white/95", "backdrop-blur-sm");
       } else {
         header.classList.remove("shadow-md", "bg-white/95", "backdrop-blur-sm");
       }
       prevScroll = current;
     });
   }

   // Smooth scroll for anchor links
   document.querySelectorAll('a[href^="#"]').forEach((anchor) => {
     anchor.addEventListener("click", (e) => {
       const href = anchor.getAttribute("href");
       if (href && href !== "#") {
         e.preventDefault();
         const target = document.querySelector(href);
         if (target) {
           target.scrollIntoView({ behavior: "smooth" });
         }
       }
     });
   });

   // Product image gallery thumbs
   document.querySelectorAll(".product-gallery-thumb").forEach((thumb) => {
     thumb.addEventListener("click", () => {
       const full = document.getElementById("product-main-image");
       if (full) {
         full.src = thumb.getAttribute("data-full") || thumb.src;
       }
       document.querySelectorAll(".product-gallery-thumb").forEach((t) => t.classList.remove("active"));
       thumb.classList.add("active");
     });
   });

   // Contact form validation
   const contactForm = document.getElementById("contact-form");
   if (contactForm) {
     contactForm.addEventListener("submit", (e) => {
       let valid = true;
       contactForm.querySelectorAll("[required]").forEach((field) => {
         const error = field.closest(".form-group")?.querySelector(".form-error");
         if (!field.value.trim()) {
           valid = false;
           field.classList.add("border-red-500");
           if (error) error.classList.remove("hidden");
         } else {
           field.classList.remove("border-red-500");
           if (error) error.classList.add("hidden");
         }
       });
       if (!valid) e.preventDefault();
     });
   }
 });
