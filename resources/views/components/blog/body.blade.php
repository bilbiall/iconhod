{{-- The article: content blocks (they style themselves) or an older single rich-text body --}}
@props(['post', 'html' => null, 'extra' => ''])
@php($html ??= $post->renderedBody())
@if (! empty($post->content))
    <div class="{{ $extra }}">{!! $html !!}</div>
@else
    <div class="prose prose-lg prose-luxe max-w-none {{ $extra }}">{!! $html !!}</div>
@endif
