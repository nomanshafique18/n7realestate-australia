@extends('layouts.app')

@section('title', 'N7 Real Estate Australia — Find Your Piece Of Paradise')

@section('content')
    @include('front.partials.hero')
    @include('front.partials.property-search')
    @include('front.partials.who-we-are')
    @include('front.partials.mission-vision')
    @include('front.partials.stats')
    @include('front.partials.newsletter')
    @include('front.partials.featured-properties')
    @include('front.partials.explore-locations')
    @include('front.partials.testimonials')
    @include('front.partials.blogs')
@endsection
