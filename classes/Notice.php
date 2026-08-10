<?php

require_once __DIR__ . "/../config/Database.php";

class Notice extends Database
{
    public function __construct()
    {
        $this->conn = $this->connect();
    }


    // ---------- CREATE ----------
    public function create($title, $description, $department, $file, $posted_by)
    {
        $sql = "INSERT INTO notices (title, description, department, file, posted_by)
                VALUES (?, ?, ?, ?, ?)";

        $stmt = $this->conn->prepare($sql);

        $stmt->bind_param("ssssi", $title, $description, $department, $file, $posted_by);

        return $stmt->execute();
    }


    // READ ALL - search + filter + sort
    public function getAll($search = "", $department = "", $sort = "newest")
    {
        // WHERE 1=1 is always true, so every filter below can start with AND
        $sql = "SELECT notices.*, users.name AS posted_by_name
                FROM notices
                LEFT JOIN users ON notices.posted_by = users.id
                WHERE 1=1";

        if ($search != "") {
            $sql .= " AND (notices.title LIKE ? OR notices.description LIKE ?)";
        }

        if ($department != "") {
            $sql .= " AND notices.department = ?";
        }

        if ($sort == "oldest") {
            $sql .= " ORDER BY notices.created_at ASC";
        } else {
            $sql .= " ORDER BY notices.created_at DESC";
        }

        $stmt = $this->conn->prepare($sql);

        // bind only the filters that were used
        if ($search != "" && $department != "") {
            $like = "%" . $search . "%";
            $stmt->bind_param("sss", $like, $like, $department);
        } elseif ($search != "") {
            $like = "%" . $search . "%";
            $stmt->bind_param("ss", $like, $like);
        } elseif ($department != "") {
            $stmt->bind_param("s", $department);
        }

        $stmt->execute();

        return $stmt->get_result();
    }


    // ---------- READ ONE ----------
    public function getById($id)
    {
        $stmt = $this->conn->prepare("SELECT * FROM notices WHERE id = ?");

        $stmt->bind_param("i", $id);

        $stmt->execute();

        return $stmt->get_result()->fetch_assoc();
    }


    // ---------- UPDATE ----------
    public function update($id, $title, $description, $department, $file)
    {
        $sql = "UPDATE notices
                SET title = ?, description = ?, department = ?, file = ?
                WHERE id = ?";

        $stmt = $this->conn->prepare($sql);

        $stmt->bind_param("ssssi", $title, $description, $department, $file, $id);

        return $stmt->execute();
    }


    // ---------- DELETE ----------
    public function delete($id)
    {
        $stmt = $this->conn->prepare("DELETE FROM notices WHERE id = ?");

        $stmt->bind_param("i", $id);

        return $stmt->execute();
    }


    // for the dashboard
    public function countAll()
    {
        $row = $this->conn->query("SELECT COUNT(*) AS total FROM notices")->fetch_assoc();

        return $row['total'];
    }


    // newest few notices
    public function getLatest($limit = 5)
    {
        $stmt = $this->conn->prepare(
            "SELECT * FROM notices ORDER BY created_at DESC LIMIT ?"
        );

        $stmt->bind_param("i", $limit);

        $stmt->execute();

        return $stmt->get_result();
    }
}
