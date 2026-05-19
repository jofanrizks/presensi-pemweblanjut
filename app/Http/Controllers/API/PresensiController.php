<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Presensi;
use Illuminate\Http\Request;

class PresensiController extends Controller
{

    public function checkin(Request $request)
    {
        $user = auth()->user();

        $cek = Presensi::where('user_id', $user->id)
            ->where('tanggal', now()->toDateString())
            ->first();

        if($cek){
            return response()->json([
                'status'=>false,
                'message'=>'Sudah checkin hari ini'
            ],400);
        }

        $request->validate([
            'foto_checkin' => 'required|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        $foto = $request->file('foto_checkin')
            ->store('checkin','public');

        $presensi = Presensi::create([
            'user_id'=>$user->id,
            'tanggal'=>now()->toDateString(),
            'jam_masuk'=>now()->format('H:i:s'),
            'foto_checkin'=>$foto,
            'status'=>'hadir'
        ]);

        return response()->json([
            'status'=>true,
            'message'=>'Checkin Success',
            'data'=>$presensi
        ]);
    }

    public function checkout(Request $request)
    {
        $user = auth()->user();

        $presensi = Presensi::where('user_id',$user->id)
            ->where('tanggal',now()->toDateString())
            ->first();

        if(!$presensi){
            return response()->json([
                'status'=>false,
                'message'=>'Belum checkin'
            ],404);
        }

        if($presensi->jam_keluar){
            return response()->json([
                'status'=>false,
                'message'=>'Sudah checkout'
            ],400);
        }

        $request->validate([
            'foto_checkout' => 'required|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        $foto = $request->file('foto_checkout')
            ->store('checkout','public');

        $presensi->jam_keluar = now()->format('H:i:s');

        $presensi->foto_checkout = $foto;

        $presensi->save();

        return response()->json([
            'status'=>true,
            'message'=>'Checkout Success',
            'data'=>$presensi
        ]);
    }

    public function history()
    {
        $user = auth()->user();

        $data = Presensi::where('user_id',$user->id)
            ->orderBy('tanggal','desc')
            ->get();

        return response()->json([
            'status'=>true,
            'message'=>'Success',
            'data'=>$data
        ]);
    }


    public function index()
{
    $data = Presensi::get();

    return response()->json([
        'status'=>true,
        'data'=>$data
    ]);
}

    public function show($id)
    {
        $data = Presensi::with('user')->find($id);

        if(!$data){
            return response()->json([
                'status'=>false,
                'message'=>'Data not found'
            ],404);
        }

        return response()->json([
            'status'=>true,
            'message'=>'Success',
            'data'=>$data
        ]);
    }

    public function destroy($id)
    {
        $presensi = Presensi::find($id);

        if(!$presensi){
            return response()->json([
                'status'=>false,
                'message'=>'Data not found'
            ],404);
        }

        $presensi->delete();

        return response()->json([
            'status'=>true,
            'message'=>'Success'
        ]);
    }
}