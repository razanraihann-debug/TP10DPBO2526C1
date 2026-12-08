<?php
class PeminjamanModel extends BaseModel
{
    protected string $table = 'peminjaman';
    protected string $pk = 'id_peminjaman';
    protected array $fields = ['id_anggota', 'id_buku', 'tanggal_pinjam', 'tanggal_kembali', 'status'];

    private const SELECT_JOIN = "SELECT pm.*, a.nama AS nama_anggota, b.judul AS judul_buku
                                 FROM peminjaman pm
                                 JOIN anggota a ON a.id_anggota = pm.id_anggota
                                 JOIN buku b ON b.id_buku = pm.id_buku";

    /** Daftar peminjaman + nama anggota & judul buku (JOIN via Foreign Key) */
    public function getAll(): array
    {
        return $this->db->query(self::SELECT_JOIN . " ORDER BY pm.id_peminjaman DESC")->fetchAll();
    }

    public function getRecent(int $limit = 5): array
    {
        $stmt = $this->db->prepare(self::SELECT_JOIN . " ORDER BY pm.id_peminjaman DESC LIMIT :n");
        $stmt->bindValue(':n', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function countByStatus(string $status): int
    {
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM peminjaman WHERE status = :s");
        $stmt->execute([':s' => $status]);
        return (int) $stmt->fetchColumn();
    }
}
