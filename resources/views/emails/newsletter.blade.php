@php
    $dark = ($theme ?? 'signature') === 'noir';
    $c = ['text' => $dark ? '#f3eee6' : '#121418', 'muted' => $dark ? '#bdb4a6' : '#5b5348', 'gold' => $dark ? '#c8a15a' : '#a8823d', 'line' => $dark ? '#2c2a26' : '#e3d9c6', 'soft' => $dark ? '#1d2026' : '#f2eee6'];
    $serif = "'Bodoni Moda', Didot, 'Bodoni 72', Georgia, 'Times New Roman', serif";
    $sans = "Manrope, 'Segoe UI', Helvetica, Arial, sans-serif";
    ob_start();
@endphp
@foreach ($blocks as $block)
    @includeIf('emails.blocks.'.$block['type'], ['d' => $block['data'] ?? [], 'c' => $c, 'serif' => $serif, 'sans' => $sans])
@endforeach
@php($body = ob_get_clean())
@include('emails.layout', ['body' => $body, 'theme' => $theme ?? 'signature', 'preheader' => $preheader ?? null, 'subject' => $subject ?? null, 'unsubscribeUrl' => $unsubscribeUrl ?? null, 'pixelUrl' => $pixelUrl ?? null])
