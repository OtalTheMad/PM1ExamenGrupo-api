<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

include_once 'database.php';
include_once 'Contacts.php';

$db = new DataBase();
$conn = $db->getConnection();

$contact = new Contacts($conn);

$data = json_decode(file_get_contents("php://input"));

if (isset($data->name, $data->phone, $data->latitude, $data->longitude, $data->image_path)) {

    $contact->name = $data->name;
    $contact->phone = $data->phone;
    $contact->latitude = $data->latitude;
    $contact->longitude = $data->longitude;
    $contact->image_path = $data->image_path;

    if ($contact->createContact()) {
        http_response_code(201);
        echo json_encode(
            array(
                "success" => true,
                "message" => "Contacto creado exitosamente"
            )
        );
    } else {
        http_response_code(503);
        echo json_encode(
            array(
                "success" => false,
                "message" => "No fue posible crear el contacto"
            )
        );
    }

} else {
    http_response_code(400);
    echo json_encode(
        array(
            "success" => false,
            "message" => "Data incompleta o invalida."
        )
    );
}
?>