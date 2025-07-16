<?php
require_once __DIR__ . "/../Model/TodoList.php";
require_once __DIR__ . "/../BussinesLogic/AddTodoList.php";
require_once __DIR__ . "/../Helper/Input.php";

function viewAddTodolist()
{
    echo "Menambah Todo";
    $todo = input("Todo (x untuk batal)");
    if ($todo == 'x') {
        echo "Batal Menambah Todo" . PHP_EOL;
    } else {
        addTodoList($todo);
    }
}
