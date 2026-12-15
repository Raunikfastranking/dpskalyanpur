
<style id="critical-nav-css">
  .hidden { display: none !important; }
  .flex { display: flex; }
  .block { display: block; }
  .items-center { align-items: center; }
  .justify-between { justify-content: space-between; }
  .justify-end { justify-content: flex-end; }
  .flex-col { flex-direction: column; }
  .gap-1 { gap: 0.25rem; }
  .gap-2 { gap: 0.5rem; }
  .gap-4 { gap: 1rem; }
  .text-white { color: #fff; }
  .no-underline { text-decoration: none; }
  .whitespace-nowrap { white-space: nowrap; }
  .overflow-hidden { overflow: hidden; }
  .overflow-x-auto { overflow-x: auto; }
  html, body { overflow-x: hidden; }
  .dps-table-scroll { max-width: 100%; overflow-x: auto; -webkit-overflow-scrolling: touch; }
  .dps-table-scroll > table { min-width: 100%; }
  /* 4 ya kam columns wali table: scroll nahi, screen fit + centered */
  .dps-table-fit { overflow-x: visible; }
  .dps-table-fit > table {
    width: 100% !important;
    max-width: 900px !important;
    min-width: 0 !important;
    height: auto !important;
    margin-left: auto !important;
    margin-right: auto !important;
    table-layout: auto;
    border-collapse: collapse;
  }
  .dps-table-fit th, .dps-table-fit td {
    padding: 10px 12px !important;
    white-space: normal !important;
    word-break: break-word;
    vertical-align: middle;
    text-align: center;
  }
  .dps-cms-content, .dps-cms-section .dps-cms-content { max-width: 100%; }
  .dps-cms-content img, .dps-cms-section img { max-width: 100%; height: auto; }
  .dps-cms-content table { border-collapse: collapse; }
  /* CMS rich-text: editor jaisa formatting (headings, paragraph spacing, lists) frontend pe bhi.
     .dps-cms-content = generic layout path; [class*="2xl:w-[1280px]"] = standard content-page container */
  :is(.dps-cms-content, [class*="2xl:w-[1280px]"]) h1,
  :is(.dps-cms-content, [class*="2xl:w-[1280px]"]) h2,
  :is(.dps-cms-content, [class*="2xl:w-[1280px]"]) h3,
  :is(.dps-cms-content, [class*="2xl:w-[1280px]"]) h4,
  :is(.dps-cms-content, [class*="2xl:w-[1280px]"]) h5,
  :is(.dps-cms-content, [class*="2xl:w-[1280px]"]) h6 {
    font-weight: bold;
    line-height: 1.3;
    margin: 0.8em 0 0.5em;
  }
  :is(.dps-cms-content, [class*="2xl:w-[1280px]"]) h1 { font-size: 2em; }
  :is(.dps-cms-content, [class*="2xl:w-[1280px]"]) h2 { font-size: 1.5em; }
  :is(.dps-cms-content, [class*="2xl:w-[1280px]"]) h3 { font-size: 1.17em; }
  :is(.dps-cms-content, [class*="2xl:w-[1280px]"]) h4 { font-size: 1em; }
  :is(.dps-cms-content, [class*="2xl:w-[1280px]"]) h5 { font-size: 0.83em; }
  :is(.dps-cms-content, [class*="2xl:w-[1280px]"]) h6 { font-size: 0.67em; }
  :is(.dps-cms-content, [class*="2xl:w-[1280px]"]) p { margin: 1em 0; }
  :is(.dps-cms-content, [class*="2xl:w-[1280px]"]) p:empty { min-height: 1em; }
  :is(.dps-cms-content, [class*="2xl:w-[1280px]"]) ul { list-style: disc outside; padding-left: 1.5em; margin: 1em 0; }
  :is(.dps-cms-content, [class*="2xl:w-[1280px]"]) ol { list-style: decimal outside; padding-left: 1.5em; margin: 1em 0; }
  :is(.dps-cms-content, [class*="2xl:w-[1280px]"]) ul ul,
  :is(.dps-cms-content, [class*="2xl:w-[1280px]"]) ol ul { list-style-type: circle; }
  :is(.dps-cms-content, [class*="2xl:w-[1280px]"]) li { margin: 0.25em 0; }
  :is(.dps-cms-content, [class*="2xl:w-[1280px]"]) blockquote { margin: 1em 2em; }
  :is(.dps-cms-content, [class*="2xl:w-[1280px]"]) strong,
  :is(.dps-cms-content, [class*="2xl:w-[1280px]"]) b { font-weight: bold; }
  :is(.dps-cms-content, [class*="2xl:w-[1280px]"]) em,
  :is(.dps-cms-content, [class*="2xl:w-[1280px]"]) i { font-style: italic; }
  :is(.dps-cms-content, [class*="2xl:w-[1280px]"]) u,
  :is(.dps-cms-content, [class*="2xl:w-[1280px]"]) ins { text-decoration: underline; }
  :is(.dps-cms-content, [class*="2xl:w-[1280px]"]) s,
  :is(.dps-cms-content, [class*="2xl:w-[1280px]"]) strike,
  :is(.dps-cms-content, [class*="2xl:w-[1280px]"]) del { text-decoration: line-through; }
  :is(.dps-cms-content, [class*="2xl:w-[1280px]"]) sub { vertical-align: sub; font-size: smaller; }
  :is(.dps-cms-content, [class*="2xl:w-[1280px]"]) sup { vertical-align: super; font-size: smaller; }
  :is(.dps-cms-content, [class*="2xl:w-[1280px]"]) a { color: #053B7A; text-decoration: underline; }
  @media (max-width: 767px) {
    main h1, main h2, main h3, main h4, main h5, main h6 { font-size: 28px !important; line-height: 1.25 !important; }
    .dps-cms-content h1, .dps-cms-content h2, .dps-cms-content h3,
    .dps-cms-content h4, .dps-cms-content h5, .dps-cms-content h6,
    .dps-cms-section .dps-cms-content h1, .dps-cms-section .dps-cms-content h2,
    .dps-cms-section .dps-cms-content h3, .dps-cms-section .dps-cms-content h4,
    .dps-cms-section .dps-cms-content h5, .dps-cms-section .dps-cms-content h6 {
      font-size: unset !important;
      line-height: unset !important;
    }
    .dps-cms-content [style*="font-size"],
    .dps-cms-section .dps-cms-content [style*="font-size"] {
      font-size: revert !important;
      line-height: revert !important;
    }
    main img, .main img { max-width: 100%; height: auto; }
    main blockquote, .main blockquote { margin-left: 0 !important; margin-right: 0 !important; }
    .dps-table-fit > table { font-size: 14px; table-layout: fixed; }
    .dps-table-fit > table col { width: auto !important; }
    .dps-table-fit th, .dps-table-fit td { padding: 8px 10px !important; width: auto !important; min-width: 0 !important; }
    .dps-table-fit td img, .dps-table-fit th img { max-width: 100%; height: auto; }
    /* nested Excel-export tables inside cells: cell width pe fit karo */
    .dps-table-fit table table, .dps-table-scroll table table { width: 100% !important; max-width: 100% !important; min-width: 0 !important; table-layout: fixed !important; }
    .dps-table-fit table table col, .dps-table-scroll table table col { width: auto !important; }
    .dps-table-fit table table th, .dps-table-fit table table td,
    .dps-table-scroll table table th, .dps-table-scroll table table td { width: auto !important; min-width: 0 !important; padding: 2px 4px !important; }
  }
  .list-none { list-style: none; margin: 0; padding: 0; }
  #esuccessPopup.hidden,
  #popupForm.hidden { display: none !important; }
  @media (min-width: 640px) {
    .sm\:block { display: block !important; }
    .sm\:hidden { display: none !important; }
  }
  @media (min-width: 1024px) {
    .lg\:flex { display: flex !important; }
    .lg\:hidden { display: none !important; }
  }
  .nav-menu-checkbox,
  .mobile-nav-backdrop,
  .NavMenuLogo,
  .bartoggle { display: none; }
  header nav { display: flex; align-items: center; justify-content: space-between; }
  header nav .logo ul,
  header nav .logo + div > ul { list-style: none; margin: 0; padding: 0; }
  .NavMenu { list-style: none; margin: 0; padding: 0; display: flex; justify-content: flex-end; }
  .NavMenu > li { display: inline-block; }
  .NavMenu ul.dps-submenu { display: none; list-style: none; margin: 0; padding: 0; }
  .NavMenu ul.dps-submenu.is-open { display: flex; flex-direction: column; }
  @media (min-width: 1101px) {
    .mobile-nav-panel { display: contents; }
    .NavMenu ul.dps-submenu {
      display: flex;
      flex-direction: column;
      position: absolute;
      visibility: hidden;
      opacity: 0;
    }
  }
  @media (max-width: 1100px) {
    .bartoggle { display: flex; align-items: center; justify-content: center; cursor: pointer; }
    .mobile-nav-panel {
      position: fixed;
      left: 0;
      top: 0;
      width: min(500px, 100%);
      height: 100vh;
      height: 100dvh;
      transform: translateX(-100%);
      overflow: hidden;
      z-index: 10001;
      background: #003618;
    }
    .NavMenuLogo { display: flex; }
    .NavMenu {
      flex-direction: column;
      justify-content: flex-start;
      overflow-y: auto;
    }
    .NavMenu > li { display: block; width: 100%; }
  }
  /* Breadcrumb: wrap items on small screens instead of overflowing off-screen */
  [aria-label="Breadcrumb"] ol { flex-wrap: wrap; row-gap: 0.35rem; }
  [aria-label="Breadcrumb"] ol li { min-width: 0; }
</style>
<link rel="stylesheet" href="assets/css/styles.css">
<link rel="stylesheet" href="assets/css/responsive.css">
<script src="assets/js/tailwind.js"></script>

<!-- Google Tag Manager -->
<script>
(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
})(window,document,'script','dataLayer','GTM-PGPM9GFR');
</script>
<!-- End Google Tag Manager -->

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">

<meta name="robots" content="index, follow">
<link rel="icon" type="image/x-icon" href="./assets/images/favicon.png">
<meta name="google-site-verification" content="yGCiC56RhsxH4SnoIb0iCkIDJlw7U_4tGQSC7HOy5fc">

<link rel="preconnect" href="https://dps.allenhouseschools.com" crossorigin>
<link rel="preconnect" href="https://myschool-assets.s3.ap-south-1.amazonaws.com" crossorigin>
<link rel="preconnect" href="https://cdnjs.cloudflare.com" crossorigin>



<?php
require_once __DIR__ . '/seo.php';
dps_render_og_meta_tags();
?>



<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "WebSite",
  "@id": "https://dpskalyanpur.com/#website",
  "url": "https://dpskalyanpur.com/",
  "name": "Delhi Public School Kalyanpur",
  "alternateName": "DPS Kalyanpur",
  "potentialAction": {
    "@type": "SearchAction",
    "target": "https://dpskalyanpur.com/?s={search_term_string}",
    "query-input": "required name=search_term_string"
  }
}
</script>
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "School",
  "@id": "https://dpskalyanpur.com/#school",
  "name": "Delhi Public School Kalyanpur",
  "alternateName": "DPS Kalyanpur",
  "url": "https://dpskalyanpur.com/",
  "logo": "https://myschool-assets.s3.ap-south-1.amazonaws.com/uploads/AONKJFjio6pQUZ1wq39Fg5T483Hp1HBsRNqOkvDI.png",
  "image": "https://lh3.googleusercontent.com/p/AF1QipOkyAFhO7fmdaxcYX8ImOqe8JFrqOyycsxE-Zfm=w408-h282-k-no",
  "telephone": "+91-9580362555",
  "address": {
    "@type": "PostalAddress",
    "streetAddress": "Kalyanpur",
    "addressLocality": "Kanpur",
    "addressRegion": "Uttar Pradesh",
    "postalCode": "208017",
    "addressCountry": "IN"
  },
  "geo": {
    "@type": "GeoCoordinates",
    "latitude": "26.5252293",
    "longitude": "80.2565279"
  },
  "openingHoursSpecification": {
    "@type": "OpeningHoursSpecification",
    "dayOfWeek": [
      "Monday",
      "Tuesday",
      "Wednesday",
      "Thursday",
      "Friday",
      "Saturday"
    ],
    "opens": "08:00",
    "closes": "15:00"
  },
  "sameAs": [
    "https://www.facebook.com/dpskalyanpur1996/",
    "https://www.instagram.com/dps_kalyanpur_kanpur/",
    "https://www.youtube.com/@DPSKALYANPUR786",
    "https://www.linkedin.com/school/dps-kalyanpur/"
  ]
}
</script>
