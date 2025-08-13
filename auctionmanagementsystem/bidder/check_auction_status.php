<?php
include 'config.php';

$auction_id = $_GET['auction_id'];
$user_id = $_GET['user_id'];

$response = ['ended' => false, 'winner' => null, 'user' => null];

$auction = $conn->query("SELECT end_time FROM auctions WHERE id = $auction_id")->fetch_assoc();
if (!$auction) die(json_encode($response));

$ended = strtotime($auction['end_time']) < time();
$response['ended'] = $ended;

if ($ended) {
    $result = $conn->query("SELECT user_id FROM bids WHERE auction_id = $auction_id ORDER BY amount DESC LIMIT 1");
    if ($row = $result->fetch_assoc()) {
        $response['winner'] = $row['user_id'];
        $response['user'] = intval($user_id);
    }
}

echo json_encode($response);
