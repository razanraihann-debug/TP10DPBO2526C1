<?php
class BukuModel extends BaseModel
{
    protected string $table = 'buku';
    protected string $pk = 'id_buku';
    protected array $fields = ['judul', 'pengarang', 'tahun_terbit', 'stok', 'id_kategori', 'id_penerbit'];

    /** Daftar buku + nama kategori & penerbit (JOIN via Foreign Key) */
    public function getAll(): array
    {
        $sql = "SELECT b.*, k.nama_kategori, p.nama_penerbit
                FROM buku b
                JOIN kategori k ON k.id_kategori = b.id_kategori
                JOIN penerbit p ON p.id_penerbit = b.id_penerbit
                ORDER BY b.id_buku DESC";
        return $this->db->query($sql)->fetchAll();
    }

    public function getAllSorted(): array
    {
        return $this->db->query("SELECT id_buku, judul FROM buku ORDER BY judul ASC")->fetchAll();
    }
}
