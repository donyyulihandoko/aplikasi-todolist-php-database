<?php
require_once __DIR__ . "/../Model/TodoList.php";
require_once __DIR__ . "/../BussinesLogic/ShowTodoList.php";
require_once __DIR__ . "/../Helper/Input.php";
require_once __DIR__ . "/../View/ViewAddTodoList.php";
require_once __DIR__ . "/../View/ViewRemoveTodoList.php";

function viewShowTodolist()
{
    while (true) {
        showTodoList();
        echo "Pilihan 1 : Tambah Data" . PHP_EOL;
        echo "Pilihan 2 : Hapus Data" . PHP_EOL;
        echo "Pilihan x: Keluar" . PHP_EOL;

        $pilihan = input("Pilihan");

        if ($pilihan == 1) {
            viewAddTodolist();
        } else if ($pilihan == 2) {
            viewRemoveTodolist();
        } else if ($pilihan == "x") {
            break;
        } else {
            echo "Pilihan Tidak Dimengerti" . PHP_EOL;
        }
    }
}
