<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>Laravel</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />

        <!-- Styles / Scripts -->

    </head>
    <body>
        <!-- resources/views/welcome.blade.php -->
@extends('layouts.tentang')

@section('title', 'Welcome Page')

@section('content')
  <div class="welcome-container">
    <h2>Welcome to my first Laravel template!</h2>
    <p>This content lives in the “content” section of the base layout.</p>
  </div>
@endsection

    </body>
</html>
