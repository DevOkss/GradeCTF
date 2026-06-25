<?php
/**
 * GradeCTF - Leaderboard Functions
 */

function recalculate_leaderboard() {
    $db = Database::getInstance()->getConnection();

    // Recalculate from submissions table
    $sql = "
        INSERT INTO leaderboard (team_id, total_points, challenges_solved, last_solve_time, rank_position)
        SELECT
            s.team_id,
            COALESCE(SUM(s.points_awarded), 0) AS total_points,
            COUNT(DISTINCT CASE WHEN s.is_correct = 1 THEN s.challenge_id END) AS challenges_solved,
            MAX(s.submitted_at) AS last_solve_time,
            NULL AS rank_position
        FROM submissions s
        WHERE s.is_correct = 1 AND s.team_id IS NOT NULL
        GROUP BY s.team_id
        ON DUPLICATE KEY UPDATE
            total_points = VALUES(total_points),
            challenges_solved = VALUES(challenges_solved),
            last_solve_time = VALUES(last_solve_time)
    ";
    try {
        $db->exec($sql);
    } catch (PDOException $e) {
        // Leaderboard table might be empty yet
    }

    // Assign rank positions using session variables
    try {
        $db->exec("SET @rank := 0");
        $db->exec("
            UPDATE leaderboard l
            JOIN (
                SELECT id, (@rank := @rank + 1) AS new_rank
                FROM leaderboard
                ORDER BY total_points DESC, last_solve_time ASC, id ASC
            ) ranked ON l.id = ranked.id
            SET l.rank_position = ranked.new_rank
        ");
    } catch (PDOException $e) {
        // Ignore
    }

    // Sync team total_points
    $sync_sql = "
        UPDATE teams t
        JOIN leaderboard l ON t.id = l.team_id
        SET t.total_points = l.total_points
    ";
    try {
        $db->exec($sync_sql);
    } catch (PDOException $e) {
        // Ignore
    }

    notify_leaderboard_update();
}

function notify_leaderboard_update() {
    $ch = curl_init('http://localhost:3001/notify');
    curl_setopt_array($ch, [
        CURLOPT_POST           => true,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT        => 2,
        CURLOPT_CONNECTTIMEOUT => 1,
        CURLOPT_HTTPHEADER     => ['Content-Type: application/json'],
        CURLOPT_POSTFIELDS     => json_encode(['event' => 'leaderboard_update']),
    ]);
    curl_exec($ch);
    curl_close($ch);
}

function get_leaderboard(int $limit = 50): array {
    $db = Database::getInstance();
    return $db->fetchAll("
        SELECT
            l.rank_position,
            t.team_name,
            l.total_points,
            l.challenges_solved,
            l.last_solve_time
        FROM leaderboard l
        JOIN teams t ON l.team_id = t.id
        WHERE t.is_active = 1
        ORDER BY l.rank_position IS NULL, l.rank_position ASC
        LIMIT ?
    ", [$limit]);
}
