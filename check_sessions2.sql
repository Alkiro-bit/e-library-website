USE `e-library`;
SELECT id, user_id, last_activity FROM sessions ORDER BY last_activity DESC LIMIT 5;