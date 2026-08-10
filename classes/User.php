<?php

require_once __DIR__ . "/../config/Database.php";
require_once __DIR__ . "/../config/Mail.php";

class User extends Database
{
    public function __construct()
    {
        $this->conn = $this->connect();
    }


    // ---------- small helpers ----------

    public function emailExists($email)
    {
        $stmt = $this->conn->prepare("SELECT id FROM users WHERE email = ?");

        $stmt->bind_param("s", $email);

        $stmt->execute();

        return $stmt->get_result()->num_rows > 0;
    }


    public function studentIdExists($student_id)
    {
        $stmt = $this->conn->prepare("SELECT id FROM users WHERE student_id = ?");

        $stmt->bind_param("s", $student_id);

        $stmt->execute();

        return $stmt->get_result()->num_rows > 0;
    }


    // password rules kept in one place so register and reset both use them
    public function validatePassword($password)
    {
        if (strlen($password) < 8) {
            return "password_length";
        }

        if (!preg_match('/[A-Z]/', $password)) {
            return "password_upper";
        }

        if (!preg_match('/[a-z]/', $password)) {
            return "password_lower";
        }

        if (!preg_match('/[0-9]/', $password)) {
            return "password_number";
        }

        return "ok";
    }


    // turns an error word into a message
    public function errorMessage($code)
    {
        $messages = array(
            "empty_field"     => "Please fill in every field.",
            "invalid_email"   => "Please enter a valid email address.",
            "too_long"        => "One of the fields is too long.",
            "email_exists"    => "This email is already registered.",
            "student_exists"  => "This Student ID is already registered.",
            "password_length" => "Password must be at least 8 characters.",
            "password_upper"  => "Password must contain at least one uppercase letter.",
            "password_lower"  => "Password must contain at least one lowercase letter.",
            "password_number" => "Password must contain at least one number.",
            "email_not_found" => "No account found with that email.",
            "wrong_current"   => "Your current password is not correct.",
            "invalid"         => "Invalid email or password.",
            "mail_failed"     => "Could not send the email. Check your internet connection."
        );

        if (isset($messages[$code])) {
            return $messages[$code];
        }

        return "Something went wrong. Please try again.";
    }


    // ---------- register ----------
    public function register($name, $student_id, $department, $email, $phone, $password)
    {
        // the browser checks these too, but a user can skip the browser
        if ($name == "" || $student_id == "" || $department == "" || $email == "" || $phone == "") {
            return "empty_field";
        }

        // is it really an email address?
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return "invalid_email";
        }

        if (strlen($name) > 100 || strlen($email) > 150 || strlen($student_id) > 30) {
            return "too_long";
        }

        if ($this->emailExists($email)) {
            return "email_exists";
        }

        if ($this->studentIdExists($student_id)) {
            return "student_exists";
        }

        $check = $this->validatePassword($password);

        if ($check != "ok") {
            return $check;
        }

        $hashed = password_hash($password, PASSWORD_DEFAULT);

        $sql = "INSERT INTO users (name, student_id, department, email, phone, password, role)
                VALUES (?, ?, ?, ?, ?, ?, 'student')";

        $stmt = $this->conn->prepare($sql);

        $stmt->bind_param(
            "ssssss",
            $name,
            $student_id,
            $department,
            $email,
            $phone,
            $hashed
        );

        return $stmt->execute();
    }


    // ---------- login ----------
    // returns the user row if ok, or "invalid"
    // the class does not echo anything, the view shows the message
    public function login($email, $password)
    {
        $stmt = $this->conn->prepare("SELECT * FROM users WHERE email = ?");

        $stmt->bind_param("s", $email);

        $stmt->execute();

        $result = $stmt->get_result();

        if ($result->num_rows != 1) {
            return "invalid";
        }

        $user = $result->fetch_assoc();

        if (!password_verify($password, $user['password'])) {
            return "invalid";
        }

        return $user;
    }


    // ---------- otp for forgot password ----------
    // saves a new 6 digit code on the user row
    private function createOTP($email)
    {
        $otp = rand(100000, 999999);

        $expire = date("Y-m-d H:i:s", strtotime("+5 minutes"));

        $sql = "UPDATE users SET otp = ?, otp_expire = ? WHERE email = ?";

        $stmt = $this->conn->prepare($sql);

        $stmt->bind_param("sss", $otp, $expire, $email);

        $stmt->execute();

        return $otp;
    }


    // used by forgot_password.php
    public function sendOTP($email)
    {
        if (!$this->emailExists($email)) {
            return "email_not_found";
        }

        $otp = $this->createOTP($email);

        $sent = sendOtpMail(
            $email,
            "CampusHub Password Reset OTP",
            "Your password reset code is:",
            $otp
        );

        if (!$sent) {
            return "mail_failed";
        }

        return "success";
    }


    // used by verify_otp.php
    public function verifyOTP($email, $otp)
    {
        $sql = "SELECT id FROM users
                WHERE email = ?
                AND otp = ?
                AND otp_expire >= NOW()";

        $stmt = $this->conn->prepare($sql);

        $stmt->bind_param("ss", $email, $otp);

        $stmt->execute();

        if ($stmt->get_result()->num_rows == 1) {
            return "success";
        }

        return "failed";
    }



    // ---------- reset password ----------
    public function resetPassword($email, $password)
    {
        // same password rules as registration
        $check = $this->validatePassword($password);

        if ($check != "ok") {
            return $check;
        }

        $hashed = password_hash($password, PASSWORD_DEFAULT);

        $sql = "UPDATE users
                SET password = ?, otp = NULL, otp_expire = NULL
                WHERE email = ?";

        $stmt = $this->conn->prepare($sql);

        $stmt->bind_param("ss", $hashed, $email);

        if ($stmt->execute()) {
            return "success";
        }

        return "failed";
    }


    // ---------- profile ----------

    public function getProfile($id)
    {
        $stmt = $this->conn->prepare("SELECT * FROM users WHERE id = ?");

        $stmt->bind_param("i", $id);

        $stmt->execute();

        return $stmt->get_result()->fetch_assoc();
    }


    public function updateProfile($id, $name, $department, $phone)
    {
        $sql = "UPDATE users
                SET name = ?, department = ?, phone = ?
                WHERE id = ?";

        $stmt = $this->conn->prepare($sql);

        $stmt->bind_param("sssi", $name, $department, $phone, $id);

        if ($stmt->execute()) {
            return "success";
        }

        return "failed";
    }


    public function updateProfileImage($id, $fileName)
    {
        $sql = "UPDATE users SET profile_image = ? WHERE id = ?";

        $stmt = $this->conn->prepare($sql);

        $stmt->bind_param("si", $fileName, $id);

        return $stmt->execute();
    }


    // clears the photo column, back to the letter avatar
    public function removeProfileImage($id)
    {
        $sql = "UPDATE users SET profile_image = NULL WHERE id = ?";

        $stmt = $this->conn->prepare($sql);

        $stmt->bind_param("i", $id);

        return $stmt->execute();
    }


    public function changePassword($id, $currentPassword, $newPassword)
    {
        $user = $this->getProfile($id);

        if (!password_verify($currentPassword, $user['password'])) {
            return "wrong_current";
        }

        $check = $this->validatePassword($newPassword);

        if ($check != "ok") {
            return $check;
        }

        $hashed = password_hash($newPassword, PASSWORD_DEFAULT);

        $sql = "UPDATE users SET password = ? WHERE id = ?";

        $stmt = $this->conn->prepare($sql);

        $stmt->bind_param("si", $hashed, $id);

        if ($stmt->execute()) {
            return "success";
        }

        return "failed";
    }


    // ---------- admin: users and roles ----------

    public function getAllUsers($search = "", $role = "")
    {
        $sql = "SELECT * FROM users WHERE 1=1";

        if ($search != "") {
            $sql .= " AND (name LIKE ? OR email LIKE ? OR student_id LIKE ?)";
        }

        if ($role != "") {
            $sql .= " AND role = ?";
        }

        $sql .= " ORDER BY name ASC";

        $stmt = $this->conn->prepare($sql);

        $like = "%" . $search . "%";

        if ($search != "" && $role != "") {
            $stmt->bind_param("ssss", $like, $like, $like, $role);
        } elseif ($search != "") {
            $stmt->bind_param("sss", $like, $like, $like);
        } elseif ($role != "") {
            $stmt->bind_param("s", $role);
        }

        $stmt->execute();

        return $stmt->get_result();
    }


    public function setRole($id, $role)
    {
        // only these three roles are allowed
        if (!in_array($role, array("student", "club_leader", "admin"))) {
            return false;
        }

        $stmt = $this->conn->prepare("UPDATE users SET role = ? WHERE id = ?");

        $stmt->bind_param("si", $role, $id);

        return $stmt->execute();
    }


    // ---------- counts for the dashboard ----------
    public function countUsers()
    {
        $result = $this->conn->query("SELECT COUNT(*) AS total FROM users");

        $row = $result->fetch_assoc();

        return $row['total'];
    }


    public function countByRole($role)
    {
        $stmt = $this->conn->prepare("SELECT COUNT(*) AS total FROM users WHERE role = ?");

        $stmt->bind_param("s", $role);

        $stmt->execute();

        return $stmt->get_result()->fetch_assoc()['total'];
    }


    // newest few accounts
    public function getLatest($limit = 5)
    {
        $stmt = $this->conn->prepare(
            "SELECT * FROM users ORDER BY created_at DESC LIMIT ?"
        );

        $stmt->bind_param("i", $limit);

        $stmt->execute();

        return $stmt->get_result();
    }


    public function deleteUser($id)
    {
        // if the user has notices, complaints etc. MySQL will not delete them
        // and PHP 8 throws an error, so we catch it
        try {

            $stmt = $this->conn->prepare("DELETE FROM users WHERE id = ?");

            $stmt->bind_param("i", $id);

            if ($stmt->execute()) {
                return "success";
            }

            return "failed";

        } catch (mysqli_sql_exception $e) {

            return "has_data";
        }
    }
}
