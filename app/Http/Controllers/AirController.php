<?php

namespace App\Http\Controllers;

use App\Models\Air;
use Illuminate\Http\Request;

class AirController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $dataair = Air::all();
        return view('dataair.index', compact('dataair'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('dataair.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $validate = $request->validate([
            'Location' => 'required',
            'Temp' => 'required',
            'pH' => 'required',
            'ppt' => 'required',
            'mScm' => 'required',
            'saltpercent' => 'required',
            'saltppt' => 'required',
            'saltSG' => 'required',
            'mV' => 'required',
        ]);

        Air::create($validated);
        return redirect()->route('dataair.index')->with('Berhasil menyimpan data air!');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Air  $air
     * @return \Illuminate\Http\Response
     */
    public function show(Air $air)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Air  $air
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $air = Air::findOrFail($id);
        return view('dataair.edit', compact('air'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Air  $air
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $validate = $request->validate([
            'Location' => 'required',
            'Temp' => 'required',
            'pH' => 'required',
            'ppt' => 'required',
            'mScm' => 'required',
            'saltpercent' => 'required',
            'saltppt' => 'required',
            'saltSG' => 'required',
            'mV' => 'required',
        ]);

        $air = Air::findOrFail($id);
        $air->update($validated);

        return redirect()->route('dataair.index')->with('Berhasil mengubah data air!');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Air  $air
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $air = Air::findOrFail($id);
        $air->delete();

        return redirect()->route('dataair.index')->with('Berhasil menghapus data air!');
    }
}
