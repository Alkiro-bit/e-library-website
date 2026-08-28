USE `e-library`;
SELECT id, user_id, payload FROM sessions ORDER BY last_activity DESC LIMIT 3;