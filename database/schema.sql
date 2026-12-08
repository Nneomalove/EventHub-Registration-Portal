CREATE DATABASE IF NOT EXISTS eventhub
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE eventhub;

CREATE TABLE IF NOT EXISTS admins (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(190) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS events (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(160) NOT NULL,
    slug VARCHAR(190) NOT NULL UNIQUE,
    description TEXT NOT NULL,
    venue VARCHAR(190) NOT NULL,
    event_date DATETIME NOT NULL,
    capacity INT UNSIGNED NOT NULL DEFAULT 100,
    is_published TINYINT(1) NOT NULL DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_events_date (event_date),
    INDEX idx_events_published (is_published)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS registrations (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    event_id BIGINT UNSIGNED NOT NULL,
    full_name VARCHAR(120) NOT NULL,
    email VARCHAR(190) NOT NULL,
    phone VARCHAR(30) NOT NULL,
    ticket_code VARCHAR(24) NOT NULL UNIQUE,
    status ENUM('CONFIRMED','CANCELLED') NOT NULL DEFAULT 'CONFIRMED',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_registrations_event FOREIGN KEY (event_id)
        REFERENCES events(id) ON DELETE CASCADE,
    UNIQUE KEY uq_event_email (event_id, email),
    INDEX idx_registration_name (full_name),
    INDEX idx_registration_status (status)
) ENGINE=InnoDB;

INSERT INTO events (title, slug, description, venue, event_date, capacity, is_published)
VALUES
('Build With Purpose', 'build-with-purpose',
 'A practical community meetup for people building useful digital products. Hear short talks, meet other builders, and leave with ideas you can put into action.',
 'Innovation Hub, Abuja', DATE_ADD(NOW(), INTERVAL 14 DAY), 120, 1),
('Digital Skills Workshop', 'digital-skills-workshop',
 'A beginner-friendly workshop covering modern digital skills, portfolio building, and pathways into technology careers.',
 'Civic Centre, Lagos', DATE_ADD(NOW(), INTERVAL 28 DAY), 80, 1)
ON DUPLICATE KEY UPDATE title = VALUES(title);
