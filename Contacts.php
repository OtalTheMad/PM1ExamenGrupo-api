<?php
class Personas
{

    private $conexion;
    private $table = "contacts";

    public $id;
    public $name;
    public $phone;
    public $latitude;
    public $longitude;
    public $image_path;

    // Constructor de la clase personas
    public function __construct($db)
    {
        $this->conexion = $db;
    }


    // Create
    public function createPerson()
    {
        $consulta = "INSERT INTO 
                    " . $this->table . "
                    SET 
                    name = :name,
                    phone = :phone,
                    latitude = :latitude,
                    longitude = :longitude,
                    image_path = :image_path ";

        $comando = $this->conexion->prepare($consulta);

        // Sanitizacion
        $this->name = htmlspecialchars(strip_tags($this->name));
        $this->phone = htmlspecialchars(strip_tags($this->phone));
        $this->latitude = htmlspecialchars(strip_tags($this->latitude));
        $this->longitude = htmlspecialchars(strip_tags($this->longitude));
        $this->image_path = htmlspecialchars(strip_tags($this->image_path));

        // bind data
        $comando->bindParam(":name", $this->name);
        $comando->bindParam(":phone", $this->phone);
        $comando->bindParam(":latitude", $this->latitude);
        $comando->bindParam(":longitude", $this->longitude);
        $comando->bindParam(":image_path", $this->image_path);

        if($comando->execute())
        {
            return true;
        }
        return false;
    }

    // Read
     
    public function GetListPersons()
    {
        $consulta = "SELECT * FROM " . $this->table . "";
        $comando = $this->conexion->prepare($consulta);
        $comando->execute();

        return $comando;
    }

    // Update
    
    public function updatePerson()
    {
        $consulta = "UPDATE " . $this->table . " SET 
                        name = :name,
                        phone = :phone,
                        latitude = :latitude,
                        longitude = :longitude,
                        image_path = :image_path
                    WHERE id = :id";

        $comando = $this->conexion->prepare($consulta);

        // Sanitización
        $this->name = htmlspecialchars(strip_tags($this->name));
        $this->phone = htmlspecialchars(strip_tags($this->phone));
        $this->latitude = htmlspecialchars(strip_tags($this->latitude));
        $this->longitude = htmlspecialchars(strip_tags($this->longitude));
        $this->image_path = htmlspecialchars(strip_tags($this->image_path));
        $this->id = htmlspecialchars(strip_tags($this->id));

        // Binding de datos
        $comando->bindParam(':name', $this->name);
        $comando->bindParam(':phone', $this->phone);
        $comando->bindParam(':latitude', $this->latitude);
        $comando->bindParam(':longitude', $this->longitude);
        $comando->bindParam(':image_path', $this->image_path);
        $comando->bindParam(':id', $this->id);

       if($comando->execute())
        {
            return true;
        }
        return false;
    }


    // Delete

    public function deletePerson()
    {
        $consulta = "DELETE FROM " . $this->table . " WHERE id = :id";

        $comando = $this->conexion->prepare($consulta);

        // Sanitización
        $this->id = htmlspecialchars(strip_tags($this->id));

        // Binding
        $comando->bindParam(':id', $this->id);

         if($comando->execute())
        {
            return true;
        }
        return false;
    }

}


?>