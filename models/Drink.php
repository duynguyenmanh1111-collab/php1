<?php
class Drink extends BaseModel
{
    public function __construct()
    {
        parent::__construct();
        $this->table = 'Drinks';
    }
    public function getAll()
    {
        $sql = 'SELECT d.*, t.name AS type_name FROM Drinks d LEFT JOIN DrinkTypes t ON d.type_id = t.id ORDER BY d.id ASC ';
        return $this->conn->query($sql)->fetchAll();
    }
    public function getTypes()
    {
        return $this->conn->query('SELECT * FROM DrinkTypes ORDER BY id')->fetchAll();
    }
    public function find($id)
    {
        $stmt = $this->conn->prepare('SELECT * FROM Drinks WHERE id = ?');
        $stmt->execute([$id]);
        return $stmt->fetch();
    }
    public function create($name, $price, $type_id)
    {
        $stmt = $this->conn->prepare('INSERT INTO Drinks (name, price, type_id) VALUES (?, ?, ?)');
        return $stmt->execute([$name, $price, $type_id]);
    }
    public function update($id, $name, $price, $type_id)
    {
        $stmt = $this->conn->prepare(
            'UPDATE Drinks SET name = ?, price = ?, type_id = ? WHERE id = ?'
        );
        return $stmt->execute([$name, $price, $type_id, $id]);
    }
    public function delete($id)
    {
        $stmt = $this->conn->prepare('DELETE FROM Drinks WHERE id = ?');
        return $stmt->execute([$id]);
    }
}