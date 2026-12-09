@extends('frontend.layouts.app')

@section('title', $course['name'])

@section('content')



    @include('frontend.pages.industry.intro')
    @include('frontend.pages.common-section.work-process')

    {{-- FAQ SECTION --}}
    @include('frontend.pages.industry.faqs')

    {{--  Reviews --}}
    @include('frontend.pages.common-section.reviews')
    {{--  FINAL CTA --}}
    @include('frontend.pages.common-section.cta')
    @include('frontend.pages.common-section.patner')

@endsection
