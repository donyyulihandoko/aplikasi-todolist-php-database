<?php
require_once __DIR__ . "/../Helper/Input.php";
require_once __DIR__ . "/../BussinesLogic/RemoveTodoList.php";
function viewRemoveTodolist()
{
    echo "Menghapus TodoList" . PHP_EOL;
    $pilihan = input('Hapus Nomor (x untuk batal)');
    if ($pilihan == 'x') {
        "Batal Menghapus Data" . PHP_EOL;
    } else {
        $success = removeTodoList($pilihan);

        if ($success) {
            echo "Sukses Menghapus Data Dengan Nomor $pilihan" . PHP_EOL;
        } else {
            echo "Gagal Menghapus Data $pilihan" . PHP_EOL;
        }
    }
}
