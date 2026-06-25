-- ============================================================
-- GradeCTF - Database Schema
-- Vulnerable CTF Grading System
-- ============================================================

CREATE DATABASE IF NOT EXISTS gradectf
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE gradectf;

-- ============================================================
-- TABLE: users
-- ============================================================
DROP TABLE IF EXISTS submissions;
DROP TABLE IF EXISTS team_members;
DROP TABLE IF EXISTS leaderboard;
DROP TABLE IF EXISTS grades;
DROP TABLE IF EXISTS challenges;
DROP TABLE IF EXISTS teams;
DROP TABLE IF EXISTS users;

CREATE TABLE users (
    id              INT AUTO_INCREMENT PRIMARY KEY,
    username        VARCHAR(50)  NOT NULL UNIQUE,
    email           VARCHAR(100) NOT NULL UNIQUE,
    password_hash   VARCHAR(255) NOT NULL,
    password_plain  VARCHAR(255) DEFAULT NULL,
    full_name       VARCHAR(100) NOT NULL,
    role            ENUM('admin','teacher','student','spectator') NOT NULL DEFAULT 'student',
    team_id         INT DEFAULT NULL,
    is_active       TINYINT(1) DEFAULT 1,
    created_at      TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at      TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

    INDEX idx_role (role),
    INDEX idx_team (team_id)
) ENGINE=InnoDB;

-- ============================================================
-- TABLE: teams
-- ============================================================
CREATE TABLE teams (
    id              INT AUTO_INCREMENT PRIMARY KEY,
    team_name       VARCHAR(100) NOT NULL UNIQUE,
    team_code       VARCHAR(8)   NOT NULL UNIQUE,
    captain_id      INT DEFAULT NULL,
    current_level   INT DEFAULT 1,
    total_points    INT DEFAULT 0,
    is_active       TINYINT(1) DEFAULT 1,
    created_at      TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at      TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

    INDEX idx_captain (captain_id),
    INDEX idx_points (total_points DESC)
) ENGINE=InnoDB;

-- Add foreign key for teams.captain_id
ALTER TABLE teams ADD FOREIGN KEY (captain_id) REFERENCES users(id) ON DELETE SET NULL;

-- Add foreign key for users.team_id
ALTER TABLE users ADD FOREIGN KEY (team_id) REFERENCES teams(id) ON DELETE SET NULL;

-- ============================================================
-- TABLE: team_members
-- ============================================================
CREATE TABLE team_members (
    id              INT AUTO_INCREMENT PRIMARY KEY,
    team_id         INT NOT NULL,
    user_id         INT NOT NULL,
    role_in_team    ENUM('captain','member') DEFAULT 'member',
    joined_at       TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    UNIQUE KEY unique_membership (team_id, user_id),
    FOREIGN KEY (team_id) REFERENCES teams(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ============================================================
-- TABLE: grades
-- ============================================================
CREATE TABLE grades (
    id              INT AUTO_INCREMENT PRIMARY KEY,
    student_id      INT NOT NULL,
    subject         VARCHAR(100) NOT NULL,
    grade_value     DECIMAL(5,2) DEFAULT NULL,
    letter_grade    VARCHAR(2) DEFAULT NULL,
    semester        VARCHAR(20) DEFAULT 'Fall 2026',
    teacher_id      INT DEFAULT NULL,
    comments        TEXT DEFAULT NULL,
    created_at      TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at      TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

    INDEX idx_student (student_id),
    INDEX idx_teacher (teacher_id),
    FOREIGN KEY (student_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (teacher_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- ============================================================
-- TABLE: challenges
-- ============================================================
CREATE TABLE challenges (
    id              INT AUTO_INCREMENT PRIMARY KEY,
    title           VARCHAR(150) NOT NULL,
    description     TEXT NOT NULL,
    hint            TEXT DEFAULT NULL,
    difficulty      ENUM('easy','medium','hard') DEFAULT 'easy',
    flag            VARCHAR(255) NOT NULL,
    points          INT NOT NULL DEFAULT 100,
    order_num       INT NOT NULL DEFAULT 1,
    is_active       TINYINT(1) DEFAULT 1,
    created_at      TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at      TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

    INDEX idx_order (order_num),
    INDEX idx_active (is_active)
) ENGINE=InnoDB;

-- ============================================================
-- TABLE: submissions
-- ============================================================
CREATE TABLE submissions (
    id              INT AUTO_INCREMENT PRIMARY KEY,
    user_id         INT DEFAULT NULL,
    team_id         INT DEFAULT NULL,
    challenge_id    INT NOT NULL,
    submitted_flag  VARCHAR(255) NOT NULL,
    is_correct      TINYINT(1) DEFAULT 0,
    points_awarded  INT DEFAULT 0,
    submitted_at    TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    ip_address      VARCHAR(45) DEFAULT NULL,

    INDEX idx_user (user_id),
    INDEX idx_team (team_id),
    INDEX idx_challenge (challenge_id),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL,
    FOREIGN KEY (team_id) REFERENCES teams(id) ON DELETE SET NULL,
    FOREIGN KEY (challenge_id) REFERENCES challenges(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ============================================================
-- TABLE: leaderboard
-- ============================================================
CREATE TABLE leaderboard (
    id              INT AUTO_INCREMENT PRIMARY KEY,
    team_id         INT NOT NULL UNIQUE,
    total_points    INT DEFAULT 0,
    challenges_solved INT DEFAULT 0,
    last_solve_time DATETIME DEFAULT NULL,
    rank_position   INT DEFAULT NULL,
    updated_at      TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

    FOREIGN KEY (team_id) REFERENCES teams(id) ON DELETE CASCADE,
    INDEX idx_rank (rank_position)
) ENGINE=InnoDB;
