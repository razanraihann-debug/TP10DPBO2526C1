<?php
class AnggotaModel extends BaseModel
{
    protected string $table = 'anggota';
    protected string $pk = 'id_anggota';
    protected array $fields = ['nama', 'email', 'telepon', 'alamat'];

    public function getAllSorted(): array
    {
        return $this->db->query("SELECT * FROM anggota ORDER BY nama ASC")->fetchAll();
    }
}
