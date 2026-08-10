<?php

require_once __DIR__ . "/../config/Database.php";

class Club extends Database
{
    public function __construct()
    {
        $this->conn = $this->connect();
    }


    // ---------- club crud ----------

    public function create($name, $description, $club_type, $logo, $leader_id)
    {
        // leader_id can be empty if no leader chosen yet
        $leader_id = ($leader_id == 0) ? null : $leader_id;

        $sql = "INSERT INTO clubs (name, description, club_type, logo, leader_id)
                VALUES (?, ?, ?, ?, ?)";

        $stmt = $this->conn->prepare($sql);

        $stmt->bind_param("ssssi", $name, $description, $club_type, $logo, $leader_id);

        return $stmt->execute();
    }


    public function getAll($search = "", $club_type = "")
    {
        $sql = "SELECT clubs.*, users.name AS leader_name
                FROM clubs
                LEFT JOIN users ON clubs.leader_id = users.id
                WHERE 1=1";

        if ($search != "") {
            $sql .= " AND (clubs.name LIKE ? OR clubs.description LIKE ?)";
        }

        if ($club_type != "") {
            $sql .= " AND clubs.club_type = ?";
        }

        $sql .= " ORDER BY clubs.name ASC";

        $stmt = $this->conn->prepare($sql);

        if ($search != "" && $club_type != "") {
            $like = "%" . $search . "%";
            $stmt->bind_param("sss", $like, $like, $club_type);
        } elseif ($search != "") {
            $like = "%" . $search . "%";
            $stmt->bind_param("ss", $like, $like);
        } elseif ($club_type != "") {
            $stmt->bind_param("s", $club_type);
        }

        $stmt->execute();

        return $stmt->get_result();
    }


    public function getById($id)
    {
        $sql = "SELECT clubs.*, users.name AS leader_name
                FROM clubs
                LEFT JOIN users ON clubs.leader_id = users.id
                WHERE clubs.id = ?";

        $stmt = $this->conn->prepare($sql);

        $stmt->bind_param("i", $id);

        $stmt->execute();

        return $stmt->get_result()->fetch_assoc();
    }


    public function update($id, $name, $description, $club_type, $logo, $leader_id)
    {
        $leader_id = ($leader_id == 0) ? null : $leader_id;

        $sql = "UPDATE clubs
                SET name = ?, description = ?, club_type = ?, logo = ?, leader_id = ?
                WHERE id = ?";

        $stmt = $this->conn->prepare($sql);

        $stmt->bind_param("ssssii", $name, $description, $club_type, $logo, $leader_id, $id);

        return $stmt->execute();
    }


    public function delete($id)
    {
        // members and announcements are removed automatically (ON DELETE CASCADE)
        $stmt = $this->conn->prepare("DELETE FROM clubs WHERE id = ?");

        $stmt->bind_param("i", $id);

        return $stmt->execute();
    }


    // ---------- members ----------

    // student asks to join, status starts as pending
    public function joinClub($club_id, $user_id)
    {
        // already asked before, so do not add another row
        if ($this->getMembership($club_id, $user_id)) {
            return "already";
        }

        $sql = "INSERT INTO club_members (club_id, user_id) VALUES (?, ?)";

        $stmt = $this->conn->prepare($sql);

        $stmt->bind_param("ii", $club_id, $user_id);

        if ($stmt->execute()) {
            return "success";
        }

        return "failed";
    }


    // returns the membership row, or null
    public function getMembership($club_id, $user_id)
    {
        $sql = "SELECT * FROM club_members WHERE club_id = ? AND user_id = ?";

        $stmt = $this->conn->prepare($sql);

        $stmt->bind_param("ii", $club_id, $user_id);

        $stmt->execute();

        return $stmt->get_result()->fetch_assoc();
    }


    // all members of a club
    public function getMembers($club_id, $status = "")
    {
        $sql = "SELECT club_members.*, users.name, users.student_id, users.department, users.email
                FROM club_members
                LEFT JOIN users ON club_members.user_id = users.id
                WHERE club_members.club_id = ?";

        if ($status != "") {
            $sql .= " AND club_members.status = ?";
        }

        $sql .= " ORDER BY users.name ASC";

        $stmt = $this->conn->prepare($sql);

        if ($status != "") {
            $stmt->bind_param("is", $club_id, $status);
        } else {
            $stmt->bind_param("i", $club_id);
        }

        $stmt->execute();

        return $stmt->get_result();
    }


    public function approveMember($member_id)
    {
        $stmt = $this->conn->prepare(
            "UPDATE club_members SET status = 'approved' WHERE id = ?"
        );

        $stmt->bind_param("i", $member_id);

        return $stmt->execute();
    }


    public function removeMember($member_id)
    {
        $stmt = $this->conn->prepare("DELETE FROM club_members WHERE id = ?");

        $stmt->bind_param("i", $member_id);

        return $stmt->execute();
    }


    // used to check the member really belongs to this club
    public function getMemberById($member_id)
    {
        $stmt = $this->conn->prepare("SELECT * FROM club_members WHERE id = ?");

        $stmt->bind_param("i", $member_id);

        $stmt->execute();

        return $stmt->get_result()->fetch_assoc();
    }


    public function countMembers($club_id)
    {
        $stmt = $this->conn->prepare(
            "SELECT COUNT(*) AS total FROM club_members WHERE club_id = ? AND status = 'approved'"
        );

        $stmt->bind_param("i", $club_id);

        $stmt->execute();

        return $stmt->get_result()->fetch_assoc()['total'];
    }


    // every club this student joined
    public function getClubsForUser($user_id)
    {
        $sql = "SELECT clubs.*, club_members.status AS my_status
                FROM club_members
                INNER JOIN clubs ON club_members.club_id = clubs.id
                WHERE club_members.user_id = ?
                ORDER BY clubs.name ASC";

        $stmt = $this->conn->prepare($sql);

        $stmt->bind_param("i", $user_id);

        $stmt->execute();

        return $stmt->get_result();
    }


    // the club this user leads
    public function getClubByLeader($user_id)
    {
        $stmt = $this->conn->prepare("SELECT * FROM clubs WHERE leader_id = ?");

        $stmt->bind_param("i", $user_id);

        $stmt->execute();

        return $stmt->get_result()->fetch_assoc();
    }


    // ---------- announcements ----------

    public function addAnnouncement($club_id, $title, $message)
    {
        $sql = "INSERT INTO club_announcements (club_id, title, message) VALUES (?, ?, ?)";

        $stmt = $this->conn->prepare($sql);

        $stmt->bind_param("iss", $club_id, $title, $message);

        return $stmt->execute();
    }


    public function getAnnouncements($club_id)
    {
        $stmt = $this->conn->prepare(
            "SELECT * FROM club_announcements WHERE club_id = ? ORDER BY created_at DESC"
        );

        $stmt->bind_param("i", $club_id);

        $stmt->execute();

        return $stmt->get_result();
    }


    public function deleteAnnouncement($id)
    {
        $stmt = $this->conn->prepare("DELETE FROM club_announcements WHERE id = ?");

        $stmt->bind_param("i", $id);

        return $stmt->execute();
    }


    public function getAnnouncementById($id)
    {
        $stmt = $this->conn->prepare("SELECT * FROM club_announcements WHERE id = ?");

        $stmt->bind_param("i", $id);

        $stmt->execute();

        return $stmt->get_result()->fetch_assoc();
    }


    public function countAll()
    {
        $row = $this->conn->query("SELECT COUNT(*) AS total FROM clubs")->fetch_assoc();

        return $row['total'];
    }
}
