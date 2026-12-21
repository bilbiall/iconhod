@extends('layouts.app')

@section('content')
    <x-sections.hero />
    <x-sections.marquee :services="$services" />
    <x-sections.intro />
    <x-sections.services-showcase :services="$services" />
    <x-sections.featured-projects :projects="$featuredProjects" />
    <x-sections.process />
    <x-sections.before-after-feature :project="$beforeAfter" />
    <x-sections.why />
    <x-sections.videos :videos="$videos" />
    <x-sections.testimonials :testimonials="$testimonials" />
    <x-sections.blog :posts="$posts" />
    <x-sections.social-grid :images="$socialImages" />
    <x-sections.cta />
@endsection
