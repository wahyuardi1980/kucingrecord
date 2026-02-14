<?php

namespace App\Http\Controllers;

use App\Models\CatRecord;
use Illuminate\Http\Request;

class CatRecordController extends Controller
{
    public function calendar() {
        return view('user.calendar');
    }

    // public function events(){
    //     return \App\Models\CatRecord::select('record_date as start')->get();
    // }

    public function events()
    {
        return CatRecord::all()->map(function ($item) {
            return [
                'id' => $item->id,
                'title' => '', // ⬅️ kosong = tidak ada teks
                'start' => $item->record_date,
                'display' => 'list-item', // ⬅️ ini bikin titik
                'color' => '#dc3545', // 🔴 merah (Bootstrap danger)
                'extendedProps' => [
                    'nama_kucing' => $item->nama_kucing,
                    'jenis_kelamin' => $item->jenis_kelamin,
                    'cuaca' => $item->cuaca,
                    'waktu' => $item->waktu,
                ],
            ];
        });
}



    public function store(Request $r) {
        CatRecord::create($r->only([
            'record_date',
            'nama_kucing',
            'jenis_kelamin',
            'cuaca',
            'waktu',
        ]));

        return response()->json(['success' => true]);
    }

    public function adminCalendar()
    {
        return view('admin.calendar'); 
    }


    public function show($date) {
        return CatRecord::where('record_date',$date)->get();
    }

    public function update(Request $r, $id)
    {   
        $record = CatRecord::findOrFail($id);

        $record->update($r->only([
            'record_date',
            'nama_kucing',
            'jenis_kelamin',
            'cuaca',
            'waktu',
        ]));

        return response()->json(['success' => true]);
    }


    public function destroy($id) {
        CatRecord::findOrFail($id)->delete();
        return response()->json(['success' => true]);
    }
}

