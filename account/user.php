<?php

    class User {
        public $email = "";
        public $password = "";
        public $password_hash = "";
        public $token = "";
        public $authenticated = false;
        private $connection;
        public $id = null;
        public $is_active = null;

        // assume that the email and password are UNSAFE
        function __construct($connection) {
        

            $this->connection = $connection;
        }

        function insert() {
            $this->token = md5(rand().time());
            $sql = "
            INSERT INTO users (
                    email,
                    password,
                    token,
                    is_active
                ) VALUES (
                    '{$this->email}',
                    '{$this->password_hash}',
                    '{$this->token}',
                    '0'
                )
            ";

            // Create mysql query
            $sqlQuery = $this->connection->query($sql);

            if(!$sqlQuery){
                // TODO: throw an exception here
                die("MySQL query failed!" . mysqli_error($this->connection));
            }
        }

        function authenticate() {
            $sql = "
                SELECT id, email, password, token, is_active
                FROM users
                WHERE email=\"{$this->email}\";
            ";

            $result = $this->connection->query($sql);
            if ($row = $result->fetch_assoc()) {

                if (password_verify($this->password, $row["password"])) {
                    $this->authenticated = true;
                    $this->token = $row["token"];   // <-- add this
                    $this->id    = $row["id"];
                    $this->is_active = $row["is_active"];      // <-- add this
                }
            }
        }

        function is_logged_in() {
            return $this->authenticated;
        }

        // SETTING DATA IN THE DATABASE

        function set_email($email) {
            $this->email = $email;
        }

        function set_password($password) {
            $this->password = $password;
            $this->password_hash = password_hash($password, PASSWORD_DEFAULT);
        }
    }

?>