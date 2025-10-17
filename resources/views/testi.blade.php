@extends('layouts.app')
@section('title', 'Testimoni')

@section('content')
<section id="testi" class="reveal">
  <h2>Testimoni</h2>
  <div class="testi-container">
    @foreach($testimonis as $t)
      <div class="testi-card">“{{ $t['text'] }}” – {{ $t['name'] }}</div>
    @endforeach
  </div>
</section>
@endsection
