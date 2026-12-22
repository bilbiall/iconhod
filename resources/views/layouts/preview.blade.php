{{-- Bare page for the editor's live preview: the site's styles, no scripts, header, footer or tracking --}}
<!DOCTYPE html>
<html lang="en-KE" data-theme="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @vite('resources/css/app.css')
    <style>
        /* No site header here, so no room is kept for it */
        article > header:first-child { padding-top: 4rem !important; }
        article > div:first-child:empty { display: none; }
        a, button, input { pointer-events: none; }
    </style>
</head>
<body class="min-h-screen overflow-x-clip">
    <main id="main">@yield('content')</main>
</body>
</html>
