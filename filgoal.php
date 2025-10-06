<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");

$url = "https://api.filgoal.com/news/NewsSection?PageNumber=1&PageSize=15";

$headers = [
  "authorization: amx 3c89eecfaf3241e5bbec0fe30d6ce4e3:PRIU0W7i1+QgEHyiDMXXLyC8rfkhEl/6oymymZgh1aw=:d2637aa0c2b341df8406b4054f99b767:1759774382",
  "accept: application/json",
  "content-type: application/json; utf-8",
  "api-version: 2",
  "user-agent: okhttp/4.12.0"
];

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
curl_setopt($ch, CURLOPT_ENCODING, "gzip");

$response = curl_exec($ch);
curl_close($ch);

echo $response;
?>
