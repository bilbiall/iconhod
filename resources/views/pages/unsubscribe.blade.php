@extends('layouts.app')

@section('seo')
    <x-seo title="Newsletter preferences" />
    <meta name="robots" content="noindex">
@endsection

@section('content')
    <section class="grain flex min-h-[80svh] items-center pt-32 pb-20">
        <div class="container-x max-w-xl text-center">
            <x-logo variant="mark" class="mx-auto h-12" />
            @if ($subscriber->status === 'unsubscribed')
                <h1 class="display-md mt-8">You're unsubscribed.</h1>
                <p class="lead mt-4">{{ $subscriber->email }} won't receive our newsletter any more.</p>
                <form method="POST" action="{{ route('newsletter.subscribe') }}" class="mt-8">
                    @csrf
                    <input type="hidden" name="email" value="{{ $subscriber->email }}"><input type="hidden" name="consent" value="1"><input type="hidden" name="source" value="resubscribe">
                    <button class="btn btn-outline">Changed your mind? Resubscribe</button>
                </form>
            @else
                <h1 class="display-md mt-8">Unsubscribe?</h1>
                <p class="lead mt-4">Stop sending the ICONHOD newsletter to {{ $subscriber->email }}.</p>
                <form method="POST" class="mt-8">@csrf<button class="btn btn-gold">Yes, unsubscribe me</button></form>
            @endif
            @if (session('newsletter'))<p class="mt-6 text-gold-text" role="status">{{ session('newsletter') }}</p>@endif
        </div>
    </section>
@endsection
