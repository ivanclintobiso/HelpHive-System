USE helphive;

-- Adds the "Excused" attendance choice and organizer notes used by the
-- Verify Volunteer Hours modal on Manage Volunteers & Hours.

ALTER TABLE applications
    DROP CONSTRAINT chk_applications_attendance;

ALTER TABLE applications
    ADD CONSTRAINT chk_applications_attendance
        CHECK (attendance IN ('not_recorded', 'present', 'absent', 'excused'));

ALTER TABLE applications
    ADD COLUMN organizer_notes VARCHAR(255) NOT NULL DEFAULT '' AFTER correction_reason;
