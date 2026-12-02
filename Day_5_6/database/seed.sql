INSERT INTO students (registration_number, first_name, last_name, email, phone) VALUES
  ('BIT/2024/001', 'Alice',  'Uwase',    'alice@example.com',  '+250780000001'),
  ('BIT/2024/002', 'Bob',    'Mugisha',  'bob@example.com',    '+250780000002'),
  ('BIT/2024/003', 'Claire', 'Ineza',    'claire@example.com', '+250780000003'),
  ('BIT/2024/004', 'David',  'Habimana', 'david@example.com',  '+250780000004'),
  ('BIT/2024/005', 'Emma',   'Kagabo',   'emma@example.com',   '+250780000005');

INSERT INTO supervisors (first_name, last_name, email, department) VALUES
  ('Sarah', 'Namukasa',  'sarah@example.com', 'Computer Science'),
  ('James', 'Okello',    'james@example.com', 'Information Systems'),
  ('Eric',  'Nkurunziza','eric@example.com',  'Software Engineering');

INSERT INTO categories (category_name, description) VALUES
  ('Web development',    'Websites and web applications'),
  ('Mobile development', 'Android and iOS applications'),
  ('Database systems',   'Data modelling, SQL, and storage'),
  ('Cybersecurity',      'Security, privacy, and safe systems');

INSERT INTO projects (title, description, status, student_id, supervisor_id, category_id) VALUES
  ('Student attendance dashboard', 'Track attendance and identify support needs.',   'active',    1, 1, 1),
  ('Small business sales insights','Turn monthly sales records into useful charts.', 'pending',   2, 2, 3),
  ('Campus navigation app','Indoor navigation for new students.',             'completed', 3, 3, 2),
  ('Phishing detection demo','A teaching demo for spotting phishing.',          'pending',   4, 1, 4),
  ('Library management system','A comprehensive library system.',                 'completed', 1, 2, 3),
  ('Course registration portal''Streamlined course registration.',                'active',    2, 3, 1),
  ('Inventory tracker','Stock tracking for small shops.',                 'active',    3, 1, 1);