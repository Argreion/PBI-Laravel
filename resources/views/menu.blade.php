@extends('layouts.app')
@section('title', 'Menu')

@section('content')
<section id="menu" class="reveal">
  <h2>Menu</h2>
  <div class="menu-grid">
    @foreach($menus as $m)
    <div class="menu-card">
      <img src="{{ $m['image'] }}" alt="{{ $m['name'] }}">
      <h3>{{ $m['name'] }}</h3>
      <p>{{ $m['desc'] }}</p>
    </div>
    @endforeach
  </div>
</section>
@endsection
