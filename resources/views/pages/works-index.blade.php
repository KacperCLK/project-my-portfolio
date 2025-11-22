@extends('layouts.works-layout')

@section('title', 'My Works')

@section('content')
    <x-header />
    <div class="container">
        @foreach ($works as $work)
            <x-works.work :work="$work" />
        @endforeach
    </div>
@endsection