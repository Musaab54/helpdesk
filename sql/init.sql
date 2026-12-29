CREATE TABLE users(
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('customer','agent','admin') NOT NULL DEFAULT 'customer',
    full_name VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)DEFAULT CHARSET=utf8mb4;

CREATE TABLE tickets (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  subject VARCHAR(200) NOT NULL,
  body TEXT NOT NULL,
  status ENUM('open','pending','closed') NOT NULL DEFAULT 'open',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id)
) DEFAULT CHARSET=utf8mb4;

CREATE TABLE replies (
  id INT AUTO_INCREMENT PRIMARY KEY,
  ticket_id INT NOT NULL,
  user_id INT NOT NULL,
  message TEXT NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (ticket_id) REFERENCES tickets(id),
  FOREIGN KEY (user_id) REFERENCES users(id)
) DEFAULT CHARSET=utf8mb4;

CREATE TABLE attachments (
  id INT AUTO_INCREMENT PRIMARY KEY,
  ticket_id INT NOT NULL,
  filename VARCHAR(255) NOT NULL,
  original_name VARCHAR(255) NOT NULL,
  uploaded_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (ticket_id) REFERENCES tickets(id)
) DEFAULT CHARSET=utf8mb4;

CREATE TABLE password_resets (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  token VARCHAR(64) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id)
) DEFAULT CHARSET=utf8mb4;

INSERT INTO users(username, email, password, role, full_name)VALUES
('sara',   'sara@helpdesk.local',   MD5('sara123'),   'customer', 'Sara Ahmed'),
('omar',   'omar@helpdesk.local',   MD5('omar123'),   'customer','Omar Hassan'),
('laila',  'laila@helpdesk.local',  MD5('laila123'),  'customer','Laila Mostafa'),
('agent1', 'agent1@helpdesk.local', MD5('agent123'),  'agent','Khaled Support'),
('agent2', 'agent2@helpdesk.local', MD5('agent456'),  'agent','Nour Support'),
('admin',  'admin@helpdesk.local',  MD5('admin123'),  'admin','Admin');

INSERT INTO tickets (user_id, subject, body, status) VALUES
(1, 'Cannot log in to my account', 'I reset my password but it still says invalid credentials.','open'),
(1, 'Invoice missing for March',   'I did not receive my March invoice by email.','pending'),
(2, 'App crashes on startup',      'The mobile app closes right after the splash screen.','open'),
(2, 'Change my email address',     'Please update my email to a new one.','closed'),
(3, 'Refund request',              'I was charged twice for the same order.','open');

INSERT INTO replies (ticket_id, user_id, message) VALUES
(1, 4, 'Hello Sara, can you tell us which browser you are using?'),
(1, 1, 'I am using Firefox on Windows.'),
(3, 5, 'We are looking into the crash. Which phone model do you have?');
