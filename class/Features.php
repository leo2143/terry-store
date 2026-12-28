<?PHP
class Features
{

    private $id;

    private $name;


    /**
     * Crea una nueva característica en la base de datos.
     *
     * @param string $name Nombre de la característica.
     * @return void

     */

    public static function create($name): void
    {
        $params = ['name' => $name];

        $query = "INSERT INTO features (`name`) VALUES (:name)";

        (new Connection())->insertBuilder($query, $params);
    }

    /**
     * Actualiza el nombre de una característica existente.
     *
     * @param int $id ID de la característica.
     * @param string $name Nuevo nombre de la característica.
     * @return void
     */
    public static function update($id, $name): void
    {
        $params = ['id' => $id, 'name' => $name];
        $query = "UPDATE features SET `name` = :name WHERE id = :id";

        (new Connection())->insertBuilder($query, $params);
    }

    /**
     * Retorna una característica según su ID.
     *
     * @param int $id ID de la característica.
     * @return Features Característica encontrada.
     */
    public static function getById($id): Features
    {
        $query = "SELECT * FROM features WHERE id = :id";
        $params = ['id' => $id];

        $catalogo = (new Connection())->selectBuilder($query, self::class, $params);
        return $catalogo[0];
    }


    /**
     * Retorna todas las características registradas en la base de datos.
     *
     * @return array Lista de objetos Features.
     */
    public static function getAll(): array
    {
        $allItems = [];
        $query = "SELECT * FROM features";

        $allItems = (new Connection())->selectBuilder($query, self::class);

        return $allItems;
    }

    /**
     * Elimina una característica por su ID.
     *
     * @param int $id ID de la característica a eliminar.
     * @return void
     */
    public static function delete($id)
    {

        $params = ["id" => $id];
        (new Connection())->insertBuilder("DELETE FROM equipment_features WHERE feature_id = :id", $params);
        $query = "DELETE FROM features WHERE id = :id";

        (new Connection())->insertBuilder($query,  $params);
    }
    /**
     * Get the value of id
     */
    public function getId()
    {
        return $this->id;
    }

    /**
     * Set the value of id
     */
    public function setId($id): self
    {
        $this->id = $id;

        return $this;
    }

    /**
     * Get the value of name
     */
    public function getName()
    {
        return $this->name;
    }

    /**
     * Set the value of name
     */
    public function setName($name): self
    {
        $this->name = $name;

        return $this;
    }
}
