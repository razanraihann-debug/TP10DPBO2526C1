<?php
class DashboardViewModel extends ViewModel
{
    public function index(): string
    {
        $buku       = new BukuModel();
        $kategori   = new KategoriModel();
        $penerbit   = new PenerbitModel();
        $anggota    = new AnggotaModel();
        $peminjaman = new PeminjamanModel();

        $recent = '';
        foreach ($peminjaman->getRecent(5) as $row) {
            $recent .= $this->render('dashboard/recent_row', [
                'nama_anggota'   => $row['nama_anggota'],
                'judul_buku'     => $row['judul_buku'],
                'tanggal_pinjam' => $row['tanggal_pinjam'],
                'status'         => $row['status'],
                'badge_class'    => $row['status'] === 'Dipinjam' ? 'badge-warn' : 'badge-ok',
            ]);
        }
        if ($recent === '') {
            $recent = $this->render('partials/empty', ['colspan' => 4]);
        }

        $content = $this->render('dashboard/index', [
            'total_buku'       => $buku->count(),
            'total_kategori'   => $kategori->count(),
            'total_penerbit'   => $penerbit->count(),
            'total_anggota'    => $anggota->count(),
            'total_peminjaman' => $peminjaman->count(),
            'sedang_dipinjam'  => $peminjaman->countByStatus('Dipinjam'),
        ], [
            'recent_rows' => $recent,
        ]);

        return $this->page($content, 'dashboard');
    }
}
