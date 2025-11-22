@extends('layouts.blog-layout')

@section('title', 'My Blog')

@section('content')
    <div class="blog-container">
        {{-- <x-header /> --}}

        <div class="container">
        </div>

        <button id="addButton">Dodaj</button>

        <div id="sizeDialog" class="dialog">
            <h2>Wybierz rozmiar elementu</h2>
            <label for="width">Szerokość (w liczbie kolumn):</label>
            <input type="number" id="width" min="1" max="10" value="1">
            
            <label for="height">Wysokość (w liczbie wierszy):</label>
            <input type="number" id="height" min="1" value="1">
            
            <button id="confirmButton">Dodaj element</button>
          </div>
    </div>
@endsection