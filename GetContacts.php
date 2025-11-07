<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: GET");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

include_once 'database.php';
include_once 'Contacts.php';

$db = new DataBase();
$conn = $db->getConnection();

$contacts = new Contacts($conn);

$stmt = $contacts->getContacts();
$count = $stmt->rowCount();

if ($count > 0) {
    $contactsArray = array();

    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        extract($row);
        $contactItem = array(
            "id" => $id,
            "name" => $name,
            "phone" => $phone,
            "latitude" => $latitude,
            "longitude" => $longitude,
            "image_path" => $image_path
        );
        array_push($contactsArray, $contactItem);
    }

    http_response_code(200);
    echo json_encode($contactsArray, JSON_PRETTY_PRINT);
} else {
    http_response_code(404);
    echo json_encode(
        array(
            "success" => false,
            "message" => "No contacts found"
        )
    );
}
?>
