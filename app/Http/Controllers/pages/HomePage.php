<?php

namespace App\Http\Controllers\pages;

use App\Http\Controllers\Controller;
use App\Models\Absen;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use BaconQrCode\Renderer\ImageRenderer;
use BaconQrCode\Renderer\Image\SvgImageBackEnd;
use BaconQrCode\Renderer\RendererStyle\RendererStyle;
use BaconQrCode\Writer;

class HomePage extends Controller
{
  public function index()
  {
    $user = Auth::user();
    $absen = Absen::where('user_id', $user->id)->first();
    return view('content.pages.pages-home', compact('user', 'absen'));
  }

  public function diambil($uuid)
  {
    // $absen = Absen::where('uuid', $uuid)->first();

    // Cari data absen berdasarkan UUID
    Absen::where('uuid', $uuid)->update([
      'ambil' => 1
    ]);

    return redirect()->route('scanner');
  }

  public function detail($uuid)
  {
    // $uuid akan otomatis terisi dari URL
    $absen = Absen::where('uuid', $uuid)->first();

    $user = User::where('id', $absen->user_id)->first();

    return view('content.pages.detail', compact('user', 'absen'));
  }

  public function hasilscan(Request $request)
  {
    $qr = $request->input('qr_code');

    $absen = Absen::where('uuid', $qr)->whereNotNull('doorprize')->first();

    if ($absen) {
      if ($absen->ambil == 0) {
        return response()->json([
          'success' => true,
          'message' => '✅ Terdapat Hadiah',
          'data' => $absen
        ]);
      } else {
        return response()->json([
          'success' => false,
          'message' => 'Hadiah Sudah Diambil',
          'data' => $absen
        ]);
      }
    }

    return response()->json([
      'success' => false,
      'message' => '❌ Tidak Ada Hadiah',
      'data' => null
    ]);
  }

  public function tabel()
  {
    return view('content.pages.tabel');
  }
  public function scanner()
  {
    return view('content.pages.scanner');
  }

  public function getAbsenData(Request $request)
  {
    $columns = [
      0 => 'absens.id',
      1 => 'users.kopeg',
      2 => 'users.name',
      3 => 'users.unit',
      4 => 'absens.waktu',
      5 => 'absens.doorprize'
    ];

    $totalData = Absen::join('users', 'absens.user_id', '=', 'users.id')->count();
    $totalFiltered = $totalData;

    $limit = $request->input('length');
    $start = $request->input('start');
    $orderCol = $request->input('order.0.column');
    $order = $columns[$orderCol] ?? 'absens.id';
    $dir = $request->input('order.0.dir') ?? 'asc';

    $query = Absen::select(
      'absens.id',
      'users.kopeg',
      'users.name',
      'users.unit',
      'users.sub_unit',
      'absens.waktu',
      'absens.doorprize'
    )
      ->join('users', 'absens.user_id', '=', 'users.id');

    if (!empty($request->input('search.value'))) {
      $search = $request->input('search.value');
      $query->where(function ($q) use ($search) {
        $q->where('users.name', 'LIKE', "%{$search}%")
          ->orWhere('users.kopeg', 'LIKE', "%{$search}%")
          ->orWhere('users.unit', 'LIKE', "%{$search}%")
          ->orWhere('users.sub_unit', 'LIKE', "%{$search}%")
          ->orWhere('absens.doorprize', 'LIKE', "%{$search}%");
      });

      $totalFiltered = $query->count();
    }

    $absens = $query
      ->offset($start)
      ->limit($limit)
      ->orderBy($order, $dir)
      ->get();

    $data = [];
    $no = $start + 1;
    foreach ($absens as $row) {
      $data[] = [
        'nomor'  => $no++,
        'kopeg'  => $row->kopeg,
        'name'   => $row->name,
        'divisi' => $row->unit . ' / ' . $row->sub_unit,
        'absen'  => $row->waktu ? \Carbon\Carbon::parse($row->waktu)->format('H:i') : '-',
        'hadiah' => $row->doorprize ?? '-',
      ];
    }

    return response()->json([
      'draw'            => intval($request->input('draw')),
      'recordsTotal'    => $totalData,
      'recordsFiltered' => $totalFiltered,
      'data'            => $data
    ]);
  }



  public function kedua()
  {
    // dd(Builder::class);

    return view('content.pages.pages-home2');
  }

  public function ketiga()
  {
    return view('content.pages.pages-home3');
  }
  public function keempat()
  {
    return view('content.pages.pages-home4');
  }
  public function kelima()
  {
    return view('content.pages.pages-home5');
  }
  public function upload(Request $request)
  {
    $user = Auth::user();
    $uuid = Str::uuid();
    $imageData = $request->input('image');

    if (!$imageData || !str_contains($imageData, 'base64')) {
      return response()->json(['message' => 'Gambar tidak valid'], 400);
    }

    $image = str_replace('data:image/jpeg;base64,', '', $imageData);
    $image = str_replace(' ', '+', $image);
    $filename = 'photo_' . time() . '.jpg';

    Storage::disk('public')->put($filename, base64_decode($image));

    $cek = Absen::where('user_id', $user->id)->first();
    if ($cek) {
      $cek->update([
        'foto'      => 'storage/' . $filename,
        'waktu'     => now(),
      ]);
    } else {
      $absen = Absen::create([
        'user_id'   => $user->id,
        'foto'      => 'storage/' . $filename,
        'waktu'     => now(),
        'doorprize' => null,
        'ambil'     => false,
        'uuid' => $uuid
      ]);
      $renderer = new ImageRenderer(
        new RendererStyle(300),
        new SvgImageBackEnd()
      );

      $writer = new Writer($renderer);
      $qrSvg = $writer->writeString($uuid);

      // Simpan QR ke file SVG
      $qrFilename = 'qr_bacon_' . uniqid() . '.svg';
      Storage::disk('public')->put("{$qrFilename}", $qrSvg);

      // Simpan path QR ke database (kalau ada field misalnya qr_code)
      $absen->update([
        'qr_path' => 'storage/' . $qrFilename
      ]);
    }

    return response()->json(['message' => 'Foto berhasil diunggah!']);
  }
}
