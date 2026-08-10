<?php

require_once __DIR__ . "/../config/Database.php";

class Material extends Database
{
    public function __construct()
    {
        $this->conn = $this->connect();
    }


    // ---------- CREATE ----------
    public function create($title, $subject, $department, $semester, $file_path, $uploaded_by)
    {
        $sql = "INSERT INTO materials (title, subject, department, semester, file_path, uploaded_by)
                VALUES (?, ?, ?, ?, ?, ?)";

        $stmt = $this->conn->prepare($sql);

        $stmt->bind_param("sssssi", $title, $subject, $department, $semester, $file_path, $uploaded_by);

        return $stmt->execute();
    }


    // READ ALL - search + filter + sort
    public function getAll($search = "", $department = "", $semester = "", $sort = "newest")
    {
        $sql = "SELECT materials.*, users.name AS uploader_name
                FROM materials
                LEFT JOIN users ON materials.uploaded_by = users.id
                WHERE 1=1";

        if ($search != "") {
            $sql .= " AND (materials.title LIKE ? OR materials.subject LIKE ?)";
        }

        if ($department != "") {
            $sql .= " AND materials.department = ?";
        }

        if ($semester != "") {
            $sql .= " AND materials.semester = ?";
        }

        if ($sort == "popular") {
            $sql .= " ORDER BY materials.download_count DESC";
        } else {
            $sql .= " ORDER BY materials.created_at DESC";
        }

        $stmt = $this->conn->prepare($sql);

        $like = "%" . $search . "%";

        if ($search != "" && $department != "" && $semester != "") {
            $stmt->bind_param("ssss", $like, $like, $department, $semester);
        } elseif ($search != "" && $department != "") {
            $stmt->bind_param("sss", $like, $like, $department);
        } elseif ($search != "" && $semester != "") {
            $stmt->bind_param("sss", $like, $like, $semester);
        } elseif ($department != "" && $semester != "") {
            $stmt->bind_param("ss", $department, $semester);
        } elseif ($search != "") {
            $stmt->bind_param("ss", $like, $like);
        } elseif ($department != "") {
            $stmt->bind_param("s", $department);
        } elseif ($semester != "") {
            $stmt->bind_param("s", $semester);
        }

        $stmt->execute();

        return $stmt->get_result();
    }


    // ---------- READ ONE ----------
    public function getById($id)
    {
        $stmt = $this->conn->prepare("SELECT * FROM materials WHERE id = ?");

        $stmt->bind_param("i", $id);

        $stmt->execute();

        return $stmt->get_result()->fetch_assoc();
    }


    // ---------- DELETE ----------
    public function delete($id)
    {
        $stmt = $this->conn->prepare("DELETE FROM materials WHERE id = ?");

        $stmt->bind_param("i", $id);

        return $stmt->execute();
    }


    // add 1 to the download count
    public function incrementDownload($id)
    {
        $stmt = $this->conn->prepare(
            "UPDATE materials SET download_count = download_count + 1 WHERE id = ?"
        );

        $stmt->bind_param("i", $id);

        return $stmt->execute();
    }


    public function countAll()
    {
        $row = $this->conn->query("SELECT COUNT(*) AS total FROM materials")->fetch_assoc();

        return $row['total'];
    }
}
