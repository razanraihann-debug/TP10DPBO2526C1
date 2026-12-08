<?php
class KategoriViewModel extends CrudViewModel
{
    protected string $entity = 'kategori';
    protected string $title = 'Kategori';
    protected string $pk = 'id_kategori';
    protected int $columns = 4;
    protected array $required = ['nama_kategori' => 'Nama kategori'];

    public function __construct()
    {
        $this->model = new KategoriModel();
    }

    protected function rowVars(array $row): array
    {
        return [
            'nama_kategori' => $row['nama_kategori'],
            'deskripsi'     => $row['deskripsi'] ?: '-',
        ];
    }

    protected function formData(?array $record): array
    {
        return ['vars' => [
            'nama_kategori' => $record['nama_kategori'] ?? '',
            'deskripsi'     => $record['deskripsi'] ?? '',
        ]];
    }
}
