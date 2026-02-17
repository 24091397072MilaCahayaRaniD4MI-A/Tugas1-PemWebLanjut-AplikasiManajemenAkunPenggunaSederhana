<?php
/* ==========================================
   ABSTRACT CLASS : USER
========================================== */
abstract class User {

    protected $username;
    private $password; // Encapsulation (private)

    // Constructor
    public function __construct($username, $password) {
        $this->username = $username;
        $this->password = $password;
    }

    // Getter Username
    public function getUsername() {
        return $this->username;
    }

    // Setter Password
    public function setPassword($newPassword) {
        $this->password = $newPassword;
    }

    // Getter Password
    public function getPassword() {
        return $this->password;
    }

    // Method Login (memanggil getRole() -> Polymorphism)
    public function login($password) {
        if ($password === $this->password) {
            return $this->username . " login sebagai " . $this->getRole();
        } else {
            return "Password salah untuk " . $this->username;
        }
    }

    // Abstract Method (wajib dioverride)
    abstract public function getRole();
}

/* ==========================================
   CLASS ADMIN (Inheritance)
========================================== */
class Admin extends User {

    // Override Method (Polymorphism)
    public function getRole() {
        return "Admin";
    }

    // Method khusus Admin
    public function manageUser() {
        return "Admin " . $this->username . " sedang mengelola user.";
    }
}

/* ==========================================
   CLASS MEMBER (Inheritance)
========================================== */
class Member extends User {

    // Override Method (Polymorphism)
    public function getRole() {
        return "Member";
    }

    // Method khusus Member
    public function viewProfile() {
        return "Profil Member: " . $this->username;
    }
}

/* ==========================================
   SIMULASI PROGRAM
========================================== */

$admin  = new Admin("Mila", "123");
$member = new Member("Sasa", "111");
$member1 = new Member("Nabila", "222");
$member2 = new Member("Nur", "333");

echo "<h3>Simulasi Login</h3>";
echo $admin->login("123") . "<br>";
echo $member->login("111") . "<br>";
echo $member1->login("222") . "<br>";
echo $member2->login("333") . "<br>";

echo "<hr>";

echo "<h3>Manajemen Akun</h3>";
echo $admin->manageUser() . "<br>";
echo $member->viewProfile() . "<br>";
echo $member1->viewProfile() . "<br>";
echo $member2->viewProfile() . "<br>";
?>
