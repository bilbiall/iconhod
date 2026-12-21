@extends('layouts.app')

@section('seo')
    <x-seo title="Privacy Policy" description="How ICONHOD collects, uses and protects the personal information you share with us." />
@endsection

@section('content')
    <x-page-hero eyebrow="Legal" title="Privacy <em class='display-italic text-gold'>policy.</em>" :breadcrumbs="['Privacy policy' => null]" />
    <section class="py-20 md:py-28">
        {{-- [EDIT] Have this reviewed against the Kenya Data Protection Act, 2019. Editable in the admin later. --}}
        <div class="container-x prose prose-lg prose-luxe max-w-3xl">
            <p>This policy explains what personal information ICONHOD (Iconic House of Designs) collects through this website, why we collect it and how we look after it.</p>
            <h2>What we collect</h2>
            <p>When you request a quote we collect the details you give us: your name, phone number, email address (optional), project location, budget range, timeline, project description and any photos you upload. When you click a WhatsApp button we record which page and button you used, the type of device and an anonymised (hashed) version of your IP address.</p>
            <h2>How we use it</h2>
            <ul><li>To reply to your enquiry and prepare a quotation.</li><li>To arrange site visits and follow up on your project.</li><li>To understand which pages and services people are interested in, so we can improve the site.</li></ul>
            <p>We do not sell your information or share it with third parties for marketing.</p>
            <h2>How long we keep it</h2>
            <p>We keep enquiry records for as long as needed to serve you and meet our legal obligations, then delete them.</p>
            <h2>Your rights</h2>
            <p>Under the Kenya Data Protection Act, 2019 you can ask to see, correct or delete the personal information we hold about you. Contact us at <a href="mailto:{{ setting('contact.email') }}">{{ setting('contact.email') }}</a>.</p>
            <h2>Contact</h2>
            <p>{{ setting('general.legal_name') }}, {{ setting('contact.address') }}. Phone {{ setting('contact.phone') }}.</p>
        </div>
    </section>
@endsection
