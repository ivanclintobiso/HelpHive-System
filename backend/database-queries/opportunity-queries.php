<?php

include_once __DIR__ . "/admin-queries.php";


function getCauseImageName($causeText) {
    $causeImages = [
        "environment" => "environmentnatureoriginal-homepage.png",
        "animal" => "animalwelfare-homepage.png.png",
        "community" => "communitysupport-homepage.png.png",
        "education" => "educationyouth-homepage.png.png"
    ];

    $causes = explode(",", $causeText);
    $firstCause = trim($causes[0]);

    if (isset($causeImages[$firstCause])) {
        return $causeImages[$firstCause];
    }

    return "abstractbackground.png";
}


function getCardImageUrl($image, $causeText = "") {
    $uploadedFile = __DIR__ . "/../../frontend/assets/uploads/opportunities/" . $image;

    if ($image != "" && file_exists($uploadedFile)) {
        return BASE_URL . "/frontend/assets/uploads/opportunities/" . $image;
    }

    return BASE_URL . "/frontend/assets/images/" . getCauseImageName($causeText);
}


function makeCleanList($text) {
    $cleanList = [];

    foreach (explode(",", $text) as $part) {
        $part = trim($part);

        if ($part != "") {
            $cleanList[] = $part;
        }
    }

    return $cleanList;
}


function makeOpportunityDateText($row) {
    if ($row["activity_date"] == "") {
        return "Date to be announced";
    }

    $dateText = date("D, M j, Y", strtotime($row["activity_date"]));

    if ($row["start_time"] != "" && $row["end_time"] != "") {
        $startText = date("g:i A", strtotime($row["start_time"]));
        $endText = date("g:i A", strtotime($row["end_time"]));

        $dateText = $dateText . " · " . $startText . "–" . $endText . " PHT (UTC+8)";
    }

    return $dateText;
}


function makeOpportunityCard($row) {
    $causes = makeCleanList($row["cause"]);
    $goodForList = makeCleanList($row["good_for"]);
    $skills = makeCleanList($row["skills"]);

    $placeText = $row["location"] . " " . $row["city_province"] . " Philippines";

    $city = $row["location"];
    if ($city == "") {
        $city = $row["city_province"];
    }

    $goodForText = "everyone";
    if (count($goodForList) > 0) {
        $goodForText = implode(", ", $goodForList);
    }

    return [
        "id" => $row["id"],
        "title" => $row["title"],
        "organization" => $row["organization_name"],
        "causes" => $causes,
        "location_type" => $row["location_type"],
        "city" => $city,
        "place_text" => $placeText,
        "date_text" => makeOpportunityDateText($row),
        "date" => $row["activity_date"],
        "good_for" => $goodForText,
        "good_for_list" => $goodForList,
        "duration" => $row["duration"],
        "description" => $row["short_description"],
        "skills" => $skills,
        "skills_text" => $row["skills"],
        "image_url" => getCardImageUrl($row["image"], $row["cause"])
    ];
}


function getTestPublishedRows() {
    $data = getTestAdminData();
    $rows = [];

    foreach ($data["opportunities"] as $opportunity) {
        if ($opportunity["status"] != "published") {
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

        if ($organizationStatus != "approved") {
            continue;
        }

        $opportunity["city_province"] = $organizationPlace;
        $rows[] = $opportunity;
    }

    return $rows;
}


function getPublishedRows($connection) {
    if ($connection == null) {
        return getTestPublishedRows();
    }

    $sql = "SELECT p.id, p.image, p.title, p.cause, p.short_description, p.activity_date,
                   p.location_type, p.start_time, p.end_time, p.location, p.good_for,
                   p.duration, p.skills, p.is_featured, o.organization_name, o.city_province
            FROM opportunities p
            INNER JOIN organizations o ON o.id = p.organization_id
            WHERE p.status = 'published'
              AND o.status = 'approved'
            ORDER BY p.activity_date IS NULL, p.activity_date ASC, p.id DESC";

    $result = $connection->query($sql);

    $rows = [];

    while ($row = $result->fetch_assoc()) {
        $rows[] = $row;
    }

    return $rows;
}


function getFeaturedOpportunities($connection) {
    $featured = [];

    foreach (getPublishedRows($connection) as $row) {
        if ($row["is_featured"] == 1) {
            $featured[] = makeOpportunityCard($row);
        }
    }

    return array_slice($featured, 0, 4);
}


function getAllOpportunities($connection) {
    $opportunities = [];

    foreach (getPublishedRows($connection) as $row) {
        $opportunities[] = makeOpportunityCard($row);
    }

    return $opportunities;
}


function searchOpportunities($connection, $filters) {
    $allOpportunities = getAllOpportunities($connection);
    $results = [];

    foreach ($allOpportunities as $opportunity) {
        $isMatch = true;

        if ($filters["keyword"] != "") {
            $searchableText = $opportunity["title"] . " "
                . $opportunity["organization"] . " "
                . $opportunity["description"] . " "
                . $opportunity["place_text"] . " "
                . $opportunity["skills_text"];

            if (stripos($searchableText, $filters["keyword"]) === false) {
                $isMatch = false;
            }
        }

        if ($filters["location"] != "") {
            $locationParts = explode(",", $filters["location"]);
            $mainLocation = trim($locationParts[0]);

            if (stripos($opportunity["place_text"], $mainLocation) === false) {
                $isMatch = false;
            }
        }

        if (count($filters["location_types"]) > 0) {
            if (!in_array($opportunity["location_type"], $filters["location_types"])) {
                $isMatch = false;
            }
        }

        if (count($filters["causes"]) > 0) {
            if (count(array_intersect($opportunity["causes"], $filters["causes"])) == 0) {
                $isMatch = false;
            }
        }

        if (count($filters["good_for"]) > 0) {
            if (count(array_intersect($opportunity["good_for_list"], $filters["good_for"])) == 0) {
                $isMatch = false;
            }
        }

        if (count($filters["durations"]) > 0) {
            if (!in_array($opportunity["duration"], $filters["durations"])) {
                $isMatch = false;
            }
        }

        if ($filters["from_date"] != "") {
            if ($opportunity["date"] < $filters["from_date"]) {
                $isMatch = false;
            }
        }

        if (count($filters["skills"]) > 0) {
            $hasSelectedSkill = false;

            foreach ($filters["skills"] as $selectedSkill) {
                if (stripos($opportunity["skills_text"], $selectedSkill) !== false) {
                    $hasSelectedSkill = true;
                }
            }

            if (!$hasSelectedSkill) {
                $isMatch = false;
            }
        }

        if ($isMatch) {
            $results[] = $opportunity;
        }
    }

    return $results;
}


function makeClockText($time) {
    $timeStamp = strtotime($time);

    if (date("i", $timeStamp) == "00") {
        return date("g A", $timeStamp);
    }

    return date("g:i A", $timeStamp);
}


function makeShortTimeText($row) {
    if ($row["start_time"] == "" || $row["end_time"] == "") {
        return "";
    }

    $startText = makeClockText($row["start_time"]);
    $endText = makeClockText($row["end_time"]);

    $startMeridiem = date("A", strtotime($row["start_time"]));
    $endMeridiem = date("A", strtotime($row["end_time"]));

    if ($startMeridiem == $endMeridiem) {
        $startText = str_replace(" " . $startMeridiem, "", $startText);
    }

    return $startText . "–" . $endText;
}


function makeDetailsTimeText($row) {
    if ($row["activity_date"] == "") {
        return "Date to be announced";
    }

    $timeText = date("M j, Y", strtotime($row["activity_date"]));
    $shortTimeText = makeShortTimeText($row);

    if ($shortTimeText != "") {
        $timeText = $timeText . " · " . $shortTimeText;
    }

    return $timeText;
}


function makeStepList($text) {
    $steps = [];

    $lines = explode("\n", str_replace("\r", "", $text));

    foreach ($lines as $line) {
        $line = trim(ltrim(trim($line), "-* "));

        if ($line != "") {
            $steps[] = $line;
        }
    }

    return $steps;
}


function getDurationText($duration) {
    $durationNames = [
        "one-day" => "One day",
        "few-days" => "A few days",
        "ongoing" => "Ongoing"
    ];

    if (isset($durationNames[$duration])) {
        return $durationNames[$duration];
    }

    return "Not set";
}


function makeSuitableText($goodForList) {
    if (count($goodForList) == 0) {
        return "Everyone";
    }

    $names = [];

    foreach ($goodForList as $goodFor) {
        $names[] = ucfirst($goodFor);
    }

    return implode(", ", $names);
}


function getOpportunityRow($connection, $opportunityId) {
    if ($connection == null) {
        foreach (getTestPublishedRows() as $testRow) {
            if ($testRow["id"] == $opportunityId) {
                return $testRow;
            }
        }

        return null;
    }

    $sql = "SELECT p.id, p.image, p.title, p.cause, p.short_description, p.about,
                   p.what_youll_do, p.activity_date, p.location_type, p.start_time,
                   p.end_time, p.location, p.good_for, p.duration, p.skills, p.requirements,
                   o.organization_name, o.city_province
            FROM opportunities p
            INNER JOIN organizations o ON o.id = p.organization_id
            WHERE p.id = ? AND p.status = 'published' AND o.status = 'approved'";

    $statement = $connection->prepare($sql);
    $statement->bind_param("i", $opportunityId);
    $statement->execute();

    $result = $statement->get_result();

    return $result->fetch_assoc();
}


// An opportunity has ended once its date (and end time, if set) is in the past.
function hasOpportunityEnded($row) {
    if (!isset($row["activity_date"]) || $row["activity_date"] == "") {
        return false;
    }

    $endTime = "23:59:59";

    if (isset($row["end_time"]) && $row["end_time"] != "") {
        $endTime = $row["end_time"];
    }

    $endsAt = strtotime($row["activity_date"] . " " . $endTime);

    if ($endsAt === false) {
        return false;
    }

    return $endsAt < time();
}


function getOpportunityDetails($connection, $opportunityId) {
    $row = getOpportunityRow($connection, $opportunityId);

    if ($row == null) {
        return null;
    }

    $details = makeOpportunityCard($row);

    $skillsNeeded = "None";

    if (count($details["skills"]) > 0) {
        $skillsNeeded = implode(", ", $details["skills"]);
    }

    $details["has_ended"] = hasOpportunityEnded($row);
    $details["about"] = $row["about"];
    $details["steps"] = makeStepList($row["what_youll_do"]);
    $details["time_text"] = makeDetailsTimeText($row);
    $details["duration_text"] = getDurationText($row["duration"]);
    $details["skills_needed"] = $skillsNeeded;

    $requirementsText = "None";

    if (trim($row["requirements"]) != "") {
        $requirementsText = $row["requirements"];
    }

    $details["requirements"] = $requirementsText;
    $details["suitable_for"] = makeSuitableText($details["good_for_list"]);

    return $details;
}


function getMyOrganizationCards($connection, $userId) {
    $sql = "SELECT p.id, p.image, p.title, p.cause, p.short_description, p.activity_date,
                   p.location_type, p.start_time, p.end_time, p.location, p.good_for,
                   p.duration, p.skills, p.status, o.organization_name, o.city_province
            FROM opportunities p
            INNER JOIN organizations o ON o.id = p.organization_id
            WHERE o.user_id = ? AND p.status != 'draft'
            ORDER BY p.id DESC";

    $statement = $connection->prepare($sql);
    $statement->bind_param("i", $userId);
    $statement->execute();

    $result = $statement->get_result();

    $cards = [];

    while ($row = $result->fetch_assoc()) {
        $card = makeOpportunityCard($row);

        $statusText = "Live";
        $statusClass = "status-live";

        if ($row["status"] == "pending_review") {
            $statusText = "Waiting for admin approval";
            $statusClass = "status-pending";
        }

        if ($row["status"] == "rejected") {
            $statusText = "Rejected";
            $statusClass = "status-ended";
        }

        if ($row["status"] == "removed") {
            $statusText = "Removed";
            $statusClass = "status-ended";
        }

        if ($row["activity_date"] != "" && $row["activity_date"] < date("Y-m-d")) {
            $statusText = "Ended";
            $statusClass = "status-ended";
        }

        $card["status"] = $row["status"];
        $card["status_text"] = $statusText;
        $card["status_class"] = $statusClass;

        $cards[] = $card;
    }

    return $cards;
}
