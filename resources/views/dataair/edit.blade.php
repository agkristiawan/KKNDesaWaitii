@extends('..layouts.default')

    @section('navigation')
        <ul class="nav-links"> 
            <li><a href="{{route("home")}}" class="button">Home</a></li>
            <li><a href="{{url('/dataair')}}" class="button">Data Air</a></li>
        </ul>
    @endsection

    @section('maincontent')
        <h1>Form Ubah Data Air</h1>
        <form method="POST" action="{{ route('dataair.update', $air->id) }}" style="background-color: green; border: 2px solid black">
            @csrf
            @method('PUT')

            <label>Lokasi:</label>
            <input type="text" name="Location" value="{{ old('Location', $air->Location) }}">
            <p></p>
            <label>Temp (dalam C):</label>
            <input type="number" name="Temp" value="{{ old('Temp', $air->Temp) }}">
            <p></p>
            <label>pH:</label>
            <input type="number" name="pH" value="{{ old('pH', $air->pH) }}">
            <p></p>
            <label>ppt:</label>
            <input type="number" name="ppt" value="{{ old('ppt', $air->ppt) }}">
            <p></p>
            <label>mS/cm:</label>
            <input type="number" name="mScm" value="{{ old('mScm', $air->mScm) }}">
            <p></p>
            <label>salt%:</label>
            <input type="number" name="saltpercent" value="{{ old('saltpercent', $air->saltpercent) }}">
            <p></p>
            <label>salt ppt:</label>
            <input type="number" name="saltppt" value="{{ old('saltppt', $air->saltppt) }}">
            <p></p>
            <label>salt S.G:</label>
            <input type="number" name="saltSG" value="{{ old('saltSG', $air->saltSG) }}">
            <p></p>
            <label>mV:</label>
            <input type="number" name="mV" value="{{ old('mV', $air->mV) }}">
            <p></p>
            <button type="submit">Simpan</button>
        </form>

        @if ($errors->any())
        <ul>
            @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
        @endif

    @endsection
