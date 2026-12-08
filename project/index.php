<?php
/**
 * Front controller / router.
 * Alur MVVM:  index.php -> ViewModel -> Model (database)
 *                              |
 *                              +-> View (template .html murni, di-bind oleh ViewModel)
 *
 * URL: index.php?page=<halaman>&action=<aksi>
 *   action: index | create | edit | store | update | delete
 */
declare(strict_types=1);

session_start();

// ----- Autoload manual -----
require_once __DIR__ . '/config/Database.php';

foreach (['BaseModel', 'KategoriModel', 'PenerbitModel', 'AnggotaModel', 'BukuModel', 'PeminjamanModel'] as $file) {
    require_once __DIR__ . '/Models/' . $file . '.php';
}
foreach ([
    'ViewModel', 'CrudViewModel', 'ErrorViewModel', 'DashboardViewModel',
    'KategoriViewModel', 'PenerbitViewModel', 'AnggotaViewModel', 'BukuViewModel', 'PeminjamanViewModel',
] as $file) {
    require_once __DIR__ . '/ViewModels/' . $file . '.php';
}

// ----- Routing -----
const ROUTES = [
    'kategori'   => KategoriViewModel::class,
    'penerbit'   => PenerbitViewModel::class,
    'anggota'    => AnggotaViewModel::class,
    'buku'       => BukuViewModel::class,
    'peminjaman' => PeminjamanViewModel::class,
];

$page   = $_GET['page'] ?? 'dashboard';
$action = $_GET['action'] ?? 'index';
$isPost = $_SERVER['REQUEST_METHOD'] === 'POST';

try {
    if ($page === 'dashboard') {
        echo (new DashboardViewModel())->index();
        exit;
    }

    if (!is_string($page) || !isset(ROUTES[$page])) {
        http_response_code(404);
        echo (new ErrorViewModel())->show('Halaman tidak ditemukan', 'Halaman yang kamu cari tidak tersedia.');
        exit;
    }

    $class = ROUTES[$page];
    $vm = new $class();

    switch ($action) {
        case 'create':
            echo $vm->form();
            break;

        case 'edit':
            echo $vm->form((int) ($_GET['id'] ?? 0));
            break;

        case 'store':
        case 'update':
        case 'delete':
            if (!$isPost) {
                http_response_code(405);
                echo (new ErrorViewModel())->show('Metode tidak diizinkan', 'Aksi ini hanya dapat dilakukan lewat form.');
                break;
            }
            if ($action === 'store') {
                echo $vm->store($_POST);
            } elseif ($action === 'update') {
                echo $vm->update($_POST);
            } else {
                $vm->destroy($_POST);
            }
            break;

        case 'index':
        default:
            echo $vm->index();
            break;
    }
} catch (PDOException $e) {
    http_response_code(500);
    echo (new ErrorViewModel())->show(
        'Database tidak dapat diakses',
        'Pastikan MySQL berjalan, database "perpustakaan_db" sudah di-import, dan kredensial di config/Database.php benar.'
    );
} catch (Throwable $e) {
    http_response_code(500);
    echo (new ErrorViewModel())->show('Terjadi kesalahan', 'Silakan muat ulang halaman atau hubungi pengembang.');
}
