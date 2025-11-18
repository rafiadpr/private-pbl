<?php
// require_once __DIR__ . '/../config/database.php';

// class AuthController {
//     private $conn;

//     public function __construct() {
//         $this->conn = connectDB();
//     }

//     public function login($email, $password) {
//         $sql = "SELECT * FROM users WHERE email = $1 LIMIT 1";
//         $result = pg_query_params($this->conn, $sql, [$email]);

//         if ($row = pg_fetch_assoc($result)) {
//             if (password_verify($password, $row['password'])) {

//                 // log activity
//                 pg_query_params($this->conn, 
//                     "SELECT sp_log_activity($1,$2,$3)", 
//                     [$row['id'], 'Login', 'Halaman Admin']
//                 );

//                 return $row;
//             }
//         }
//         return false;
//     }

//     public function logout($user_id) {
//         pg_query_params($this->conn, 
//             "SELECT sp_log_activity($1,$2,$3)", 
//             [$user_id, 'Logout', 'Keluar sistem']
//         );
//     }
// }
