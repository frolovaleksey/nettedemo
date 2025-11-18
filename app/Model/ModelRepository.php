<?php

namespace App\Model;

use Nette\Database\Explorer;

class ModelRepository
{
    protected $table='';
    public function __construct(protected Explorer $db)
    {
    }

    public function getTable(): string
    {
        return $this->table;
    }

    public function getAllPaginated(int $limit, int $offset)
    {
        return $this->db->table($this->getTable())
            ->limit($limit, $offset);
    }

    public function countAll(): int
    {
        return $this->db->table($this->getTable())->count('*');
    }

    public function getAllAuthors(): array
    {
        return $this->db->table($this->getTable())
            ->fetchPairs('id', 'first_name');
    }

    public function getById(int $id): ?\Nette\Database\Table\ActiveRow
    {
        return $this->db->table($this->getTable())->get($id);
    }

    public function insert(array $data): void
    {
        unset($data['id']);
        $this->db->table($this->getTable())->insert($data);
    }

    public function update(int $id, array $data): void
    {
        unset($data['id']);
        $this->db->table($this->getTable())->get($id)->update($data);
    }

    public function delete(int $id): void
    {
        $this->db->table($this->getTable())->get($id)?->delete();
    }
}