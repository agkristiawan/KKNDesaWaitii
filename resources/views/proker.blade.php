@extends('layouts.default')

    @section('navigation')
        <ul class="nav-links"> 
            <li><a href="{{route("home")}}" class="button">Home</a></li>
            <li><a href="{{url('/dataair')}}" class="button">Data Air</a></li>
        </ul>
    @endsection

    @section('maincontent')
        <h1>Program Kerja</h1>
        <ul>
            <li><a href="{{url('/proker/mangrove')}}">Mangrove</a></li>
            <li><a href="{{url('/proker/arabiman')}}">Arabiman</a></li>
        </ul>
    @endsection
