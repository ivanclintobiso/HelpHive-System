<?php

function saveOrganization($connection, $organization) {
    if ($connection == null) {
        $_SESSION["test_organization"] = [
            "id" => 1,
            "logo" => $organization["logo"],
            "organization_name" => $organization["organization_name"],
            "organization_type" => $organization["organization_type"],
            "about" => $organization["about"],
            "cause_areas" => $organization["cause_areas"],
            "city_province" => $organization["city_province"],
            "street_address" => $organization["street_address"],
            "email" => $organization["email"],
            "contact_number" => $organization["contact_number"],
            "website" => $organization["website"],
            "contact_name" => $organization["contact_name"],
            "position_role" => $organization["position_role"],
            "status" => "pending",
            "rejection_reason" => ""
        ];

        // Show the new request in the admin's Organization Requests list, as the database does.
        if (isset($_SESSION["test_admin_data"])) {
            $_SESSION["test_admin_data"]["organizations"][] = [
                "id" => 900 + count($_SESSION["test_admin_data"]["organizations"]),
                // A test-mode id of its own, so the request does not pick up another account's opportunities.
                "user_id" => 900 + count($_SESSION["test_admin_data"]["organizations"]),
                "owner_name" => "",
                "organization_name" => $organization["organization_name"],
                "organization_type" => $organization["organization_type"],
                "about" => $organization["about"],
                "cause_areas" => $organization["cause_areas"],
                "city_province" => $organization["city_province"],
                "email" => $organization["email"],
                "contact_name" => $organization["contact_name"],
                "position_role" => $organization["position_role"],
                "logo" => $organization["logo"],
                "contact_number" => $organization["contact_number"],
                "website" => $organization["website"],
                "status" => "pending",
                "rejection_reason" => "",
                "created_at" => date("Y-m-d H:i:s")
            ];
        }

        return true;
    }

    $sql = "INSERT INTO organizations (
                user_id,
                logo,
                organization_name,
                organization_type,
                about,
                cause_areas,
                city_province,
                street_address,
                email,
                contact_number,
                website,
                contact_name,
                position_role,
                status
            ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'pending')";

    $statement = $connection->prepare($sql);

    $statement->bind_param(
        "issssssssssss",
        $organization["user_id"],
        $organization["logo"],
        $organization["organization_name"],
        $organization["organization_type"],
        $organization["about"],
        $organization["cause_areas"],
        $organization["city_province"],
        $organization["street_address"],
        $organization["email"],
        $organization["contact_number"],
        $organization["website"],
        $organization["contact_name"],
        $organization["position_role"]
    );

    return $statement->execute();
}


function getTestOrganization() {
    if (isset($_SESSION["test_organization"])) {
        return $_SESSION["test_organization"];
    }

    return null;
}


function getMyOrganization($connection, $userId) {
    if ($connection == null) {
        return getTestOrganization();
    }

    $sql = "SELECT id, logo, organization_name, organization_type, about, cause_areas,
                   city_province, street_address, email, contact_number, website,
                   contact_name, position_role, status, rejection_reason
            FROM organizations
            WHERE user_id = ?
            ORDER BY id DESC
            LIMIT 1";

    $statement = $connection->prepare($sql);
    $statement->bind_param("i", $userId);
    $statement->execute();

    $result = $statement->get_result();

    return $result->fetch_assoc();
}


function updateOrganization($connection, $organizationId, $organization) {
    if ($connection == null) {
        $savedOrganization = getTestOrganization();

        if ($savedOrganization == null) {
            return false;
        }

        $_SESSION["test_organization"] = array_merge($savedOrganization, $organization);

        return true;
    }

    $sql = "UPDATE organizations
            SET logo = ?,
                organization_name = ?,
                organization_type = ?,
                about = ?,
                cause_areas = ?,
                city_province = ?,
                street_address = ?,
                email = ?,
                contact_number = ?,
                website = ?,
                contact_name = ?,
                position_role = ?
            WHERE id = ?";

    $statement = $connection->prepare($sql);

    $statement->bind_param(
        "ssssssssssssi",
        $organization["logo"],
        $organization["organization_name"],
        $organization["organization_type"],
        $organization["about"],
        $organization["cause_areas"],
        $organization["city_province"],
        $organization["street_address"],
        $organization["email"],
        $organization["contact_number"],
        $organization["website"],
        $organization["contact_name"],
        $organization["position_role"],
        $organizationId
    );

    return $statement->execute();
}
