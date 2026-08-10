<?php

require_once __DIR__ . "/../config/Database.php";

class Complaint extends Database
{
    public function __construct()
    {
        $this->conn = $this->connect();
    }


    // ---------- CREATE ----------
    public function create($user_id, $title, $category, $description)
    {
        $sql = "INSERT INTO complaints (user_id, title, category, description)
                VALUES (?, ?, ?, ?)";

        $stmt = $this->conn->prepare($sql);

        $stmt->bind_param("isss", $user_id, $title, $category, $description);

        return $stmt->execute();
    }


    // READ ALL - admin sees every complaint
    public function getAll($search = "", $status = "", $category = "")
    {
        $sql = "SELECT complaints.*, users.name AS student_name, users.student_id
                FROM complaints
                LEFT JOIN users ON complaints.user_id = users.id
                WHERE 1=1";

        if ($search != "") {
            $sql .= " AND (complaints.title LIKE ? OR complaints.description LIKE ?)";
        }

        if ($status != "") {
            $sql .= " AND complaints.status = ?";
        }

        if ($category != "") {
            $sql .= " AND complaints.category = ?";
        }

        $sql .= " ORDER BY complaints.created_at DESC";

        $stmt = $this->conn->prepare($sql);

        $like = "%" . $search . "%";

        if ($search != "" && $status != "" && $category != "") {
            $stmt->bind_param("ssss", $like, $like, $status, $category);
        } elseif ($search != "" && $status != "") {
            $stmt->bind_param("sss", $like, $like, $status);
        } elseif ($search != "" && $category != "") {
            $stmt->bind_param("sss", $like, $like, $category);
        } elseif ($status != "" && $category != "") {
            $stmt->bind_param("ss", $status, $category);
        } elseif ($search != "") {
            $stmt->bind_param("ss", $like, $like);
        } elseif ($status != "") {
            $stmt->bind_param("s", $status);
        } elseif ($category != "") {
            $stmt->bind_param("s", $category);
        }

        $stmt->execute();

        return $stmt->get_result();
    }


    // only this student's own complaints
    public function getByUser($user_id, $status = "")
    {
        $sql = "SELECT * FROM complaints WHERE user_id = ?";

        if ($status != "") {
            $sql .= " AND status = ?";
        }

        $sql .= " ORDER BY created_at DESC";

        $stmt = $this->conn->prepare($sql);

        if ($status != "") {
            $stmt->bind_param("is", $user_id, $status);
        } else {
            $stmt->bind_param("i", $user_id);
        }

        $stmt->execute();

        return $stmt->get_result();
    }


    // ---------- READ ONE ----------
    public function getById($id)
    {
        $sql = "SELECT complaints.*, users.name AS student_name, users.student_id, users.email
                FROM complaints
                LEFT JOIN users ON complaints.user_id = users.id
                WHERE complaints.id = ?";

        $stmt = $this->conn->prepare($sql);

        $stmt->bind_param("i", $id);

        $stmt->execute();

        return $stmt->get_result()->fetch_assoc();
    }


    // student edits their own complaint
    public function update($id, $title, $category, $description)
    {
        $sql = "UPDATE complaints
                SET title = ?, category = ?, description = ?
                WHERE id = ?";

        $stmt = $this->conn->prepare($sql);

        $stmt->bind_param("sssi", $title, $category, $description, $id);

        return $stmt->execute();
    }


    // admin changes the status and replies
    public function updateStatus($id, $status, $response)
    {
        $sql = "UPDATE complaints
                SET status = ?, admin_response = ?
                WHERE id = ?";

        $stmt = $this->conn->prepare($sql);

        $stmt->bind_param("ssi", $status, $response, $id);

        return $stmt->execute();
    }


    // ---------- DELETE ----------
    public function delete($id)
    {
        $stmt = $this->conn->prepare("DELETE FROM complaints WHERE id = ?");

        $stmt->bind_param("i", $id);

        return $stmt->execute();
    }


    // bootstrap colour for the status badge
    public function statusColour($status)
    {
        if ($status == "pending")     return "warning";
        if ($status == "in_progress") return "info";
        if ($status == "resolved")    return "success";

        return "secondary";
    }


    // in_progress -> In Progress
    public function statusLabel($status)
    {
        return ucwords(str_replace("_", " ", $status));
    }


    public function countByStatus($status)
    {
        $stmt = $this->conn->prepare("SELECT COUNT(*) AS total FROM complaints WHERE status = ?");

        $stmt->bind_param("s", $status);

        $stmt->execute();

        return $stmt->get_result()->fetch_assoc()['total'];
    }


    public function countAll()
    {
        $row = $this->conn->query("SELECT COUNT(*) AS total FROM complaints")->fetch_assoc();

        return $row['total'];
    }


    // newest few complaints
    public function getLatest($limit = 5)
    {
        $sql = "SELECT complaints.*, users.name AS student_name
                FROM complaints
                LEFT JOIN users ON complaints.user_id = users.id
                ORDER BY complaints.created_at DESC
                LIMIT ?";

        $stmt = $this->conn->prepare($sql);

        $stmt->bind_param("i", $limit);

        $stmt->execute();

        return $stmt->get_result();
    }


    // how many of this student's complaints are still open
    public function countOpenByUser($user_id)
    {
        $stmt = $this->conn->prepare(
            "SELECT COUNT(*) AS total FROM complaints
             WHERE user_id = ? AND status != 'resolved'"
        );

        $stmt->bind_param("i", $user_id);

        $stmt->execute();

        return $stmt->get_result()->fetch_assoc()['total'];
    }


    public function countByUser($user_id)
    {
        $stmt = $this->conn->prepare("SELECT COUNT(*) AS total FROM complaints WHERE user_id = ?");

        $stmt->bind_param("i", $user_id);

        $stmt->execute();

        return $stmt->get_result()->fetch_assoc()['total'];
    }
}
