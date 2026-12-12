USE comp3700_library;

INSERT INTO books (book_id, title, author, category, status) VALUES
('BK001', 'Foundations of Web Design', 'Maya Reed', 'Computing', 'Available'),
('BK002', 'Java Programming Essentials', 'Omar Hale', 'Computing', 'Borrowed'),
('BK003', 'A Practical Guide to Databases', 'Nora Ellis', 'Computing', 'Available'),
('BK004', 'Calculus for Everyday Problems', 'Avery Cole', 'Mathematics', 'Available'),
('BK005', 'Understanding Computer Systems', 'Sam Rowan', 'Computing', 'Overdue'),
('BK006', 'Research and Academic Writing', 'Lina Hart', 'Study skills', 'Available');

INSERT INTO members (member_id, name, member_type, status, active_loans) VALUES
('MB001', 'Demo Member 01', 'Student', 'Active', 1),
('MB002', 'Demo Member 02', 'Student', 'Active', 1),
('MB003', 'Demo Member 03', 'Teacher', 'Active', 0),
('MB004', 'Demo Member 04', 'Community', 'Inactive', 0),
('MB005', 'Demo Member 05', 'Student', 'Active', 0);

INSERT INTO game_books (book_id, cover, clue) VALUES
('BK001', 'web.svg', 'Learn how to build and arrange web pages.'),
('BK002', 'java.svg', 'Practice writing programs with objects and arrays.'),
('BK003', 'databases.svg', 'Learn how tables, keys and stored records work.'),
('BK004', 'calculus.svg', 'Explore limits, derivatives and integrals.'),
('BK005', 'systems.svg', 'Find out how memory and machine instructions work.'),
('BK006', 'research.svg', 'Learn how to find sources and write a clear report.');

INSERT INTO loans (book_id, member_id, borrowed, due, returned, status, notes) VALUES
('BK002', 'MB001', '2026-10-15', '2026-10-29', NULL, 'Borrowed', 'Java practice'),
('BK005', 'MB002', '2026-10-01', '2026-10-15', NULL, 'Overdue', 'Computer systems revision'),
('BK001', 'MB003', '2026-09-01', '2026-09-15', '2026-09-12', 'Returned', 'Web design lesson'),
('BK003', 'MB005', '2026-09-10', '2026-09-24', '2026-09-22', 'Returned', 'Database homework'),
('BK004', 'MB001', '2026-09-15', '2026-09-29', '2026-09-25', 'Returned', 'Calculus exercises');

-- All names, phone numbers and addresses below are sample project data.
INSERT INTO feedback (member_id, name, phone, email, frequency, rating, comments, consent) VALUES
('MB001', 'Demo Reader', '91234567', 'reader1@example.com', 'Every week', 'Good',
 'The catalog makes it easy to find computing books.', 1),
('MB002', 'Sample Reader', '92345678', 'reader2@example.com', 'Every week', 'Average',
 'More copies of the computer systems book would help.', 1),
('MB003', 'Demo Teacher', '93456789', 'teacher@example.com', 'Every month', 'Good',
 'The book categories are clear and useful for teaching.', 1),
('MB004', 'Sample Visitor', '94567890', 'visitor@example.com', 'Occasionally', 'Poor',
 'I would like more books about academic writing.', 1),
('MB005', 'Demo Student', '95678901', 'student@example.com', 'Every month', 'Good',
 'The fee calculator gives a clear explanation of the total.', 1);

INSERT INTO messages (name, email, topic, message) VALUES
('Demo Reader', 'reader1@example.com', 'books', 'Is the web design book available?'),
('Sample Reader', 'reader2@example.com', 'books', 'When can I borrow the systems book?'),
('Demo Teacher', 'teacher@example.com', 'membership', 'How do I update my member details?'),
('Sample Visitor', 'visitor@example.com', 'feedback', 'The navigation is easy to use on my phone.'),
('Demo Student', 'student@example.com', 'membership', 'Please explain the active membership status.');

-- These five practice accounts use the password demo-only.
INSERT INTO accounts (username, password_hash, role, member_id) VALUES
('demo-user', '$2y$12$zogD7H5x6R8AP3yo6xsnqO.DQJfSgrUhHEX/44LkokpJOS1GoRQia', 'member', 'MB001'),
('demo-reader', '$2y$12$zogD7H5x6R8AP3yo6xsnqO.DQJfSgrUhHEX/44LkokpJOS1GoRQia', 'member', 'MB002'),
('demo-teacher', '$2y$12$zogD7H5x6R8AP3yo6xsnqO.DQJfSgrUhHEX/44LkokpJOS1GoRQia', 'member', 'MB003'),
('demo-visitor', '$2y$12$zogD7H5x6R8AP3yo6xsnqO.DQJfSgrUhHEX/44LkokpJOS1GoRQia', 'member', 'MB004'),
('demo-librarian', '$2y$12$zogD7H5x6R8AP3yo6xsnqO.DQJfSgrUhHEX/44LkokpJOS1GoRQia', 'librarian', 'MB005');

-- One row for each combination of member type and active membership.
INSERT INTO fee_rates
    (member_type, active_member, daily_fine, maximum_fine, discount_percent, printing_rate) VALUES
('Student', 1, 0.200, 5.000, 25, 0.025),
('Student', 0, 0.200, 5.000, 0, 0.025),
('Teacher', 1, 0.200, 5.000, 0, 0.025),
('Teacher', 0, 0.200, 5.000, 0, 0.025),
('Community', 1, 0.200, 5.000, 0, 0.025),
('Community', 0, 0.200, 5.000, 0, 0.025);
