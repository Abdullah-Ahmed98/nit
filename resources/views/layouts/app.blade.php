<!DOCTYPE html>
<html lang="en-US">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width" />
    <title>@yield('title')</title>
    <meta name="description" content="@yield('meta_description')" />
    <meta property="og:title" content="@yield('og_title')" />
    <meta property="og:description" content="@yield('og_description')" />
    @if(trim($__env->yieldContent('og_image')))
    <meta property="og:image" content="{{ url(ltrim(trim($__env->yieldContent('og_image')), '/')) }}" />
    @endif
    <link rel="canonical" href="@yield('canonical')" />
    <link rel="stylesheet" href="{{ asset('css/fonts.css') }}" />
    <style>
        /* SSR reveal fallback: the Framer export bakes opacity:0 /
           opacity:0.001 into every reveal wrapper and /js/app.js animates them
           visible. If that script is blocked, fails or is disabled, these
           rules force the content back to fully visible so the case studies,
           skills, experiences and FAQ sections are never blank. The runtime
           adds the `fx-js` class to <html> the moment it starts, which turns
           this fallback off and hands control back to the scroll-reveals. */
        html:not(.fx-js) [style*="opacity:0;"],
        html:not(.fx-js) [style*="opacity:0.001;"],
        html:not(.fx-js) [style$="opacity:0"],
        html:not(.fx-js) [style$="opacity:0.001"] {
            opacity: 1 !important;
            transform: none !important;
        }
    </style>
    <script>
        /* Set the runtime-enabled marker synchronously so the no-JS fallback
           above never flashes content before /js/app.js takes over. With
           JavaScript unavailable this tiny script never runs and every
           section stays visible. */
        document.documentElement.classList.add('fx-js');
    </script>
    @yield('styles')
</head>
<body>
    @yield('content')
    <script src="{{ asset('js/app.js') }}" defer></script>
</body>
</html>