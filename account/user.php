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
            $this->token = bin2hex(random_bytes(16));

            $stmt = $this->connection->prepare(
                "INSERT INTO users (email, password, token, is_active) VALUES (?, ?, ?, 0)"
            );
            $stmt->bind_param("sss", $this->email, $this->password_hash, $this->token);

            try {
                $stmt->execute();
                return true;
            } catch (mysqli_sql_exception $e) {
                if ($e->getCode() === 1062) {   // duplicate entry
                    return false;
                }
                throw $e;                        // anything else is a real error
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