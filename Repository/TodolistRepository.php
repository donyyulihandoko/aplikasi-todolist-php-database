<?php

namespace Repository {

    use Entity\Todolist;

    interface TodolistRepository
    {
        public function save(Todolist $todo): void;

        public function remove(int $number);

        public function findAll(): array;
    }

    class TodolistRepositoryImpl implements TodolistRepository
    {

        public array $todolist = array();

        private \PDO $connection;

        public function __construct(\PDO $connection)
        {
            $this->connection = $connection;
        }


        public function save(Todolist $todo): void
        {

            // $number = sizeof($this->todolist) + 1;
            // $this->todolist[$number] = $todo;

            $sql = "INSERT INTO todolist(todo) VALUE (?)";
            $statement = $this->connection->prepare($sql);
            $statement->execute([$todo->getTodo()]);
        }

        public function remove(int $number): bool
        {
            // getdata by id
            $sql = "SELECT id FROM todolist WHERE id = ?";
            $statement = $this->connection->prepare($sql);
            $statement->execute([$number]);

            if ($statement->fetch()) {
                $sql = "DELETE FROM todolist WHERE id = ?";
                $statement = $this->connection->prepare($sql);
                $statement->execute([$number]);
                return true;
            } else {
                return false;
            }
        }

        public function findAll(): array
        {
            $sql = "SELECT id, todo FROM todolist";
            $statement = $this->connection->query($sql);
            $statement->execute();
            $result = [];
            foreach ($statement as $row) {
                $todolist = new Todolist();
                $todolist->setId($row['id']);
                $todolist->setTodo($row['todo']);

                $result[] = $todolist;
            }

            return $result;
        }
    }
}
