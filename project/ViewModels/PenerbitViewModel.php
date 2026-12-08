<?php
class PenerbitViewModel extends CrudViewModel
{
    protected string $entity = 'penerbit';
    protected string $title = 'Penerbit';
    protected string $pk = 'id_penerbit';
    protected int $columns = 4;
    protected array $required = [
        'nama_penerbit' => 'Nama penerbit',
        'kota'          => 'Kota',
    ];

    public function __construct()
    {
        $this->model = new PenerbitModel();
    }

    protected function rowVars(array $row): array
    {
        return [
            'nama_penerbit' => $row['nama_penerbit'],
            'kota'          => $row['kota'],
        ];
    }

    protected function formData(?array $record): array
    {
        return ['vars' => [
            'nama_penerbit' => $record['nama_penerbit'] ?? '',
            'kota'          => $record['kota'] ?? '',
        ]];
    }
}
