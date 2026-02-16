@extends('..layouts.default')

    @section('navigation')
        <ul class="nav-links"> 
            <li><a href="{{route("home")}}" class="button">Home</a></li>
            <li><a href="{{url('/dataair')}}" class="button">Data Air</a></li>
        </ul>
    @endsection

    @section('maincontent')
        <h1>Tabel Data Air</h1>
        <!-- <h2><a href="{{ route('dataair.create') }}">Isi Data Air</a></h2> -->
        @foreach($dataair as $air)
            <table>
                <tr style="height: 50px;">
                    <th>Lokasi: </th>
                    <td>{{ $air->Location }}</td>
                </tr>
                <tr>
                    <th>Tanggal/Waktu: </th>
                    <td>{{ $air->created_at }}</td>
                </tr>
                <tr>
                    <th>Temp (dalam C): </th>
                    <td>{{ $air->Temp }}</td>
                </tr>
                <tr>
                    <th>pH: </th>
                    <td>{{ $air->pH }}</td>
                </tr>
                <tr>
                    <th>ppt: </th>
                    <td>{{ $air->ppt }}</td>
                </tr>
                <tr>
                    <th>mS/cm: </th>
                    <td>{{ $air->mScm }}</td>
                </tr>
                <tr>
                    <th>salt%: </th>
                    <td>{{ $air->saltpercent }}</td>
                </tr>
                <tr>
                    <th>salt ppt: </th>
                    <td>{{ $air->saltppt }}</td>
                </tr>
                <tr>
                    <th>salt S.G: </th>
                    <td>{{ $air->saltSG }}</td>
                </tr>
                <tr>
                    <th>mV: </th>
                    <td>{{ $air->mV }}</td>
                </tr>
                <!--
                <tr>
                    <th><a href="{{ route('dataair.edit', $air->id)}}" style="color: yellow">Ubah</a></th>
                    <td>
                        <form method="DELETE" action="{{ route('dataair.destroy', $air->id) }}">
                            @csrf
                            @method('DELETE')
                            <button type="submit" onclick="return confirm('Yakin anda ingin menghapus data air ini?')" style="color: red">Hapus</button>
                        </form>
                    </td>
                </tr>
                -->
            </table>
            <p></p>
        @endforeach

    @endsection
