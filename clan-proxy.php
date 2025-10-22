<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");

// Ganti dengan token API CoC kamu
$token = "eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzUxMiIsImtpZCI6IjI4YTMxOGY3LTAwMDAtYTFlYi03ZmExLTJjNzQzM2M2Y2NhNSJ9.eyJpc3MiOiJzdXBlcmNlbGwiLCJhdWQiOiJzdXBlcmNlbGw6Z2FtZWFwaSIsImp0aSI6IjljMTRmMDVkLWJlNTEtNDY5Zi04N2NkLWJjN2UwYzliZWFhZiIsImlhdCI6MTc2MTE0MDQ2MCwic3ViIjoiZGV2ZWxvcGVyLzljMmYxNDUwLTE3Y2ItMDczNC0xMWFjLWY1OGY2MjQ3YWQzYyIsInNjb3BlcyI6WyJjbGFzaCJdLCJsaW1pdHMiOlt7InRpZXIiOiJkZXZlbG9wZXIvc2lsdmVyIiwidHlwZSI6InRocm90dGxpbmcifSx7ImNpZHJzIjpbIjIwMi42Ny40NS45Il0sInR5cGUiOiJjbGllbnQifV19.spGsqR1U0OnFHHFTnfqQ5xtzgyoO65BopcyhuOrjt-fbn1zEbE_51JvQUbcCzH3WAZn2DIecygZOY-wtigxDGA";

if (!isset($_GET['tag'])) {
  echo json_encode(["error" => "Tag tidak ditemukan"]);
  exit;
}

$tag = urlencode($_GET['tag']);
$url = "https://api.clashofclans.com/v1/clans/" . $tag;

$options = [
  "http" => [
    "method" => "GET",
    "header" => "Authorization: Bearer " . $token
  ]
];

$context = stream_context_create($options);
$response = @file_get_contents($url, false, $context);

if ($response === FALSE) {
  http_response_code(500);
  echo json_encode(["error" => "Gagal mengambil data dari API CoC"]);
  exit;
}

echo $response;
?>
