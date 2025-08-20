<?php

namespace App\Http\Controllers\authentications;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class LoginBasic extends Controller
{
  public function index()
  {
    $pageConfigs = ['myLayout' => 'blank'];
    return view('content.authentications.auth-login-basic', ['pageConfigs' => $pageConfigs]);
  }

  public function logout(Request $request)
  {
    Auth::logout(); // Logout user
    $request->session()->invalidate(); // Hapus session
    $request->session()->regenerateToken(); // Regenerasi CSRF token

    return redirect('/login')->with('success', 'Berhasil logout!');
  }


  public function loginproses(Request $request)
  {
    $token = env('API_TOKEN', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJkYXRhIjoiSGVsbG8sIFdvcmxkISIsImV4cGlyZWRfdG9rZW4iOiIyMDI2LTA2LTAzIDE0OjQ0OjA1In0.81M6qkPwrHN4qON2KKXZLjsGxMs0nNjW10TDQrYkzVs'); // Ganti dengan token yang sesuai
    $curl = curl_init();

    // Header Authorization dengan token
    $auth_data = array(
      'Bearer:' . $token,
    );
    // Data yang dikirimkan
    $data = array(
      'kopeg' => ($request->kopeg),
      'password' => ($request->password)
    );
    // Encode data menjadi JSON
    $body = json_encode($data);
    // Set cURL options
    curl_setopt($curl, CURLOPT_URL, 'https://hadir.jasatirta1.co.id/api/login');
    curl_setopt($curl, CURLOPT_RETURNTRANSFER, 1);
    curl_setopt($curl, CURLOPT_POST, 1);
    curl_setopt($curl, CURLOPT_HTTPHEADER, $auth_data); // Header Authorization
    curl_setopt($curl, CURLOPT_HTTPAUTH, CURLAUTH_BASIC);
    curl_setopt($curl, CURLOPT_POSTFIELDS, $body); // Kirimkan data JSON sebagai body
    // Eksekusi cURL
    $result = curl_exec($curl);
    // Cek jika cURL gagal
    if (!$result) {
      die("Connection Failure");
    }
    // Tutup koneksi cURL
    curl_close($curl);

    // Decode hasil respons JSON
    $response = json_decode($result, true);
    if ($response['status']) {
      $personal = $response['data']['personal_data'];
      $user = User::where('kopeg', $request->kopeg)->first();
      if ($user) {
        Auth::login($user);
        return redirect()->route('pages-home');
      } else {
        $usercreate = User::create([
          'kopeg' => $personal['kopeg'],
          'name' => $personal['full_name'],
          'email' => $personal['email'],
          'password' => Hash::make(Str::random(12)),
          'unit' => $personal['unit_name'],
          'sub_unit' => $personal['subunit_name'],
        ]);
        Auth::login($usercreate);
        return redirect()->route('pages-home');
      }
    } else {
      return back()->with('login_failed', 'Kopeg atau password salah!');
    }
  }
}
