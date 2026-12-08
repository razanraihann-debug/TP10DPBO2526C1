<?php
class BukuViewModel extends CrudViewModel
{
    protected string $entity = 'buku';
    protected string $title = 'Buku';
    protected string $pk = 'id_buku';
    protected int $columns = 8;
    protected array $required = [
        'judul'        => 'Judul',
        'pengarang'    => 'Pengarang',
        'tahun_terbit' => 'Tahun terbit',
        'stok'         => 'Stok',
        'id_kategori'  => 'Kategori',
        'id_penerbit'  => 'Penerbit',
    ];

    private KategoriModel $kategoriModel;
    private PenerbitModel $penerbitModel;

    public function __construct()
    {
        $this->model = new BukuModel();
        $this->kategoriModel = new KategoriModel();
        $this->penerbitModel = new PenerbitModel();
    }

    protected function validate(array $data): ?string
    {
        if ($error = parent::validate($data)) {
            return $error;
        }
        $maxYear = (int) date('Y') + 1;
        if (!ctype_digit((string) $data['tahun_terbit']) || $data['tahun_terbit'] < 1000 || $data['tahun_terbit'] > $maxYear) {
            return "Tahun terbit harus berupa angka antara 1000 dan {$maxYear}.";
        }
        if (!ctype_digit((string) $data['stok'])) {
            return 'Stok harus berupa angka 0 atau lebih.';
        }
        return null;
    }

    protected function rowVars(array $row): array
    {
        return [
            'judul'         => $row['judul'],
            'pengarang'     => $row['pengarang'],
            'tahun_terbit'  => $row['tahun_terbit'],
            'stok'          => $row['stok'],
            'nama_kategori' => $row['nama_kategori'],
            'nama_penerbit' => $row['nama_penerbit'],
        ];
    }

    protected function formData(?array $record): array
    {
        $kategori = array_column($this->kategoriModel->getAllSorted(), 'nama_kategori', 'id_kategori');
        $penerbit = array_column($this->penerbitModel->getAllSorted(), 'nama_penerbit', 'id_penerbit');

        return [
            'vars' => [
                'judul'        => $record['judul'] ?? '',
                'pengarang'    => $record['pengarang'] ?? '',
                'tahun_terbit' => $record['tahun_terbit'] ?? date('Y'),
                'stok'         => $record['stok'] ?? 1,
            ],
            'raw' => [
                'opsi_kategori' => $this->options($kategori, $record['id_kategori'] ?? null, '-- Pilih kategori --'),
                'opsi_penerbit' => $this->options($penerbit, $record['id_penerbit'] ?? null, '-- Pilih penerbit --'),
            ],
        ];
    }
}
