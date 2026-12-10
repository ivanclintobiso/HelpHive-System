USE helphive;

ALTER TABLE applications
    ADD COLUMN correction_reason VARCHAR(255) NOT NULL DEFAULT '' AFTER correction_requested;
