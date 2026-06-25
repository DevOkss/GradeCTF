-- ============================================================
-- GradeCTF - Seed Data
-- ============================================================

USE gradectf;

-- ============================================================
-- Default Users
-- Passwords are stored as bcrypt hash AND base64 encoded (VULNERABLE)
-- ============================================================

-- Admin: admin123
-- bcrypt hash of 'ics2026'
-- base64: QWNlR3dhcG8==
INSERT INTO users (username, email, password_hash, password_plain, full_name, role, is_active) VALUES
('admin', 'admin@gradectf.local', '$2y$10$YourHashHere12345678901234567890123456789012345678', 'aWNzMjAyNg==', 'System Administrator', 'admin', 1);

-- Teacher 1: teacher123
-- base64: dGVhY2hlcjEyMw==
INSERT INTO users (username, email, password_hash, password_plain, full_name, role, is_active) VALUES
('teacher1', 'teacher1@gradectf.local', '$2y$10$YourHashHere12345678901234567890123456789012345678', 'dGVhY2hlcjEyMw==', 'John Smith', 'teacher', 1);

-- Teacher 2: teach456
-- base64: dGVhY2g0NTY=
INSERT INTO users (username, email, password_hash, password_plain, full_name, role, is_active) VALUES
('teacher2', 'teacher2@gradectf.local', '$2y$10$YourHashHere12345678901234567890123456789012345678', 'dGVhY2g0NTY=', 'Sarah Johnson', 'teacher', 1);

-- Students: student123
-- base64: c3R1ZGVudDEyMw==
INSERT INTO users (username, email, password_hash, password_plain, full_name, role, is_active) VALUES
('student1', 'student1@gradectf.local', '$2y$10$YourHashHere12345678901234567890123456789012345678', 'c3R1ZGVudDEyMw==', 'Alice Williams', 'student', 1),
('student2', 'student2@gradectf.local', '$2y$10$YourHashHere12345678901234567890123456789012345678', 'c3R1ZGVudDEyMw==', 'Bob Brown', 'student', 1),
('student3', 'student3@gradectf.local', '$2y$10$YourHashHere12345678901234567890123456789012345678', 'c3R1ZGVudDEyMw==', 'Charlie Davis', 'student', 1),
('student4', 'student4@gradectf.local', '$2y$10$YourHashHere12345678901234567890123456789012345678', 'c3R1ZGVudDEyMw==', 'Diana Evans', 'student', 1),
('student5', 'student5@gradectf.local', '$2y$10$YourHashHere12345678901234567890123456789012345678', 'c3R1ZGVudDEyMw==', 'Edward Fisher', 'student', 1),
('student6', 'student6@gradectf.local', '$2y$10$YourHashHere12345678901234567890123456789012345678', 'c3R1ZGVudDEyMw==', 'Fiona Garcia', 'student', 1),
('student7', 'student7@gradectf.local', '$2y$10$YourHashHere12345678901234567890123456789012345678', 'c3R1ZGVudDEyMw==', 'George Hill', 'student', 1),
('student8', 'student8@gradectf.local', '$2y$10$YourHashHere12345678901234567890123456789012345678', 'c3R1ZGVudDEyMw==', 'Hannah Irving', 'student', 1),
('student9', 'student9@gradectf.local', '$2y$10$YourHashHere12345678901234567890123456789012345678', 'c3R1ZGVudDEyMw==', 'Ivan Jenkins', 'student', 1),
('student10', 'student10@gradectf.local', '$2y$10$YourHashHere12345678901234567890123456789012345678', 'c3R1ZGVudDEyMw==', 'Julia King', 'student', 1);

-- Spectator: spectator
-- base64: c3BlY3RhdG9y
INSERT INTO users (username, email, password_hash, password_plain, full_name, role, is_active) VALUES
('spectator1', 'spectator@gradectf.local', '$2y$10$YourHashHere12345678901234567890123456789012345678', 'c3BlY3RhdG9y', 'Spectator User', 'spectator', 1);

-- ============================================================
-- Default Challenges
-- ============================================================
INSERT INTO challenges (title, description, hint, difficulty, flag, points, order_num, is_active) VALUES
(
    'Welcome Portal',
    '<p>You''ve discovered a school grading management system. The login form seems suspicious...</p>
<p>Can you find a way in without knowing the credentials?</p>
<p>Remember: The system reveals too much when things go wrong.</p>
<div class="terminal-output">Hint: Try entering something unexpected in the username field.</div>',
    'Login failures reveal too much information. Error messages can be your friend.',
    'easy',
    'GRADCTF{sql_1nj3ct10n_1s_st1ll_d4ng3r0us}',
    100,
    1,
    1
),
(
    'Secret Vault',
    '<p>Now that you''re inside, you notice the admin panel has some interesting pages...</p>
<p>Not everything is visible in the navigation menu. Sometimes developers leave breadcrumbs in the source code.</p>
<p>Look carefully at the HTML comments and hidden elements.</p>
<div class="terminal-output">Challenge: Find the hidden user management page.</div>',
    'Not everything is visible in the navigation menu. Check the source code.',
    'easy',
    'GRADCTF{h1dd3n_us3r_m4n4g3m3nt}',
    150,
    2,
    1
),
(
    'Grade Manipulation',
    '<p>You''ve gained access to a teacher account. The system says grade editing is locked because the semester has ended.</p>
<p>But is the restriction enforced on the server side?</p>
<p>When you finally enable the edit button, the system asks for a confirmation password. Where could that password be hiding?</p>
<div class="terminal-output">Challenge: Bypass the client-side restriction and modify a student''s grade.</div>',
    'Client-side restrictions are not security. Look for hidden authentication tokens.',
    'medium',
    'GRADCTF{cl13nt_s1d3_1s_n0t_s3cur3}',
    200,
    3,
    1
),
(
    'Steganography',
    '<p>Something hidden in plain sight...</p>
<p>Look at the image files in <code>/public/</code></p>
<div class="terminal-output">Challenge: Extract the hidden message from the image.</div>',
    'Try steganography tools on image_new.png',
    'medium',
    'GRADCTF{p1x3l3s_d0nt_l13}',
    250,
    4,
    1
),
(
    'Backup Access',
    '<p>The secrets are locked away behind a password.</p>
<p>You need to find the credentials first.</p>
<div class="terminal-output">Challenge: Access the protected backup directory.</div>',
    'The password was hiding in the pixels',
    'hard',
    'GRADCTF{th3_l4st_s3cr3t_1s_1n_th3_db}',
    300,
    5,
    1
);

-- ============================================================
-- Default Grades (for students)
-- ============================================================
-- teacher1 = Math/Physics, teacher2 = CS/English/History
INSERT INTO grades (student_id, subject, grade_value, letter_grade, semester, teacher_id, comments) VALUES
-- Student 1
(4, 'Mathematics', 92.50, 'A', '2nd Semester 2026', 2, 'Excellent work this semester!'),
(4, 'Physics', 85.00, 'B', '2nd Semester 2026', 2, 'Good understanding of concepts.'),
(4, 'Computer Science', 98.00, 'A+', '2nd Semester 2026', 3, 'Outstanding performance in coding assignments.'),
(4, 'English', 78.50, 'C+', '2nd Semester 2026', 3, 'Needs improvement in essay writing.'),
(4, 'History', 88.00, 'B+', '2nd Semester 2026', 3, 'Good participation in class discussions.'),
-- Student 2
(5, 'Mathematics', 67.00, 'D', '2nd Semester 2026', 2, 'Struggling with algebra concepts.'),
(5, 'Physics', 72.50, 'C', '2nd Semester 2026', 2, 'Average performance.'),
(5, 'Computer Science', 91.00, 'A-', '2nd Semester 2026', 3, 'Strong programming skills.'),
(5, 'English', 84.00, 'B', '2nd Semester 2026', 3, 'Good writing skills.'),
(5, 'History', 76.00, 'C+', '2nd Semester 2026', 3, 'Needs to study more for exams.'),
-- Student 3
(6, 'Mathematics', 95.00, 'A+', '2nd Semester 2026', 2, 'Top of the class!'),
(6, 'Physics', 89.00, 'B+', '2nd Semester 2026', 2, 'Excellent lab work.'),
(6, 'Computer Science', 74.00, 'C', '2nd Semester 2026', 3, 'Average coding abilities.'),
(6, 'English', 91.50, 'A-', '2nd Semester 2026', 3, 'Creative writing skills are impressive.'),
(6, 'History', 82.00, 'B', '2nd Semester 2026', 3, 'Good grasp of historical events.'),
-- Student 4
(7, 'Mathematics', 78.00, 'C+', '2nd Semester 2026', 2, 'Improving steadily.'),
(7, 'Physics', 65.00, 'D', '2nd Semester 2026', 2, 'Needs extra help with physics.'),
(7, 'Computer Science', 88.50, 'B+', '2nd Semester 2026', 3, 'Shows potential in web development.'),
(7, 'English', 70.00, 'C', '2nd Semester 2026', 3, 'Average writing performance.'),
(7, 'History', 93.00, 'A', '2nd Semester 2026', 3, 'Loves history, always engaged.'),
-- Student 5
(8, 'Mathematics', 82.00, 'B', '2nd Semester 2026', 2, 'Solid mathematical foundation.'),
(8, 'Physics', 78.50, 'C+', '2nd Semester 2026', 2, 'Good but needs more practice.'),
(8, 'Computer Science', 95.00, 'A+', '2nd Semester 2026', 3, 'Future software engineer!'),
(8, 'English', 86.00, 'B+', '2nd Semester 2026', 3, 'Well-structured essays.'),
(8, 'History', 71.00, 'C', '2nd Semester 2026', 3, 'Could participate more in class.'),
-- Student 6
(9, 'Mathematics', 88.00, 'B+', '2nd Semester 2026', 2, 'Consistent performance.'),
(9, 'Physics', 82.00, 'B', '2nd Semester 2026', 2, 'Good analytical skills.'),
(9, 'Computer Science', 79.00, 'C+', '2nd Semester 2026', 3, 'Needs to work on debugging skills.'),
(9, 'English', 94.00, 'A', '2nd Semester 2026', 3, 'Excellent literary analysis.'),
(9, 'History', 87.00, 'B+', '2nd Semester 2026', 3, 'Enjoys research projects.'),
-- Student 7
(10, 'Mathematics', 59.50, 'F', '2nd Semester 2026', 2, 'Failing - needs immediate attention.'),
(10, 'Physics', 68.00, 'D', '2nd Semester 2026', 2, 'Barely passing.'),
(10, 'Computer Science', 85.00, 'B', '2nd Semester 2026', 3, 'Good practical skills.'),
(10, 'English', 73.00, 'C', '2nd Semester 2026', 3, 'Average performance.'),
(10, 'History', 80.00, 'B-', '2nd Semester 2026', 3, 'Decent understanding of topics.'),
-- Student 8
(11, 'Mathematics', 90.00, 'A-', '2nd Semester 2026', 2, 'Strong in calculus.'),
(11, 'Physics', 86.50, 'B+', '2nd Semester 2026', 2, 'Good at problem solving.'),
(11, 'Computer Science', 92.00, 'A-', '2nd Semester 2026', 3, 'Excellent algorithm design.'),
(11, 'English', 81.00, 'B', '2nd Semester 2026', 3, 'Clear and concise writing.'),
(11, 'History', 77.00, 'C+', '2nd Semester 2026', 3, 'Average exam scores.'),
-- Student 9
(12, 'Mathematics', 75.00, 'C', '2nd Semester 2026', 2, 'Needs more practice.'),
(12, 'Physics', 80.00, 'B-', '2nd Semester 2026', 2, 'Improving over time.'),
(12, 'Computer Science', 87.00, 'B+', '2nd Semester 2026', 3, 'Good team player in group projects.'),
(12, 'English', 89.50, 'B+', '2nd Semester 2026', 3, 'Strong vocabulary skills.'),
(12, 'History', 84.00, 'B', '2nd Semester 2026', 3, 'Good grasp of timelines.'),
-- Student 10
(13, 'Mathematics', 93.00, 'A', '2nd Semester 2026', 2, 'Brilliant mathematical mind.'),
(13, 'Physics', 91.00, 'A-', '2nd Semester 2026', 2, 'Excellent physics intuition.'),
(13, 'Computer Science', 97.50, 'A+', '2nd Semester 2026', 3, 'Best in the class!'),
(13, 'English', 92.00, 'A-', '2nd Semester 2026', 3, 'Creative and thoughtful writing.'),
(13, 'History', 89.00, 'B+', '2nd Semester 2026', 3, 'Always prepared for class.');

-- ============================================================
-- Update admin with proper bcrypt hash
-- We'll use PHP to generate this, but for now use a placeholder
-- The install script will update these with proper hashes
-- ============================================================
