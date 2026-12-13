USE helphive;

-- Opportunities now publish as soon as they are posted, so admins no longer
-- review them. This publishes any that were waiting for review before the change.
UPDATE opportunities
SET status = 'published'
WHERE status = 'pending_review';
