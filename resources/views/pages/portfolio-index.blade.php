@extends('layouts.portfolio-layout')

@section('title', 'About Me')

@section('content')
    <div class="container">
        <x-header />

        <x-portfolio.about-me />
        <x-portfolio.skills :skills="$skills"/>
        <x-portfolio.blog/>
        <x-portfolio.estim-b :offers="$offers"/>
        <x-portfolio.appliq-tech :offers="$offers"/>
        <x-portfolio.contact-me />
    </div>
@endsection