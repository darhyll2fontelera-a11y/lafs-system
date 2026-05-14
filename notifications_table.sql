-- ============================================================
--  PUP LAFS — Notifications Table
--  Run this once in your database (e.g. phpMyAdmin > SQL tab)
-- ============================================================

CREATE TABLE IF NOT EXISTS `notifications` (
    `id`         INT(11)      NOT NULL AUTO_INCREMENT,
    `user_id`    INT(11)      NOT NULL,           -- recipient (student or 0 = all users)
    `actor`      VARCHAR(100) NOT NULL DEFAULT 'Admin',  -- who triggered the action
    `message`    TEXT         NOT NULL,           -- human-readable description
    `type`       VARCHAR(50)  NOT NULL DEFAULT 'general',
                                                  -- claimed | lost | gallery | user | general
    `ref_id`     INT(11)      DEFAULT NULL,       -- optional: ID of related item/user
    `is_read`    TINYINT(1)   NOT NULL DEFAULT 0,
    `created_at` DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_user`    (`user_id`),
    KEY `idx_is_read` (`is_read`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- ============================================================
--  Helper stored procedure: add a notification for every student
--  Usage: CALL notify_all_students('Admin', 'New item added: Blue Backpack', 'lost', 7);
-- ============================================================
DELIMITER $$
CREATE PROCEDURE IF NOT EXISTS notify_all_students(
    IN p_actor   VARCHAR(100),
    IN p_message TEXT,
    IN p_type    VARCHAR(50),
    IN p_ref_id  INT
)
BEGIN
    INSERT INTO notifications (user_id, actor, message, type, ref_id)
    SELECT id, p_actor, p_message, p_type, p_ref_id
    FROM   users
    WHERE  role = 'student';
END$$
DELIMITER ;
