<?php
class DrinkType extends BaseModel
{
    public function __construct()
    {
        parent::__construct();
        $this->table = 'DrinkTypes';
    }

    public function getAll()
    {
        $sql = 'SELECT * FROM DrinkTypes ORDER BY id ASC';
        return $this->conn->query($sql)->fetchAll();
    }

    public function find($id)
    {
        $stmt = $this->conn->prepare('SELECT * FROM DrinkTypes WHERE id = ?');
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function create($name)
    {
        $stmt = $this->conn->prepare('INSERT INTO DrinkTypes (name) VALUES (?)');
        return $stmt->execute([$name]);
    }

    public function update($id, $name)
    {
        $stmt = $this->conn->prepare('UPDATE DrinkTypes SET name = ? WHERE id = ?');
        return $stmt->execute([$name, $id]);
    }

    public function delete($id)
    {
        $stmt = $this->conn->prepare('DELETE FROM DrinkTypes WHERE id = ?');
        return $stmt->execute([$id]);
    }

    public function isInUse($id)
    {
        $stmt = $this->conn->prepare('SELECT COUNT(*) FROM Drinks WHERE type_id = ?');
        $stmt->execute([$id]);
        return (int) $stmt->fetchColumn() > 0;
    }
}
