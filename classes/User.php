<?php

require_once __DIR__ . "/../config/Database.php";
require_once __DIR__ . "/../config/Mail.php";

class User extends Database
{

    public function __construct()
    {
        $this->conn = $this->connect();
    }

    public function register($name, $student_id, $department, $email, $phone, $password)
    {
        // Email Check
        $check = $this->conn->prepare("SELECT id FROM users WHERE email = ?");
        $check->bind_param("s", $email);
        $check->execute();
        $result = $check->get_result();

        if($result->num_rows > 0)
        {
            return "email_exists";
        }

         // Student ID Check
        $checkStudent = $this->conn->prepare("SELECT id FROM users WHERE student_id = ?");
        $checkStudent->bind_param("s", $student_id);
        $checkStudent->execute();
        $studentResult = $checkStudent->get_result();

    if($studentResult->num_rows > 0)
    {
        return "student_exists";
    }

    // Password Validation
    if(strlen($password) < 8)
    {
        return "password_length";
    }

    if(!preg_match('/[A-Z]/', $password))
    {
        return "password_upper";
    }

    if(!preg_match('/[a-z]/', $password))
    {
        return "password_lower";
    }

    if(!preg_match('/[0-9]/', $password))
    {
        return "password_number";
    }
        $password = password_hash($password, PASSWORD_DEFAULT);

        $sql = "INSERT INTO users(name, student_id, department, email, phone, password)
                VALUES (?, ?, ?, ?, ?, ?)";

        $stmt = $this->conn->prepare($sql);

        $stmt->bind_param(
            "ssssss",
            $name,
            $student_id,
            $department,
            $email,
            $phone,
            $password
        );

        return $stmt->execute();
    }

    public function login($email, $password) 
    {
        $sql = "SELECT * FROM users WHERE email = ?";

        $stmt = $this->conn->prepare($sql);

        $stmt->bind_param("s", $email);

        $stmt->execute();

        $result = $stmt->get_result();


        if($result->num_rows == 1)
        {
            $user = $result->fetch_assoc();

            if(password_verify($password, $user['password']))
            {
                 return $user;
             }
            // else
            // {
            //     echo "Password Wrong<br>";
            // }
        }
        else
        {
            echo "Email Not Found<br>";
        }

        return false;
    }

    public function sendOTP($email)
{
    $check = $this->conn->prepare(
        "SELECT * FROM users WHERE email=?"
    );

    $check->bind_param("s",$email);

    $check->execute();

    $result = $check->get_result();

    if($result->num_rows==0)
    {
        return "email_not_found";
    }

    $otp = rand(100000,999999);

    $expire = date(
        "Y-m-d H:i:s",
        strtotime("+5 minutes")
    );

    $update = $this->conn->prepare(
        "UPDATE users
         SET otp=?, otp_expire=?
         WHERE email=?"
    );

    $update->bind_param(
        "sss",
        $otp,
        $expire,
        $email
    );

    $update->execute();


    $mail = getMailer();

$mail->addAddress($email);

$mail->isHTML(true);

$mail->Subject = "CampusHub Password Reset OTP";

$mail->Body = "
<h2>CampusHub</h2>

<p>Your Password Reset OTP is:</p>

<h1>$otp</h1>

<p>This OTP will expire in 5 minutes.</p>
";

$mail->send();

return "success";
}


public function sendVerificationOTP($email)
{
    $otp = rand(100000,999999);

    $expire = date(
        "Y-m-d H:i:s",
        strtotime("+5 minutes")
    );

    $sql = "UPDATE users
            SET otp=?, otp_expire=?
            WHERE email=?";

    $stmt = $this->conn->prepare($sql);

    $stmt->bind_param(
        "sss",
        $otp,
        $expire,
        $email
    );

    $stmt->execute();

    $mail = getMailer();

    $mail->addAddress($email);

    $mail->isHTML(true);

    $mail->Subject = "CampusHub Email Verification";

    $mail->Body = "
    <h2>Welcome to CampusHub</h2>

    <p>Your Verification OTP is:</p>

    <h1>$otp</h1>

    <p>This OTP is valid for 5 minutes.</p>
    ";

    $mail->send();

    return true;
}

public function verifyOTP($email,$otp)
{
    $sql = "SELECT * FROM users
            WHERE email=?
            AND otp=?
            AND otp_expire>=NOW()";

    $stmt = $this->conn->prepare($sql);

    $stmt->bind_param(
        "ss",
        $email,
        $otp
    );

    $stmt->execute();


    $result = $stmt->get_result();

    if($result->num_rows==1)
    {
        return "success";
    }

    return "failed";
}

public function resetPassword($email, $password)
{
    $password = password_hash($password, PASSWORD_DEFAULT);

    $sql = "UPDATE users
            SET password=?,
                otp=NULL,
                otp_expire=NULL
            WHERE email=?";

    $stmt = $this->conn->prepare($sql);

    $stmt->bind_param(
        "ss",
        $password,
        $email
    );

    if($stmt->execute())
    {
        return "success";
    }

    return "failed";
}


}