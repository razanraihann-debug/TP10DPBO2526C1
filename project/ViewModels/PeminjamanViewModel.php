<?php
class PeminjamanViewModel extends CrudViewModel
{
    private const STATUS = ['Dipinjam' => 'Dipinjam', 'Dikembalikan' => 'Dikembalikan'];

    protected string $entity = 'peminjaman';
    protected string $title = 'Peminjaman';
    protected string $pk = 'id_peminjaman';
    protected int $columns = 7;
    protected array $required = [
        'id_anggota'     => 'Anggota',
        'id_buku'        => 'Buku',
        'tanggal_pinjam' => 'Tanggal pinjam',
        'status'         => 'Status',
    ];

    private AnggotaModel $anggotaModel;
    private BukuModel $bukuModel;

    public function __construct()
    {
        $this->model = new PeminjamanModel();
        $this->anggotaModel = new AnggotaModel();
        $this->bukuModel = new BukuModel();
    }

    /** Tanggal kembali boleh kosong -> disimpan sebagai NULL */
    protected function input(array $post): array
    {
        $data = parent::input($post);
        if ($data['tanggal_kembali'] === '') {
            $data['tanggal_kembali'] = null;
        }
        return $data;
    }

    protected function validate(array $data): ?string
    {
        if ($error = parent::validate($data)) {
            return $error;
        }
        if (!isset(self::STATUS[$data['status']])) {
            return 'Status tidak valid.';
        }
        if (!$this->isDate($data['tanggal_pinjam'])) {
            return 'Format tanggal pinjam tidak valid.';
        }
        if ($data['tanggal_kembali'] !== null) {
            if (!$this->isDate($data['tanggal_kembali'])) {
                return 'Format tanggal kembali tidak valid.';
            }
            if ($data['tanggal_kembali'] < $data['tanggal_pinjam']) {
                return 'Tanggal kembali tidak boleh lebih awal dari tanggal pinjam.';
            }
        }
        if ($data['status'] === 'Dikembalikan' && $data['tanggal_kembali'] === null) {
            return 'Isi tanggal kembali jika status sudah Dikembalikan.';
        }
        return null;
    }

    private function isDate(string $value): bool
    {
        $d = DateTime::createFromFormat('Y-m-d', $value);
        return $d !== false && $d->format('Y-m-d') === $value;
    }

    protected function rowVars(array $row): array
    {
        $dipinjam = $row['status'] === 'Dipinjam';
        return [
            'nama_anggota'    => $row['nama_anggota'],
            'judul_buku'      => $row['judul_buku'],
            'tanggal_pinjam'  => $row['tanggal_pinjam'],
            'tanggal_kembali' => $row['tanggal_kembali'] ?: '-',
            'status'          => $row['status'],
            'badge_class'     => $dipinjam ? 'badge-warn' : 'badge-ok',
        ];
    }

    protected function formData(?array $record): array
    {
        $anggota = array_column($this->anggotaModel->getAllSorted(), 'nama', 'id_anggota');
        $buku    = array_column($this->bukuModel->getAllSorted(), 'judul', 'id_buku');

        return [
            'vars' => [
                'tanggal_pinjam'  => $record['tanggal_pinjam'] ?? date('Y-m-d'),
                'tanggal_kembali' => $record['tanggal_kembali'] ?? '',
            ],
            'raw' => [
                'opsi_anggota' => $this->options($anggota, $record['id_anggota'] ?? null, '-- Pilih anggota --'),
                'opsi_buku'    => $this->options($buku, $record['id_buku'] ?? null, '-- Pilih buku --'),
                'opsi_status'  => $this->options(self::STATUS, $record['status'] ?? 'Dipinjam'),
            ],
        ];
    }
}
