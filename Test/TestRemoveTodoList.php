<?php
require_once "../Model/TodoList.php";
require_once "../BussinesLogic/ShowTodoList.php";
require_once "../BussinesLogic/AddTodoList.php";
require_once "../BussinesLogic/RemoveTodoList.php";

addTodoList("Belajar PHP Dasar");
addTodoList("Belajar PHP OOP");
addTodoList("Belajar PHP Web");
addTodoList("Belajar PHP Database");
addTodoList("Belajar PHP Unit Test");

showTodoList();
removeTodoList(3);
showTodoList();
$succes = removeTodoList(9);
var_dump($succes);
