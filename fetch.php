<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

$rss_url = "https://www.thaipbsworld.com/feed/";

// ambil RSS pakai CURL
$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $rss_url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
$data = curl_exec($ch);
curl_close($ch);

if (!$data) {
    die("RSS gagal diambil");
}

$rss = simplexml_load_string($data);

if (!$rss) {
    die("RSS tidak bisa diparse");
}

$articles = [];

foreach ($rss->channel->item as $item) {
    $articles[] = [
        'title' => (string)$item->title,
        'link' => (string)$item->link,
        'description' => strip_tags((string)$item->description),
        'date' => date("d M Y", strtotime($item->pubDate))
    ];
}

header('Content-Type: application/json');
echo json_encode($articles, JSON_PRETTY_PRINT);
