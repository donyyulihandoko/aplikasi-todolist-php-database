<?php
require_once "../BussinesLogic/AddTodoList.php";
require_once "../Model/TodoList.php";

addTodoList("Dony");
addTodoList("Yuli");
addTodoList("Handoko");

var_dump($todoList);
