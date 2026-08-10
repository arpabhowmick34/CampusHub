<?php

require_once __DIR__ . "/../config/Database.php";

class Bus extends Database
{
    public function __construct()
    {
        $this->conn = $this->connect();
    }


    // ---------- CREATE ----------
    public function create($route_name, $arrival, $departure, $bus_number, $driver_name, $bus_for, $is_temporary, $remarks)
    {
        // empty time box must be saved as NULL, not ""
        $arrival   = ($arrival   == "") ? null : $arrival;
        $departure = ($departure == "") ? null : $departure;

        $sql = "INSERT INTO bus_routes
                (route_name, arrival_time, departure_time, bus_number, driver_name, bus_for, is_temporary, remarks)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)";

        $stmt = $this->conn->prepare($sql);

        $stmt->bind_param(
            "ssssssis",
            $route_name, $arrival, $departure, $bus_number,
            $driver_name, $bus_for, $is_temporary, $remarks
        );

        return $stmt->execute();
    }


    // READ ALL - search + filter + sort
    // $search is a stop name. All stops are inside route_name so one LIKE finds them.
    public function getAll($search = "", $bus_for = "", $direction = "", $sort = "time")
    {
        $sql = "SELECT * FROM bus_routes WHERE 1=1";

        if ($search != "") {
            $sql .= " AND route_name LIKE ?";
        }

        if ($bus_for != "") {
            $sql .= " AND bus_for = ?";
        }

        // these two have no ? so nothing to bind
        if ($direction == "to_campus") {
            $sql .= " AND arrival_time IS NOT NULL";
        }

        if ($direction == "from_campus") {
            $sql .= " AND departure_time IS NOT NULL";
        }

        if ($sort == "departure") {
            // buses with no time go to the bottom
            $sql .= " ORDER BY departure_time IS NULL, departure_time ASC";
        } else {
            $sql .= " ORDER BY arrival_time IS NULL, arrival_time ASC";
        }

        $stmt = $this->conn->prepare($sql);

        if ($search != "" && $bus_for != "") {
            $like = "%" . $search . "%";
            $stmt->bind_param("ss", $like, $bus_for);
        } elseif ($search != "") {
            $like = "%" . $search . "%";
            $stmt->bind_param("s", $like);
        } elseif ($bus_for != "") {
            $stmt->bind_param("s", $bus_for);
        }

        $stmt->execute();

        return $stmt->get_result();
    }


    // ---------- READ ONE ----------
    public function getById($id)
    {
        $stmt = $this->conn->prepare("SELECT * FROM bus_routes WHERE id = ?");

        $stmt->bind_param("i", $id);

        $stmt->execute();

        return $stmt->get_result()->fetch_assoc();
    }


    // ---------- UPDATE ----------
    public function update($id, $route_name, $arrival, $departure, $bus_number, $driver_name, $bus_for, $is_temporary, $remarks)
    {
        $arrival   = ($arrival   == "") ? null : $arrival;
        $departure = ($departure == "") ? null : $departure;

        $sql = "UPDATE bus_routes
                SET route_name = ?, arrival_time = ?, departure_time = ?, bus_number = ?,
                    driver_name = ?, bus_for = ?, is_temporary = ?, remarks = ?
                WHERE id = ?";

        $stmt = $this->conn->prepare($sql);

        $stmt->bind_param(
            "ssssssisi",
            $route_name, $arrival, $departure, $bus_number,
            $driver_name, $bus_for, $is_temporary, $remarks, $id
        );

        return $stmt->execute();
    }


    // ---------- DELETE ----------
    public function delete($id)
    {
        $stmt = $this->conn->prepare("DELETE FROM bus_routes WHERE id = ?");

        $stmt->bind_param("i", $id);

        return $stmt->execute();
    }


    // ---------- EXTRA ----------
    public function countAll()
    {
        $row = $this->conn->query("SELECT COUNT(*) AS total FROM bus_routes")->fetch_assoc();

        return $row['total'];
    }


    // NEXT BUS LEAVING CAMPUS
    // returns ['bus' => row, 'when' => 'today' or 'tomorrow', 'minutes' => number]
    // if today's buses are finished it gives tomorrow's first bus
    public function getNextDeparture($bus_for = "student")
    {
        $now = date("H:i:s");

        // is there still a bus later today?
        $sql = "SELECT * FROM bus_routes
                WHERE departure_time IS NOT NULL
                AND bus_for = ?
                AND departure_time >= ?
                ORDER BY departure_time ASC
                LIMIT 1";

        $stmt = $this->conn->prepare($sql);

        $stmt->bind_param("ss", $bus_for, $now);

        $stmt->execute();

        $row = $stmt->get_result()->fetch_assoc();

        if ($row) {
            return array(
                "bus"     => $row,
                "when"    => "today",
                "minutes" => $this->minutesUntil($row['departure_time'], "today")
            );
        }

        // all gone for today, so take tomorrow's first bus
        $sql = "SELECT * FROM bus_routes
                WHERE departure_time IS NOT NULL
                AND bus_for = ?
                ORDER BY departure_time ASC
                LIMIT 1";

        $stmt = $this->conn->prepare($sql);

        $stmt->bind_param("s", $bus_for);

        $stmt->execute();

        $row = $stmt->get_result()->fetch_assoc();

        if ($row) {
            return array(
                "bus"     => $row,
                "when"    => "tomorrow",
                "minutes" => $this->minutesUntil($row['departure_time'], "tomorrow")
            );
        }

        return null;
    }


    // minutes from now until that time
    public function minutesUntil($departureTime, $when)
    {
        $day = ($when == "tomorrow") ? "tomorrow " : "today ";

        $target = strtotime($day . $departureTime);

        return (int) max(0, round(($target - time()) / 60));
    }
}
