<?php
use PHPUnit\Framework\TestCase;

include_once __DIR__ . "/../backend/database-queries/volunteer-hour-queries.php";
include_once __DIR__ . "/../backend/database-queries/organization-opportunity-queries.php";
include_once __DIR__ . "/../backend/database-queries/opportunity-queries.php";


class VolunteerHoursTest extends TestCase
{
    public function testExpectedHoursForFourHourActivity()
    {
        $opportunity = ["start_time" => "07:00:00", "end_time" => "11:00:00"];

        $this->assertEquals(4, getExpectedHours($opportunity));
    }

    public function testExpectedHoursForHalfHour()
    {
        $opportunity = ["start_time" => "09:00:00", "end_time" => "09:30:00"];

        $this->assertEquals(0.5, getExpectedHours($opportunity));
    }

    public function testExpectedHoursWithoutTimesIsOne()
    {
        $opportunity = ["start_time" => "", "end_time" => ""];

        $this->assertEquals(1, getExpectedHours($opportunity));
    }

    public function testFutureActivityIsNotReadyForVerification()
    {
        $record = [
            "hours_verified" => 0,
            "application_status" => "approved",
            "activity_date" => date("Y-m-d", strtotime("+5 days"))
        ];

        $this->assertFalse(isReadyForVerification($record));
    }

    public function testPendingApplicationIsNotReadyForVerification()
    {
        $record = [
            "hours_verified" => 0,
            "application_status" => "pending",
            "activity_date" => date("Y-m-d", strtotime("-1 days"))
        ];

        $this->assertFalse(isReadyForVerification($record));
    }

    public function testApprovedPastActivityIsReadyForVerification()
    {
        $record = [
            "hours_verified" => 0,
            "application_status" => "approved",
            "activity_date" => date("Y-m-d", strtotime("-1 days"))
        ];

        $this->assertTrue(isReadyForVerification($record));
    }

    public function testVerifiedRecordIsNotReadyAgain()
    {
        $record = [
            "hours_verified" => 1,
            "correction_requested" => 0,
            "application_status" => "approved",
            "activity_date" => date("Y-m-d", strtotime("-1 days"))
        ];

        $this->assertFalse(isReadyForVerification($record));
    }

    public function testVerifiedRecordWithCorrectionCanBeReviewedAgain()
    {
        $record = [
            "hours_verified" => 1,
            "correction_requested" => 1,
            "application_status" => "approved",
            "activity_date" => date("Y-m-d", strtotime("-1 days"))
        ];

        $this->assertTrue(isReadyForVerification($record));
    }

    public function testRecordStatusNames()
    {
        $past = date("Y-m-d", strtotime("-1 days"));

        $verified = ["hours_verified" => 1, "attendance" => "present"];
        $absent = ["hours_verified" => 1, "attendance" => "absent"];
        $pending = ["hours_verified" => 0, "attendance" => "not_recorded", "application_status" => "approved", "activity_date" => $past];
        $registered = ["hours_verified" => 0, "attendance" => "not_recorded", "application_status" => "pending", "activity_date" => $past];

        $this->assertEquals("verified", getRecordStatus($verified));
        $this->assertEquals("absent", getRecordStatus($absent));
        $this->assertEquals("pending", getRecordStatus($pending));
        $this->assertEquals("registered", getRecordStatus($registered));
    }

    public function testTotalsCountOnlyPresentVolunteers()
    {
        $records = [
            ["hours_verified" => 1, "attendance" => "present", "hours" => 4, "correction_requested" => 0, "application_status" => "approved", "activity_date" => "2026-01-01"],
            ["hours_verified" => 1, "attendance" => "absent", "hours" => 0, "correction_requested" => 0, "application_status" => "approved", "activity_date" => "2026-01-01"],
            ["hours_verified" => 0, "attendance" => "not_recorded", "hours" => 0, "correction_requested" => 1, "application_status" => "approved", "activity_date" => "2026-01-01"]
        ];

        $totals = getVolunteerTotals($records);

        $this->assertEquals(3, $totals["registrations"]);
        $this->assertEquals(1, $totals["completed"]);
        $this->assertEquals(4, $totals["hours"]);
        $this->assertEquals(1, $totals["corrections"]);
        $this->assertEquals(1, $totals["pending"]);
    }

    public function testExcusedRecordHasExcusedStatus()
    {
        $excused = ["hours_verified" => 1, "attendance" => "excused"];

        $this->assertEquals("excused", getRecordStatus($excused));
    }

    public function testPastOpportunityHasEnded()
    {
        $row = ["activity_date" => date("Y-m-d", strtotime("-2 days")), "end_time" => "17:00:00"];

        $this->assertTrue(hasOpportunityEnded($row));
    }

    public function testFutureOpportunityHasNotEnded()
    {
        $row = ["activity_date" => date("Y-m-d", strtotime("+2 days")), "end_time" => "17:00:00"];

        $this->assertFalse(hasOpportunityEnded($row));
    }

    public function testOpportunityWithoutDateHasNotEnded()
    {
        $this->assertFalse(hasOpportunityEnded(["activity_date" => "", "end_time" => ""]));
    }
}
