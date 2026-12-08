<?php
class KategoriModel extends BaseModel
{
    protected string $table = 'kategori';
    protected string $pk = 'id_kategori';
    protected array $fields = ['nama_kategori', 'deskripsi'];

    /** Urut abjad supaya enak dipakai di dropdown */
    public function getAllSorted(): array
    {
        return $this->db->query("SELECT * FROM kategori ORDER BY nama_kategori ASC")->fetchAll();
    }
}
