<?php
/**
 * ViewModel generik untuk halaman CRUD.
 * ViewModel turunan hanya perlu menjelaskan:
 *   - model yang dipakai, nama entitas & judul
 *   - rowVars()  : data untuk satu baris tabel (row.html)
 *   - formData() : data untuk form tambah/ubah (form.html)
 */
abstract class CrudViewModel extends ViewModel
{
    protected BaseModel $model;
    protected string $entity;   // nama halaman & nama folder di Views/
    protected string $title;    // judul tampilan, mis. "Buku"
    protected string $pk;       // nama kolom primary key
    protected int $columns = 4; // jumlah kolom tabel (untuk baris "kosong")
    /** @var array<string,string> kolom wajib => label untuk pesan error */
    protected array $required = [];

    abstract protected function rowVars(array $row): array;

    /** @return array{vars?: array, raw?: array} */
    abstract protected function formData(?array $record): array;

    // ---------------------------------------------------------------- READ
    public function index(): string
    {
        $items = $this->model->getAll();

        $rows = '';
        foreach ($items as $i => $row) {
            $vars = $this->rowVars($row);
            $vars['no'] = $i + 1;
            $vars['id'] = $row[$this->pk];
            $rows .= $this->render($this->entity . '/row', $vars);
        }
        if ($rows === '') {
            $rows = $this->render('partials/empty', ['colspan' => $this->columns]);
        }

        $content = $this->render($this->entity . '/index', [
            'total' => count($items),
        ], [
            'rows' => $rows,
        ]);

        return $this->page($content, $this->entity);
    }

    // ------------------------------------------------------- FORM (C & U)
    public function form(?int $id = null, ?array $old = null, ?string $error = null): string
    {
        $isEdit = $id !== null;
        $record = $old;

        if ($record === null && $isEdit) {
            $record = $this->model->getById($id);
            if ($record === null) {
                $this->flash('error', 'Data yang ingin diubah tidak ditemukan.');
                $this->redirect($this->entity);
            }
        }

        $data = $this->formData($record);

        $vars = array_merge([
            'form_title'   => ($isEdit ? 'Ubah ' : 'Tambah ') . $this->title,
            'action'       => 'index.php?page=' . $this->entity . '&action=' . ($isEdit ? 'update' : 'store'),
            'id'           => $id ?? '',
            'submit_label' => $isEdit ? 'Simpan Perubahan' : 'Simpan',
            'back_url'     => 'index.php?page=' . $this->entity,
        ], $data['vars'] ?? []);

        $raw = array_merge([
            'error' => $error ? $this->render('partials/error', ['message' => $error]) : '',
        ], $data['raw'] ?? []);

        return $this->page($this->render($this->entity . '/form', $vars, $raw), $this->entity);
    }

    // ---------------------------------------------------------- CREATE
    /** @return string|null HTML form (jika validasi gagal) atau null jika sukses (redirect) */
    public function store(array $post): ?string
    {
        $data = $this->input($post);
        if ($error = $this->validate($data)) {
            return $this->form(null, $data, $error);
        }

        try {
            $this->model->create($data);
        } catch (PDOException $e) {
            return $this->form(null, $data, $this->dbError($e));
        }

        $this->flash('success', $this->title . ' berhasil ditambahkan.');
        $this->redirect($this->entity);
        return null;
    }

    // ---------------------------------------------------------- UPDATE
    public function update(array $post): ?string
    {
        $id = (int) ($post['id'] ?? 0);
        $data = $this->input($post);
        if ($error = $this->validate($data)) {
            return $this->form($id, $data, $error);
        }

        try {
            $this->model->update($id, $data);
        } catch (PDOException $e) {
            return $this->form($id, $data, $this->dbError($e));
        }

        $this->flash('success', $this->title . ' berhasil diperbarui.');
        $this->redirect($this->entity);
        return null;
    }

    // ---------------------------------------------------------- DELETE
    public function destroy(array $post): void
    {
        $id = (int) ($post['id'] ?? 0);
        try {
            $this->model->delete($id);
            $this->flash('success', $this->title . ' berhasil dihapus.');
        } catch (PDOException $e) {
            $this->flash('error', $this->dbError($e, true));
        }
        $this->redirect($this->entity);
    }

    // ------------------------------------------------------- HELPERS
    /** Ambil hanya kolom milik model dari $_POST, lalu trim. */
    protected function input(array $post): array
    {
        $data = [];
        foreach ($this->model->getFields() as $field) {
            $value = $post[$field] ?? '';
            $data[$field] = is_string($value) ? trim($value) : $value;
        }
        return $data;
    }

    /** @return string|null pesan error, atau null bila valid */
    protected function validate(array $data): ?string
    {
        foreach ($this->required as $field => $label) {
            if (($data[$field] ?? '') === '') {
                return $label . ' wajib diisi.';
            }
        }
        return null;
    }

    protected function dbError(PDOException $e, bool $onDelete = false): string
    {
        if ((string) $e->getCode() === '23000') {
            if ($onDelete) {
                return 'Data tidak dapat dihapus karena masih dipakai oleh data lain (relasi Foreign Key).';
            }
            if (stripos($e->getMessage(), 'Duplicate') !== false) {
                return 'Data sudah terdaftar (nilai duplikat).';
            }
            return 'Data yang dipilih tidak valid atau melanggar relasi antar tabel.';
        }
        return 'Terjadi kesalahan pada database. Silakan coba lagi.';
    }
}
