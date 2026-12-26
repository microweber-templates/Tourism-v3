<?php

/*

type: layout
content_type: static
name: Home
position: 1
description: Home

*/

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    {!! meta_tags_head() !!}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Jost:wght@300;400;500;600;700&display=swap">
    <link rel="stylesheet" href="{{ asset('packages/microweber-css-framework-bootstrap/css/mw-framework.css') }}" type="text/css">
    <link rel="stylesheet" href="{{ template_asset('design-styles/design-vars.css') }}">
    <link rel="stylesheet" href="{{ template_asset('css/tourism.css') }}?v=tour1">
    <link rel="stylesheet" href="/vendor/microweber-packages/frontend-assets-libs/mw-icons-mind/line/style.css">
    <link rel="stylesheet" href="/vendor/microweber-packages/frontend-assets-libs/mdi/css/materialdesignicons.min.css">
</head>
<body class="Tourism">

    <header class="tourism-header">
        <div class="main">
            <div class="position-relative mw-header-sticky-nav">
                <div class="navigation-holder edit" rel="global" field="header-nav">
                    <module type="layouts" template="menus/skin-1" template-filter="menus" id="header-layout"/>
                </div>
            </div>
        </div>
    </header>

    <main class="tourism-main">
        <div class="edit main-content" data-layout-container rel="content" field="content">
            <module type="layouts" template="header/skin-1"/>
            <module type="layouts" template="features/skin-2"/>
            <module type="layouts" template="videos/skin-1"/>
            <module type="layouts" template="gallery/skin-3"/>
            <module type="layouts" template="content/skin-2"/>
            <module type="layouts" template="blog/skin-1"/>
            <module type="layouts" template="testimonials/skin-3"/>
        </div>
    </main>

    <footer class="tourism-footer edit" rel="global" field="footer">
        <module type="layouts" template="footers/skin-19" id="footer-layout" template-filter="footers"/>
    </footer>

    <button id="to-top" class="btn btn-primary btn-square" type="button" aria-label="Back to top">
        <i class="mdi mdi-arrow-up mdi-18px lh-1 m-0"></i>
    </button>

    <script>
        (function () {
            var toTop = document.getElementById('to-top');
            if (!toTop) { return; }
            function onScroll() {
                toTop.style.display = (window.pageYOffset > 300) ? 'flex' : 'none';
            }
            toTop.addEventListener('click', function () {
                window.scrollTo({ top: 0, behavior: 'smooth' });
            });
            window.addEventListener('scroll', onScroll);
            onScroll();
        })();
    </script>

</body>
</html>
