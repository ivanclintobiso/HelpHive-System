USE helphive;

ALTER TABLE opportunities
    ADD COLUMN requirements VARCHAR(255) NOT NULL DEFAULT '' AFTER skills;
