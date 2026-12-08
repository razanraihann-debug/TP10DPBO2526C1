<?php
class AnggotaViewModel extends CrudViewModel
{
    protected string $entity = 'anggota';
    protected string $title = 'Anggota';
    protected string $pk = 'id_anggota';
    protected int $columns = 6;
    protected array $required = [
        'nama'  => 'Nama',
        'email' => 'Email',
    ];

    public function __construct()
    {
        $this->model = new AnggotaModel();
    }

    protected function validate(array $data): ?string
    {
        if ($error = parent::validate($data)) {
            return $error;
        }
        if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            return 'Format email tidak valid.';
        }
        if ($data['telepon'] !== '' && !preg_match('/^[0-9+\-\s]{6,20}$/', $data['telepon'])) {
            return 'Nomor telepon hanya boleh berisi angka (6-20 karakter).';
        }
        return null;
    }

    protected function rowVars(array $row): array
    {
        return [
            'nama'    => $row['nama'],
            'email'   => $row['email'],
            'telepon' => $row['telepon'] ?: '-',
            'alamat'  => $row['alamat'] ?: '-',
        ];
    }

    protected function formData(?array $record): array
    {
        return ['vars' => [
            'nama'    => $record['nama'] ?? '',
            'email'   => $record['email'] ?? '',
            'telepon' => $record['telepon'] ?? '',
            'alamat'  => $record['alamat'] ?? '',
        ]];
    }
}
