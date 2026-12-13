<?php

function getTestVolunteerRecords() {
    if (!isset($_SESSION["test_volunteer_records"])) {
        $_SESSION["test_volunteer_records"] = [];
    }

    return $_SESSION["test_volunteer_records"];
}


function getOrganizationVolunteerRecords($connection, $organizationId) {
    if ($connection == null) {
        return getTestVolunteerRecords();
    }

    $sql = "SELECT a.id, a.user_id, a.opportunity_id, a.status, a.attendance, a.volunteer_hours,
                   a.hours_verified, a.correction_requested, a.correction_reason, a.organizer_notes,
                   o.activity_date, o.start_time, o.end_time,
                   u.first_name, u.last_name, u.email
            FROM applications a
            JOIN opportunities o ON o.id = a.opportunity_id
            JOIN users u ON u.id = a.user_id
            WHERE o.organization_id = ? AND a.status NOT IN ('declined', 'rejected', 'cancelled')
            ORDER BY a.id ASC";

    $statement = $connection->prepare($sql);
    $statement->bind_param("i", $organizationId);
    $statement->execute();

    $result = $statement->get_result();

    $records = [];

    while ($row = $result->fetch_assoc()) {
        $records[] = [
            "id" => $row["id"],
            "user_id" => $row["user_id"],
            "opportunity_id" => $row["opportunity_id"],
            "application_status" => $row["status"],
            "activity_date" => $row["activity_date"],
            "name" => $row["first_name"] . " " . $row["last_name"],
            "email" => $row["email"],
            "attendance" => $row["attendance"],
            "hours" => $row["volunteer_hours"],
            "hours_verified" => $row["hours_verified"],
            "correction_requested" => $row["correction_requested"],
            "correction_reason" => $row["correction_reason"],
            "organizer_notes" => $row["organizer_notes"],
            "start_time" => $row["start_time"],
            "end_time" => $row["end_time"]
        ];
    }

    return $records;
}


function saveAttendance($connection, $organizationId, $recordId, $result, $hours, $notes = "") {
    if ($connection == null) {
        $records = getTestVolunteerRecords();
        $isChanged = false;

        for ($i = 0; $i < count($records); $i++) {
            if ($records[$i]["id"] == $recordId && isReadyForVerification($records[$i])) {
                $records[$i]["attendance"] = $result;
                $records[$i]["hours"] = $hours;
                $records[$i]["organizer_notes"] = $notes;
                $records[$i]["hours_verified"] = 1;
                $records[$i]["correction_requested"] = 0;
                $records[$i]["correction_reason"] = "";
                $isChanged = true;
            }
        }

        $_SESSION["test_volunteer_records"] = $records;

        return $isChanged;
    }

    $today = date("Y-m-d");

    $sql = "UPDATE applications a
            JOIN opportunities o ON o.id = a.opportunity_id
            SET a.attendance = ?, a.volunteer_hours = ?, a.organizer_notes = ?, a.hours_verified = 1,
                a.correction_requested = 0, a.correction_reason = ''
            WHERE a.id = ?
            AND o.organization_id = ?
            AND a.status = 'approved'
            AND (a.hours_verified = 0 OR a.correction_requested = 1)
            AND o.activity_date IS NOT NULL
            AND o.activity_date <= ?";

    $statement = $connection->prepare($sql);
    $statement->bind_param("sdsiis", $result, $hours, $notes, $recordId, $organizationId, $today);
    $statement->execute();

    if ($statement->affected_rows > 0) {
        return true;
    }

    return false;
}


function clearCorrectionRequest($connection, $organizationId, $recordId) {
    if ($connection == null) {
        $records = getTestVolunteerRecords();
        $isChanged = false;

        for ($i = 0; $i < count($records); $i++) {
            if ($records[$i]["id"] == $recordId && $records[$i]["correction_requested"] == 1) {
                $records[$i]["correction_requested"] = 0;
                $records[$i]["correction_reason"] = "";
                $isChanged = true;
            }
        }

        $_SESSION["test_volunteer_records"] = $records;

        return $isChanged;
    }

    $sql = "UPDATE applications a
            JOIN opportunities o ON o.id = a.opportunity_id
            SET a.correction_requested = 0, a.correction_reason = ''
            WHERE a.id = ?
            AND o.organization_id = ?
            AND a.correction_requested = 1";

    $statement = $connection->prepare($sql);
    $statement->bind_param("ii", $recordId, $organizationId);
    $statement->execute();

    if ($statement->affected_rows > 0) {
        return true;
    }

    return false;
}


function updateApplicationDecision($connection, $organizationId, $recordId, $newStatus) {
    if ($connection == null) {
        $records = getTestVolunteerRecords();
        $isChanged = false;

        for ($i = 0; $i < count($records); $i++) {
            if ($records[$i]["id"] == $recordId && $records[$i]["application_status"] == "pending") {
                $records[$i]["application_status"] = $newStatus;
                $isChanged = true;
            }
        }

        $_SESSION["test_volunteer_records"] = $records;

        return $isChanged;
    }

    $sql = "UPDATE applications a
            JOIN opportunities o ON o.id = a.opportunity_id
            SET a.status = ?
            WHERE a.id = ?
            AND o.organization_id = ?
            AND a.status = 'pending'";

    $statement = $connection->prepare($sql);
    $statement->bind_param("sii", $newStatus, $recordId, $organizationId);
    $statement->execute();

    if ($statement->affected_rows > 0) {
        return true;
    }

    return false;
}


function isReadyForVerification($record) {
    $hasCorrection = false;

    if (isset($record["correction_requested"]) && $record["correction_requested"] == 1) {
        $hasCorrection = true;
    }

    if ($record["hours_verified"] == 1 && !$hasCorrection) {
        return false;
    }

    if (!isset($record["application_status"]) || !isset($record["activity_date"])) {
        return true;
    }

    if ($record["application_status"] != "approved") {
        return false;
    }

    if ($record["activity_date"] == "") {
        return false;
    }

    if ($record["activity_date"] > date("Y-m-d")) {
        return false;
    }

    return true;
}


function getRecordStatus($record) {
    if ($record["hours_verified"] == 1 && $record["attendance"] == "absent") {
        return "absent";
    }

    if ($record["hours_verified"] == 1 && $record["attendance"] == "excused") {
        return "excused";
    }

    if ($record["hours_verified"] == 1) {
        return "verified";
    }

    if (isReadyForVerification($record)) {
        return "pending";
    }

    return "registered";
}


function countRegistrations($records, $opportunityId) {
    $count = 0;

    foreach ($records as $record) {
        if ($record["opportunity_id"] == $opportunityId) {
            $count = $count + 1;
        }
    }

    return $count;
}


function getRecordsForOpportunities($records, $opportunities) {
    $selectedRecords = [];

    foreach ($records as $record) {
        foreach ($opportunities as $opportunity) {
            if ($record["opportunity_id"] == $opportunity["id"]) {
                $selectedRecords[] = $record;
            }
        }
    }

    return $selectedRecords;
}


function getVolunteerTotals($records) {
    $totals = [
        "registrations" => count($records),
        "completed" => 0,
        "pending" => 0,
        "corrections" => 0,
        "hours" => 0
    ];

    foreach ($records as $record) {
        if ($record["hours_verified"] == 1 && $record["attendance"] == "present") {
            $totals["completed"] = $totals["completed"] + 1;
            $totals["hours"] = $totals["hours"] + $record["hours"];
        }

        if (getRecordStatus($record) == "pending") {
            $totals["pending"] = $totals["pending"] + 1;
        }

        if ($record["correction_requested"] == 1) {
            $totals["corrections"] = $totals["corrections"] + 1;
        }
    }

    return $totals;
}