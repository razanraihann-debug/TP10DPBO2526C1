<?php
class PenerbitModel extends BaseModel
{
    protected string $table = 'penerbit';
    protected string $pk = 'id_penerbit';
    protected array $fields = ['nama_penerbit', 'kota'];

    public function getAllSorted(): array
    {
        return $this->db->query("SELECT * FROM penerbit ORDER BY nama_penerbit ASC")->fetchAll();
    }
}
