@extends('layouts.default')

    @section('navigation')
        <ul class="nav-links"> 
            <li><a href="{{route("home")}}" class="button">Home</a></li>
            <li><a href="{{url('/dataair')}}" class="button">Data Air</a></li>
        </ul>
    @endsection

    @section('maincontent')
        <h1>Selamat Datang di website Desa Waitii!</h1>
        <h2>Peta Desa Waitii</h2>
        <img src="{{ asset('images/watii.jpg') }}" alt="" style="width: 900px; height: auto;">
        <p></p>
        <h2>Struktur Pemerintahan Desa Waitii</h2>
        <img src="{{ asset('images/SPDW.jpg') }}" alt="" style="width: 900px; height: auto;">
        <p></p>
        <a href="{{url('/dataair')}}">Buka Data Kualitas Air</a>
    @endsection
