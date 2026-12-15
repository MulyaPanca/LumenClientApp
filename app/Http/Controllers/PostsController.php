<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PostsController extends Controller
{
    /**
     * Request ke Web Service dengan method GET.
     *
     * @return view(HTML)
     */
    public function getRequestJson(Request $request)
    {
        $url     = 'http://localhost:8000/public/posts';
        $headers = ['Accept: application/json'];

        // Initiate curl
        $ch = curl_init();
        // Will return the response, if false it print the response
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        // Set the url
        curl_setopt($ch, CURLOPT_URL, $url);
        // Set headers
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        // Execute
        $result = curl_exec($ch);
        // Closing
        curl_close($ch);

        // Web service mati / tidak bisa dihubungi
        if ($result === false) {
            return response('Web Service tidak bisa dihubungi. Pastikan LumenServiceApp berjalan di port 8000.', 500);
        }

        // parse json response dari request menjadi array PHP
        $response = json_decode($result, true);

        // endpoint public mengembalikan daftar post di kunci "data"
        return view('posts/getRequestJson', ['results' => $response['data'] ?? []]);
    }

    /**
     * Request ke Web Service dengan method POST (butuh login).
     *
     * @return view(HTML)
     */
    public function postRequestJson(Request $request)
    {
        // ---------- langkah 1: login untuk mendapatkan token ----------
        $loginData = json_encode([
            'email'    => 'editor@gmail.com',   // user dengan role editor atau admin
            'password' => '123456',
        ]);

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_URL, 'http://localhost:8000/auth/login');
        curl_setopt($ch, CURLOPT_HTTPHEADER, ['Accept: application/json', 'Content-Type: application/json']);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $loginData);
        $loginResult = curl_exec($ch);
        curl_close($ch);

        $login = json_decode($loginResult, true);

        if (!isset($login['token'])) {
            return response('Login ke Web Service gagal. Cek email dan password. Respons: ' . $loginResult, 401);
        }

        // ---------- langkah 2: buat post memakai token ----------
        $url     = 'http://localhost:8000/posts';
        $headers = [
            'Accept: application/json',
            'Content-Type: application/json',
            'Authorization: Bearer ' . $login['token'],
        ];
        $data = array(
            "title"   => "Ini adalah Title",
            "content" => "Ini adalah Content",
            "status"  => "published",
        );

        // convert ke JSON string
        // karena kita pakai Content-Type application/json dengan raw body
        // (kalau memakai form post data, jangan di-convert ke JSON string)
        $dataJSON = json_encode($data);

        // Initiate curl
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        // Set post data
        curl_setopt($ch, CURLOPT_POSTFIELDS, $dataJSON);
        // Execute
        $result = curl_exec($ch);
        // Closing
        curl_close($ch);

        // parse json response
        $response = json_decode($result, true);

        // kalau gagal (validasi / 403), tampilkan pesan dari Web Service
        if (!isset($response['id'])) {
            return response('Gagal membuat post. Respons: ' . $result, 400);
        }

        return view('posts/postRequestJson', ['result' => $response]);
    }

        // GET /posts/create : tampilkan form
    public function createForm()
    {
        return view('posts/form', ['errors' => [], 'old' => []]);
    }

    // POST /posts/store : terima data form, teruskan ke Web Service
    public function storeForm(Request $request)
    {
        $old = $request->only('title', 'content', 'status');

        // 1. login untuk mengambil token
        $token = $this->apiLogin();

        if (!$token) {
            return view('posts/form', [
                'errors' => ['Login ke Web Service gagal. Cek API_EMAIL dan API_PASSWORD di .env, dan pastikan LumenServiceApp berjalan di port 8000.'],
                'old'    => $old,
            ]);
        }

        // 2. kirim data post ke Web Service
        $headers = [
            'Accept: application/json',
            'Content-Type: application/json',
            'Authorization: Bearer ' . $token,
        ];

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_URL, env('API_URL', 'http://localhost:8000') . '/posts');
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($old));
        $result   = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        $response = json_decode($result, true);

        // 3. berhasil dibuat (201) -> tampilkan detail post baru
        if ($httpCode == 201 && isset($response['id'])) {
            return view('posts/postRequestJson', ['result' => $response]);
        }

        // 4. gagal -> kumpulkan pesan error, tampilkan kembali di form
        $errors = [];

        if (isset($response['message'])) {
            $errors[] = $response['message'];
        } elseif (is_array($response)) {
            foreach ($response as $messages) {
                foreach ((array) $messages as $message) {
                    $errors[] = $message;
                }
            }
        } else {
            $errors[] = 'Web Service tidak memberi respons yang valid.';
        }

        return view('posts/form', ['errors' => $errors, 'old' => $old]);
    }

    // login ke Web Service, kembalikan token (atau null kalau gagal)
    private function apiLogin()
    {
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_URL, env('API_URL', 'http://localhost:8000') . '/auth/login');
        curl_setopt($ch, CURLOPT_HTTPHEADER, ['Accept: application/json', 'Content-Type: application/json']);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode([
            'email'    => env('API_EMAIL', 'editor@gmail.com'),
            'password' => env('API_PASSWORD', '123456'),
        ]));
        $result = curl_exec($ch);
        curl_close($ch);

        $login = json_decode($result, true);

        return $login['token'] ?? null;
    }
}