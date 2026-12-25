CREATE DATABASE IF NOT EXISTS campus_flow;
USE campus_flow;

CREATE TABLE IF NOT EXISTS buildings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(150) NOT NULL,
    location VARCHAR(200) NOT NULL,
    floors INT NOT NULL,
    total_rooms INT NOT NULL DEFAULT 0,
    status ENUM('Active', 'Inactive') NOT NULL DEFAULT 'Active',
    description TEXT
);

INSERT IGNORE INTO buildings (id, name, location, floors, total_rooms, status, description) VALUES
(1,  'D-Building (Engineering & Science)', 'AIUB Main Campus, Kuratoli, Dhaka', 10, 0, 'Active', 'Engineering and Science building.'),
(2,  'C-Building',                         'AIUB Main Campus, Kuratoli, Dhaka', 7,  0, 'Active', 'C-Building, campus facilities.'),
(3,  'Cafeteria and Food Court',           'AIUB Main Campus, Kuratoli, Dhaka', 2,  0, 'Active', 'Campus cafeteria and food court.'),
(4,  'Annex 1',                            'AIUB Main Campus, Kuratoli, Dhaka', 1,  0, 'Active', 'Campus annex building.'),
(5,  'Annex 2',                            'AIUB Main Campus, Kuratoli, Dhaka', 2,  0, 'Active', 'Campus annex building.'),
(6,  'Annex 3',                            'AIUB Main Campus, Kuratoli, Dhaka', 2,  0, 'Active', 'Campus annex building.'),
(7,  'Annex 4',                            'AIUB Main Campus, Kuratoli, Dhaka', 2,  0, 'Active', 'Campus annex building.'),
(8,  'Annex 5',                            'AIUB Main Campus, Kuratoli, Dhaka', 1,  0, 'Active', 'Campus annex building.'),
(9,  'Annex 6',                            'AIUB Main Campus, Kuratoli, Dhaka', 2,  0, 'Active', 'Campus annex building.'),
(10, 'Annex 7',                            'AIUB Main Campus, Kuratoli, Dhaka', 4,  0, 'Active', 'Campus annex building.'),
(11, 'Annex 8',                            'AIUB Main Campus, Kuratoli, Dhaka', 1,  0, 'Active', 'Campus annex building.'),
(12, 'Parking & Service Areas',            'AIUB Main Campus, Kuratoli, Dhaka', 1,  0, 'Active', 'Campus parking and service areas.');

CREATE TABLE IF NOT EXISTS rooms (
    id INT AUTO_INCREMENT PRIMARY KEY,
    room_number VARCHAR(50) NOT NULL,
    building_id INT NOT NULL,
    floor INT NOT NULL,
    type VARCHAR(50) NOT NULL,
    capacity INT NOT NULL,
    status ENUM('Active', 'Inactive') NOT NULL DEFAULT 'Active',
    description TEXT,
    FOREIGN KEY (building_id) REFERENCES buildings(id) ON DELETE CASCADE
);
