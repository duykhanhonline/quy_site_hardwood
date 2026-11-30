<!doctype html>
<html lang="en-CA">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="description" content="Kenny Stairs & Railings Inc. builds custom stairs and installs glass, metal and wood railings, and refinishes existing stairs in North York and the Greater Toronto Area.">
<meta name="theme-color" content="#151613">
<title>Custom Stairs, Railings & Refinishing in the GTA | Kenny Stairs & Railings</title>
<link rel="icon" href="{{ asset('kenny-website/assets/mark.svg') }}" type="image/svg+xml">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;500;600;700&family=Instrument+Serif:ital@0;1&display=swap" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('kenny-website/style.css') }}">
<script src="{{ asset('kenny-website/site.js') }}" defer></script>
</head>
<body>
<header class="header" id="top">
  <div class="wrap nav">
    <a class="brand" href="#top"><img src="{{ asset('kenny-website/assets/mark.svg') }}" alt="" width="38" height="38"><span>KENNY<small>STAIRS &amp; RAILINGS INC.</small></span></a>
    <nav aria-label="Main navigation"><a href="#services">Services</a><a href="#projects">Projects</a><a href="#about">About</a></nav>
    <a class="button outline" href="#quote">Request a quote <span aria-hidden="true">→</span></a>
  </div>
</header>
<main>
  <section class="hero">
    <div class="wrap hero-grid">
      <div class="intro">
        <p class="eyebrow"><span></span> NORTH YORK &amp; THE GTA</p>
        <h1>Custom stairs.<br><em>Made for your home.</em></h1>
        <p class="lede">Floating stairs, custom railings and stair refinishing for homeowners, builders and contractors across the GTA.</p>
        <div class="actions"><a class="button gold" href="#quote">Request a quote <span aria-hidden="true">→</span></a><a class="text-link" href="#projects">Explore our work <span aria-hidden="true">↓</span></a></div>
      </div>
      <figure class="hero-photo"><img src="{{ asset('kenny-website/assets/floating.webp') }}" alt="Floating wood stairs with glass railings and warm lighting" width="1080" height="1164" fetchpriority="high"><figcaption>Floating wood stairs <span>·</span> Glass railings</figcaption></figure>
    </div>
  </section>
  <section class="light section" id="services">
    <div class="wrap">
      <p class="eyebrow">SERVICES</p>
      <div class="heading"><h2>From the first step<br><em>to the final finish.</em></h2><p>Planning a new staircase or updating the one you have? Choose a style and finish that fit the rest of your home.</p></div>
      <div class="services">
        <article><h3>Custom stairs</h3><p>Floating mono-beam, open-riser and traditional wood stairs for new builds and renovations.</p><a href="#quote" data-service="Custom stairs">Ask about custom stairs <span aria-hidden="true">→</span></a></article>
        <article><h3>Custom railings</h3><p>Frameless glass, black metal spindles and wood handrails for stairs, landings and balconies.</p><a href="#quote" data-service="Custom railings">Ask about railings <span aria-hidden="true">→</span></a></article>
        <article><h3>Stair refinishing</h3><p>Sand and re-stain existing wood stairs, match the stain to your flooring, or update the spindles and posts.</p><a href="#quote" data-service="Stair refinishing">Ask about refinishing <span aria-hidden="true">→</span></a></article>
      </div>
    </div>
  </section>
  <section class="section projects" id="projects">
    <div class="wrap">
      <p class="eyebrow">PROJECTS</p>
      <div class="heading"><h2>See the details <em>up close.</em></h2><p>Explore wood finishes, glass panels and metal spindle styles from our staircase portfolio.</p></div>
      <div class="filters" aria-label="Filter projects"><button type="button" aria-pressed="true" data-filter="all">All projects</button><button type="button" aria-pressed="false" data-filter="stairs">Floating stairs</button><button type="button" aria-pressed="false" data-filter="railings">Railings</button></div>
      <div class="gallery">
        <button type="button" class="project" data-category="stairs"><img src="{{ asset('kenny-website/assets/led.webp') }}" alt="Floating oak-toned staircase with warm under-tread lighting" width="1080" height="1164" loading="lazy"><span>Floating stairs with LED lighting <b aria-hidden="true">→</b></span></button>
        <button type="button" class="project" data-category="railings"><img src="{{ asset('kenny-website/assets/glass.webp') }}" alt="Clear glass stair guard with a wood handrail" width="1080" height="1164" loading="lazy"><span>Glass railings with wood handrail <b aria-hidden="true">→</b></span></button>
        <button type="button" class="project" data-category="railings"><img src="{{ asset('kenny-website/assets/metal.webp') }}" alt="Wood steps and handrail with slim black metal spindles" width="1080" height="1205" loading="lazy"><span>Wood stairs with black metal spindles <b aria-hidden="true">→</b></span></button>
      </div>
    </div>
  </section>
  <section class="light section" id="about">
    <div class="wrap about">
      <img src="{{ asset('kenny-website/assets/wood-metal.webp') }}" loading="lazy" width="1060" height="1080" alt="Wood stair and landing railings with black metal spindles">
      <div><p class="eyebrow">OUR SHOP</p><h2>Built around<br><em>your space.</em></h2><p>We fabricate custom handrails in our own shop and help you choose details that work with your staircase, from the railing layout to a stain that ties in with your floors.</p><p>Based in North York, we work with homeowners, builders and contractors throughout the Greater Toronto Area.</p><a class="text-link" href="#quote">Tell us about your project <span aria-hidden="true">→</span></a></div>
    </div>
  </section>
  <section class="section contact" id="quote">
    <div class="wrap contact-grid">
      <div><p class="eyebrow">REQUEST A QUOTE</p><h2>Let’s talk about<br><em>your staircase.</em></h2><p>Tell us your city and what you’d like to build or update. If you have photos or plans, attach them in your text conversation.</p><a class="phone" href="tel:+16478289899">647-828-9899</a></div>
      <form id="quote-form">
        <label for="service">Project type</label>
        <select name="service" id="service"><option value="">Choose a service</option><option>Custom stairs</option><option>Custom railings</option><option>Stair refinishing</option><option>Other</option></select>
        <label for="city">Project city</label>
        <input id="city" name="city" placeholder="e.g. North York" maxlength="80">
        <label for="details">Project details</label>
        <textarea id="details" name="details" rows="3" maxlength="600" placeholder="Tell us what you have in mind"></textarea>
        <button type="submit" class="button gold">Open text message <span aria-hidden="true">→</span></button>
        <p class="form-note">Opens a draft in your messaging app on supported devices. You send the message from there.</p>
      </form>
    </div>
  </section>
</main>
<footer><div class="wrap footer"><a class="brand" href="#top"><img src="{{ asset('kenny-website/assets/mark.svg') }}" alt="" width="34" height="34"><span>KENNY<small>STAIRS &amp; RAILINGS INC.</small></span></a><p>North York · Greater Toronto Area</p><a href="tel:+16478289899">647-828-9899</a></div></footer>
<dialog id="project-view" aria-labelledby="project-title">
  <form method="dialog"><button type="submit" aria-label="Close project photo">×</button></form>
  <img alt=""><h2 id="project-title"></h2>
</dialog>
</body>
</html>
