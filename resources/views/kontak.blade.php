@extends('layouts.app')
@section('title', 'Kontak')

@section('content')
<section id="kontak" class="reveal">
  <h2>Hubungi Kami</h2>
  <form id="contactForm">
    <input type="text" id="name" placeholder="Nama Anda">
    <input type="email" id="email" placeholder="Email Anda">
    <textarea id="message" rows="4" placeholder="Pesan Anda"></textarea>
    <button type="submit">Kirim</button>
  </form>
  <p id="formMsg"></p>
  <div class="info">
    <p>Jl. Lidah Kulon CA2, Surabaya</p>
    <p>081222575730</p>
    <p>nasigorengcakzhafir@gmail.com</p>
  </div>
</section>
@endsection
