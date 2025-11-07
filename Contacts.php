<?php

class Contacts
{
    private $conexion;
    private $table = "contacts";

    public $id;
    public $name;
    public $phone;
    public $latitude;
    public $longitude;
    public $image_path;

    public function __construct($db)
    {
        $this->conexion = $db;
    }

    public function createContact()
    {
        $query = "INSERT INTO " . $this->table . "
                  SET 
                    name = :name,
                    phone = :phone,
                    latitude = :latitude,
                    longitude = :longitude,
                    image_path = :image_path";

        $stmt = $this->conexion->prepare($query);

        $this->name = htmlspecialchars(strip_tags($this->name));
        $this->phone = htmlspecialchars(strip_tags($this->phone));
        $this->latitude = htmlspecialchars(strip_tags($this->latitude));
        $this->longitude = htmlspecialchars(strip_tags($this->longitude));
        $this->image_path = htmlspecialchars(strip_tags($this->image_path));

        // Bind parameters
        $stmt->bindParam(":name", $this->name);
        $stmt->bindParam(":phone", $this->phone);
        $stmt->bindParam(":latitude", $this->latitude);
        $stmt->bindParam(":longitude", $this->longitude);
        $stmt->bindParam(":image_path", $this->image_path);

        return $stmt->execute();
    }

    public function getContacts()
    {
        $query = "SELECT * FROM " . $this->table;
        $stmt = $this->conexion->prepare($query);
        $stmt->execute();

        return $stmt;
    }

    public function updateContact()
    {
        $query = "UPDATE " . $this->table . " SET
                    name = :name,
                    phone = :phone,
                    latitude = :latitude,
                    longitude = :longitude,
                    image_path = :image_path
                  WHERE id = :id";

        $stmt = $this->conexion->prepare($query);

        $this->name = htmlspecialchars(strip_tags($this->name));
        $this->phone = htmlspecialchars(strip_tags($this->phone));
        $this->latitude = htmlspecialchars(strip_tags($this->latitude));
        $this->longitude = htmlspecialchars(strip_tags($this->longitude));
        $this->image_path = htmlspecialchars(strip_tags($this->image_path));
        $this->id = htmlspecialchars(strip_tags($this->id));

        $stmt->bindParam(':name', $this->name);
        $stmt->bindParam(':phone', $this->phone);
        $stmt->bindParam(':latitude', $this->latitude);
        $stmt->bindParam(':longitude', $this->longitude);
        $stmt->bindParam(':image_path', $this->image_path);
        $stmt->bindParam(':id', $this->id);

        return $stmt->execute();
    }

    public function deleteContact()
    {
        $query = "DELETE FROM " . $this->table . " WHERE id = :id";
        $stmt = $this->conexion->prepare($query);

        $this->id = htmlspecialchars(strip_tags($this->id));
        $stmt->bindParam(':id', $this->id);

        return $stmt->execute();
    }
}

?>