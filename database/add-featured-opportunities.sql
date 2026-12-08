USE helphive;

ALTER TABLE opportunities
    ADD COLUMN is_featured TINYINT(1) NOT NULL DEFAULT 0 AFTER rejection_reason;
