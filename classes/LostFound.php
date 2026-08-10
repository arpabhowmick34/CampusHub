<?php

require_once __DIR__ . "/../config/Database.php";

class LostFound extends Database
{
    public function __construct()
    {
        $this->conn = $this->connect();
    }


    // ---------- CREATE ----------
    public function create($user_id, $item_name, $description, $type, $location, $item_date, $image)
    {
        $sql = "INSERT INTO lost_found
                (user_id, item_name, description, type, location, item_date, image)
                VALUES (?, ?, ?, ?, ?, ?, ?)";

        $stmt = $this->conn->prepare($sql);

        $stmt->bind_param(
            "issssss",
            $user_id, $item_name, $description, $type, $location, $item_date, $image
        );

        return $stmt->execute();
    }


    // READ ALL - search + filter
    public function getAll($search = "", $type = "", $status = "")
    {
        $sql = "SELECT lost_found.*, users.name AS owner_name, users.phone AS owner_phone
                FROM lost_found
                LEFT JOIN users ON lost_found.user_id = users.id
                WHERE 1=1";

        if ($search != "") {
            $sql .= " AND (lost_found.item_name LIKE ? OR lost_found.description LIKE ? OR lost_found.location LIKE ?)";
        }

        if ($type != "") {
            $sql .= " AND lost_found.type = ?";
        }

        if ($status != "") {
            $sql .= " AND lost_found.status = ?";
        }

        $sql .= " ORDER BY lost_found.created_at DESC";

        $stmt = $this->conn->prepare($sql);

        $like = "%" . $search . "%";

        if ($search != "" && $type != "" && $status != "") {
            $stmt->bind_param("sssss", $like, $like, $like, $type, $status);
        } elseif ($search != "" && $type != "") {
            $stmt->bind_param("ssss", $like, $like, $like, $type);
        } elseif ($search != "" && $status != "") {
            $stmt->bind_param("ssss", $like, $like, $like, $status);
        } elseif ($type != "" && $status != "") {
            $stmt->bind_param("ss", $type, $status);
        } elseif ($search != "") {
            $stmt->bind_param("sss", $like, $like, $like);
        } elseif ($type != "") {
            $stmt->bind_param("s", $type);
        } elseif ($status != "") {
            $stmt->bind_param("s", $status);
        }

        $stmt->execute();

        return $stmt->get_result();
    }


    // ---------- READ ONE ----------
    public function getById($id)
    {
        $sql = "SELECT lost_found.*, users.name AS owner_name, users.phone AS owner_phone, users.email AS owner_email
                FROM lost_found
                LEFT JOIN users ON lost_found.user_id = users.id
                WHERE lost_found.id = ?";

        $stmt = $this->conn->prepare($sql);

        $stmt->bind_param("i", $id);

        $stmt->execute();

        return $stmt->get_result()->fetch_assoc();
    }


    // ---------- UPDATE ----------
    public function update($id, $item_name, $description, $type, $location, $item_date, $image)
    {
        $sql = "UPDATE lost_found
                SET item_name = ?, description = ?, type = ?, location = ?, item_date = ?, image = ?
                WHERE id = ?";

        $stmt = $this->conn->prepare($sql);

        $stmt->bind_param(
            "ssssssi",
            $item_name, $description, $type, $location, $item_date, $image, $id
        );

        return $stmt->execute();
    }


    // ---------- DELETE ----------
    public function delete($id)
    {
        $stmt = $this->conn->prepare("DELETE FROM lost_found WHERE id = ?");

        $stmt->bind_param("i", $id);

        return $stmt->execute();
    }


    // the person who posted it marks it claimed
    public function markClaimed($id)
    {
        $stmt = $this->conn->prepare("UPDATE lost_found SET status = 'claimed' WHERE id = ?");

        $stmt->bind_param("i", $id);

        return $stmt->execute();
    }


    public function countOpen()
    {
        $row = $this->conn->query("SELECT COUNT(*) AS total FROM lost_found WHERE status = 'open'")
                          ->fetch_assoc();

        return $row['total'];
    }


    public function countAll()
    {
        $row = $this->conn->query("SELECT COUNT(*) AS total FROM lost_found")->fetch_assoc();

        return $row['total'];
    }
}
