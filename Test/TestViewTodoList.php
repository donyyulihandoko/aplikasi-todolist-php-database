<?php
require_once "../View/ViewShowTodoList.php";
require_once "../BussinesLogic/AddTodoList.php";

addTodoList("Belajar PHP Dasar");
addTodoList("Belajar PHP OOP");
addTodoList("Belajar PHP Web");
addTodoList("Belajar PHP Database");
addTodoList("Belajar PHP Unit Test");
viewShowTodolist();
