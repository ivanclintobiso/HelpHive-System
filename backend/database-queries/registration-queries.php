<?php

include_once __DIR__ . "/opportunity-queries.php";

function getTestApplicationRows() {
    $rows = [];

    if (isset($_SESSION["test_new_applications"])) {
        foreach ($_SESSION["test_new_applications"] as $newApplication) {
            $rows[] = $newApplication;
        }
    }

    return $rows;
}


function getTestApplicationDetails() {
    $data = getTestAdminData();
    $details = [];

    foreach (getTestApplicationRows() as $applicationRow) {
        foreach ($data["opportunities"] as $opportunity) {
            if ($opportunity["id"] != $applicationRow["opportunity_id"]) {
                continue;
            }

            $organizationStatus = "";
            $organizationPlace = "";

            foreach ($data["organizations"] as $organization) {
                if ($organization["organization_name"] == $opportunity["organization_name"]) {
                    $organizationStatus = $organization["status"];
                    $organizationPlace = $organization["city_province"];
                }
            }

            $opportunity["city_province"] = $organizationPlace;
            $opportunity["application_id"] = $applicationRow["id"];
            $opportunity["application_status"] = $applicationRow["status"];
            $opportunity["opportunity_status"] = $opportunity["status"];
            $opportunity["organization_status"] = $organizationStatus;

            $details[] = $opportunity;
        }
    }

    return $details;
}


function getApplicationDetails($connection, $userId) {
    if ($connection == null) {
        return getTestApplicationDetails();
    }

    $sql = "SELECT a.id AS application_id, a.status AS application_status,
                   a.attendance, a.volunteer_hours, a.hours_verified,
                   a.correction_requested, a.correction_reason,
                   p.id, p.image, p.title, p.cause, p.short_description, p.activity_date,
                   p.location_type, p.start_time, p.end_time, p.location, p.good_for,
                   p.duration, p.skills,
                   p.status AS opportunity_status,
                   o.organization_name, o.city_province,
                   o.status AS organization_status
            FROM applications a
            INNER JOIN opportunities p ON p.id = a.opportunity_id
            INNER JOIN organizations o ON o.id = p.organization_id
            WHERE a.user_id = ?
            ORDER BY a.id DESC";

    $statement = $connection->prepare($sql);
    $statement->bind_param("i", $userId);
    $statement->execute();

    $result = $statement->get_result();

    $details = [];

    while ($row = $result->fetch_assoc()) {
        $details[] = $row;
    }

    return $details;
}


function getMyApplications($connection, $userId) {
    $applications = [];

    foreach (getApplicationDetails($connection, $userId) as $row) {
        $card = makeOpportunityCard($row);

        $status = $row["application_status"];

        $isUnavailable = false;

        if ($row["opportunity_status"] != "published") {
            $isUnavailable = true;
        }

        if ($row["organization_status"] != "approved") {
            $isUnavailable = true;
        }

        if ($isUnavailable && ($status == "pending" || $status == "approved")) {
            $status = "cancelled";
        }

        $attendance = "not_recorded";
        $hours = 0;
        $hoursVerified = 0;
        $correctionRequested = 0;
        $correctionReason = "";

        if (isset($row["attendance"])) {
            $attendance = $row["attendance"];
            $hours = $row["volunteer_hours"];
            $hoursVerified = $row["hours_verified"];
            $correctionRequested = $row["correction_requested"];
            $correctionReason = $row["correction_reason"];
        }

        $applications[] = [
            "attendance" => $attendance,
            "hours" => $hours,
            "hours_verified" => $hoursVerified,
            "correction_requested" => $correctionRequested,
            "correction_reason" => $correctionReason,
            "id" => $row["application_id"],
            "opportunity_id" => $card["id"],
            "title" => $card["title"],
            "organization" => $card["organization"],
            "status" => $status,
            "schedule_text" => $card["date_text"],
            "city" => $card["city"],
            "image_url" => $card["image_url"]
        ];
    }

    return $applications;
}



function getMyVolunteerHistory($connection, $userId) {
    if ($connection == null) {
        return [];
    }

    $sql = "SELECT a.volunteer_hours, p.title
            FROM applications a
            LEFT JOIN opportunities p ON p.id = a.opportunity_id
            WHERE a.user_id = ? AND a.hours_verified = 1 AND a.attendance = 'present'
            ORDER BY a.id DESC";

    $statement = $connection->prepare($sql);
    $statement->bind_param("i", $userId);
    $statement->execute();

    $result = $statement->get_result();

    $history = [];

    while ($row = $result->fetch_assoc()) {
        $title = "Volunteer activity";

        if ($row["title"] != null && $row["title"] != "") {
            $title = $row["title"];
        }

        $history[] = [
            "title" => $title,
            "hours" => $row["volunteer_hours"]
        ];
    }

    return $history;
}


function findMyApplication($connection, $userId, $opportunityId) {
    if ($connection == null) {
        foreach (getTestApplicationRows() as $applicationRow) {
            if ($applicationRow["opportunity_id"] == $opportunityId) {
                if ($applicationRow["status"] == "pending" || $applicationRow["status"] == "approved") {
                    return $applicationRow;
                }
            }
        }

        return null;
    }

    $sql = "SELECT id, status
            FROM applications
            WHERE user_id = ? AND opportunity_id = ? AND status IN ('pending', 'approved')
            LIMIT 1";

    $statement = $connection->prepare($sql);
    $statement->bind_param("ii", $userId, $opportunityId);
    $statement->execute();

    $result = $statement->get_result();

    return $result->fetch_assoc();
}


function saveApplication($connection, $userId, $application) {
    if ($connection == null) {
        if (!isset($_SESSION["test_new_applications"])) {
            $_SESSION["test_new_applications"] = [];
        }

        $_SESSION["test_new_applications"][] = [
            "id" => 100 + count($_SESSION["test_new_applications"]),
            "opportunity_id" => $application["opportunity_id"],
            "status" => "pending"
        ];

        return true;
    }

    $sql = "INSERT INTO applications (user_id, opportunity_id, status, contact_number, reason, notes)
            VALUES (?, ?, 'pending', ?, ?, ?)";

    $statement = $connection->prepare($sql);
    $statement->bind_param(
        "iisss",
        $userId,
        $application["opportunity_id"],
        $application["contact_number"],
        $application["reason"],
        $application["notes"]
    );

    return $statement->execute();
}


function requestHoursCorrection($connection, $userId, $applicationId, $reason) {
    if ($connection == null) {
        return null;
    }

    $sql = "SELECT a.hours_verified, a.correction_requested, p.title, o.user_id AS owner_id
            FROM applications a
            JOIN opportunities p ON p.id = a.opportunity_id
            JOIN organizations o ON o.id = p.organization_id
            WHERE a.id = ? AND a.user_id = ?";

    $statement = $connection->prepare($sql);
    $statement->bind_param("ii", $applicationId, $userId);
    $statement->execute();

    $result = $statement->get_result();
    $row = $result->fetch_assoc();

    if ($row == null) {
        return null;
    }

    if ($row["hours_verified"] != 1 || $row["correction_requested"] == 1) {
        return null;
    }

    $sql = "UPDATE applications SET correction_requested = 1, correction_reason = ?
            WHERE id = ? AND user_id = ?";

    $statement = $connection->prepare($sql);
    $statement->bind_param("sii", $reason, $applicationId, $userId);
    $statement->execute();

    return $row;
}
