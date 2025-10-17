@extends('layouts.app')
@section('title', 'Beranda')

@section('content')
<section class="hero reveal">
  <h1>Nasi Goreng Cak Zhafir</h1>
  <p>Terenak, terbanyak porsinya, dan bikin ketagihan!</p>
  <a href="{{ route('menu') }}" class="btn">Lihat Menu</a>
</section>
@endsection
