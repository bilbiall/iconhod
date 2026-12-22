{{-- Share buttons; $vertical stacks them (sidebar) --}}
@props(['post', 'vertical' => true])
<div @class(['flex items-center gap-2', 'lg:flex-col lg:items-start' => $vertical]) x-data="{ copied: false }">
    <p @class(['eyebrow mr-2', 'lg:mr-0 lg:mb-3' => $vertical])>Share</p>
    @php($shareUrl = urlencode(route('blog.show', $post->slug)))
    <a href="https://wa.me/?text={{ urlencode($post->title.' ') }}{{ $shareUrl }}" target="_blank" rel="noopener nofollow" class="grid size-10 place-items-center rounded-full border border-line text-muted hover:border-gold hover:text-gold" aria-label="Share on WhatsApp"><x-icon name="whatsapp" size="17" /></a>
    <a href="https://www.facebook.com/sharer/sharer.php?u={{ $shareUrl }}" target="_blank" rel="noopener nofollow" class="grid size-10 place-items-center rounded-full border border-line text-muted hover:border-gold hover:text-gold" aria-label="Share on Facebook"><x-icon name="facebook" size="17" /></a>
    <a href="https://www.linkedin.com/sharing/share-offsite/?url={{ $shareUrl }}" target="_blank" rel="noopener nofollow" class="grid size-10 place-items-center rounded-full border border-line text-muted hover:border-gold hover:text-gold" aria-label="Share on LinkedIn"><x-icon name="linkedin" size="16" /></a>
    <button type="button" @click="navigator.clipboard.writeText(location.href); copied = true; setTimeout(() => copied = false, 2000)" class="grid size-10 place-items-center rounded-full border border-line text-muted hover:border-gold hover:text-gold" :aria-label="copied ? 'Link copied' : 'Copy link'"><x-icon name="link" size="17" /></button>
    <span x-show="copied" x-cloak class="text-xs text-gold-text" role="status">Copied</span>
</div>
