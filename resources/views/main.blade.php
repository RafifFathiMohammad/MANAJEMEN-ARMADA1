
        <!-- resources/views/welcome.blade.php -->
@extends('layouts.sidebar')

@section('title', 'Data Perusahaan')

@section('content')
<header class="page-header">

</header>

      <div class="news-cards2">
    <div class="news-card2">
      <img src="{{ asset('icon/truck.png') }}" alt="truck">
      <div class="news-content">
        <p>Distribusi M</p>
        <br>
        <p>Distribusi M - 1</p>
        <br>
        <p>Growth</p>

      </div>
    </div>

    <div class="news-card2">
      <img src="{{ asset('icon/sepeda.png') }}" alt="sepeda">
      <div class="news-content">
        <p>CUB</p>  
        <br>
        <p>AT</p>
        <br>   
        <p>SPORT</p>
      </div>
    </div>

    <div class="news-card2">
      <img src="{{ asset('icon/detect.png') }}" alt="detect">
      <div class="news-content">
        <p>Detect</p>

      </div>
    </div>

  </div>
@endsection

    </body>
</html>
