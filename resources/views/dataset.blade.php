@extends('layouts.default')

    @section('navigation')
        <ul class="nav-links"> 
            <li><a href="{{route("home")}}" class="button">Home</a></li>
            <li><a href="{{url('/dataair')}}" class="button">Dataset</a></li>
            <li><a href="{{route("proker")}}" class="button">Program Kerja</a></li>
        </ul>
    @endsection

    @section('maincontent')
      <h1>Tabel Data Air</h1>

      <h2>Form Isi Data Air</h2>

    @endsection
