-- Initial data: the three funds. Prices, fees and deposit wallets are set by an
-- admin from the panel (Settings), so nothing financial is hard-coded here.
--
-- Create the first super admin with:  php bin/create-admin.php <email> "<name>"

SET NAMES utf8mb4;

INSERT INTO funds (id, name, description, risk_level, redemption_fee, sort_order) VALUES
    (1, 'صندوق کم ریسک',    NULL, 'low',    0, 1),
    (2, 'صندوق ریسک متوسط', NULL, 'medium', 0, 2),
    (3, 'صندوق پر ریسک',    NULL, 'high',   0, 3);
