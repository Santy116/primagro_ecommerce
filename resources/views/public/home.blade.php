@extends('layouts.public.app')

@section('title', 'PT Primer Agro Lestari')

@section('content')
    <x-public.home.hero-section :company-profile="$companyProfile" />

    <x-public.home.product-section :products="$products" />

    <x-public.home.about-section :company-profile="$companyProfile" />

    <x-public.home.why-choose-section />

    <x-public.home.gallery-section :galleries="$galleries" />

    <x-public.home.article-section :articles="$articles" />

    <x-public.home.testimonial-section />

    <x-public.home.faq-section />

    <x-public.home.cta-section />
@endsection