<?php
require_once "../Model/TodoList.php";
require_once "../BussinesLogic/AddTodoList.php";
require_once "../BussinesLogic/ShowTodoList.php";
// require_once "../View/ViewShowTodoList.php";
require_once "../View/ViewRemoveTodoList.php";

addTodoList("Belajar PHP Dasar");
addTodoList("Belajar PHP OOP");
addTodoList("Belajar PHP Web");
addTodoList("Belajar PHP Database");
addTodoList("Belajar PHP Unit Test");
showTodolist();
viewRemoveTodolist();
showTodolist();
viewRemoveTodolist();
showTodolist();
