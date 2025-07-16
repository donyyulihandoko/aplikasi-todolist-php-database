<?php
require_once __DIR__ . "/Model/TodoList.php";
require_once __DIR__ .  "/BussinesLogic/ShowTodoList.php";
require_once __DIR__ . "/BussinesLogic/AddTodoList.php";
require_once __DIR__ . "/BussinesLogic/RemoveTodoList.php";
require_once __DIR__ . "/View/ViewShowTodolist.php";
require_once __DIR__ . "/View/ViewAddTodoList.php";
require_once __DIR__ . "/View/ViewRemoveTodoList.php";



echo "Aplikasi TodoList" . PHP_EOL;
viewShowTodolist();
