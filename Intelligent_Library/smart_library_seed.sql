CREATE DATABASE IF NOT EXISTS smart_library_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE smart_library_db;

-- ==========================================================
-- 1. TENGENEZA TABLES KWA COMMAND MOJA
-- ==========================================================

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    reg_number VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    program VARCHAR(50) NOT NULL,
    interests VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS books (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(150) NOT NULL,
    author VARCHAR(100) NOT NULL,
    target_program VARCHAR(50) NOT NULL,
    category_tag VARCHAR(50) NOT NULL,
    cover_image VARCHAR(255) NOT NULL,
    available_copies INT DEFAULT 5
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS borrowings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    book_id INT NOT NULL,
    borrow_date DATETIME DEFAULT CURRENT_TIMESTAMP,
    due_date DATETIME NOT NULL,
    return_date DATETIME NULL,
    status ENUM('borrowed', 'returned', 'overdue') DEFAULT 'borrowed',
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (book_id) REFERENCES books(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS notifications (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    message TEXT NOT NULL,
    is_read TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ==========================================================
-- 2. SAMPLE USERS (Password ya wote: Password123)
-- ==========================================================

INSERT IGNORE INTO users (full_name, reg_number, password, program, interests) VALUES
('Isaac Isack', 'ATC/ICT/2026/001', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'ICT', 'Programming,Networking,Systems'),
('Amina Hassan', 'ATC/ICT/2026/002', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'ICT', 'Programming,Systems'),
('Baraka Mrema', 'ATC/CIV/2026/003', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Civil', 'Structural Analysis,Surveying'),
('Neema Joseph', 'ATC/ELE/2026/004', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Electrical', 'Circuit Theory,Embedded Systems'),
('Kelvin Moshi', 'ATC/BUS/2026/005', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Business', 'Accounting,Management');

-- ==========================================================
-- 3. VITABU 108 VYA KISASA (MODERN ACTUAL BOOKS)
-- ==========================================================

INSERT INTO books (title, author, target_program, category_tag, cover_image, available_copies) VALUES
-- ICT -> Programming (12 books)
('Clean Code: A Handbook of Agile Software Craftsmanship', 'Robert C. Martin', 'ICT', 'Programming', 'clean_code.jpg', 6),
('The Pragmatic Programmer', 'Andrew Hunt & David Thomas', 'ICT', 'Programming', 'pragmatic_programmer.jpg', 5),
('Eloquent JavaScript: A Modern Introduction', 'Marijn Haverbeke', 'ICT', 'Programming', 'eloquent_js.jpg', 7),
('Python Crash Course', 'Eric Matthes', 'ICT', 'Programming', 'python_crash_course.jpg', 8),
('Laravel: Up and Running', 'Matt Stauffer', 'ICT', 'Programming', 'laravel_up_running.jpg', 4),
('PHP & MySQL: Server-side Web Development', 'Jon Duckett', 'ICT', 'Programming', 'php_mysql_duckett.jpg', 6),
('Effective Java', 'Joshua Bloch', 'ICT', 'Programming', 'effective_java.jpg', 5),
('The C Programming Language', 'Brian W. Kernighan & Dennis M. Ritchie', 'ICT', 'Programming', 'c_programming_kr.jpg', 4),
('Refactoring: Improving the Design of Existing Code', 'Martin Fowler', 'ICT', 'Programming', 'refactoring_fowler.jpg', 5),
('You Don’t Know JS Yet: Get Started', 'Kyle Simpson', 'ICT', 'Programming', 'ydkjs_yet.jpg', 6),
('Automate the Boring Stuff with Python', 'Al Sweigart', 'ICT', 'Programming', 'automate_python.jpg', 7),
('Designing Data-Intensive Applications', 'Martin Kleppmann', 'ICT', 'Programming', 'ddia_kleppmann.jpg', 4),

-- ICT -> Networking (12 books)
('Computer Networking: A Top-Down Approach', 'James F. Kurose & Keith W. Ross', 'ICT', 'Networking', 'kurose_networking.jpg', 7),
('CCNA 200-301 Official Cert Guide Vol 1', 'Wendell Odom', 'ICT', 'Networking', 'ccna_vol1.jpg', 6),
('CCNA 200-301 Official Cert Guide Vol 2', 'Wendell Odom', 'ICT', 'Networking', 'ccna_vol2.jpg', 5),
('Wireshark Network Analysis', 'Laura Chappell', 'ICT', 'Networking', 'wireshark_analysis.jpg', 5),
('Practical Packet Analysis', 'Chris Sanders', 'ICT', 'Networking', 'practical_packet.jpg', 4),
('TCP/IP Illustrated, Volume 1', 'Kevin R. Fall & W. Richard Stevens', 'ICT', 'Networking', 'tcpip_illustrated.jpg', 4),
('Network Warrior', 'Gary A. Donahue', 'ICT', 'Networking', 'network_warrior.jpg', 5),
('Nmap Network Scanning', 'Gordon "Fyodor" Lyon', 'ICT', 'Networking', 'nmap_scanning.jpg', 6),
('BGP Architecture and Routing', 'Sam Halabi', 'ICT', 'Networking', 'bgp_routing.jpg', 3),
('Wireless Networking in the Developing World', 'Rob Flickenger', 'ICT', 'Networking', 'wireless_dev_world.jpg', 6),
('Zero Trust Networks', 'Evan Gilman & Doug Barth', 'ICT', 'Networking', 'zero_trust_net.jpg', 5),
('Packet Guide to Routing and Switching', 'Bruce Hartpence', 'ICT', 'Networking', 'packet_guide_rs.jpg', 4),

-- ICT -> Systems (12 books)
('Operating System Concepts', 'Abraham Silberschatz, Peter B. Galvin & Greg Gagne', 'ICT', 'Systems', 'os_concepts.jpg', 8),
('Modern Operating Systems', 'Andrew S. Tanenbaum & Herbert Bos', 'ICT', 'Systems', 'modern_os.jpg', 6),
('The Linux Command Line', 'William Shotts', 'ICT', 'Systems', 'linux_command_line.jpg', 9),
('Linux Bible', 'Christopher Negus', 'ICT', 'Systems', 'linux_bible.jpg', 6),
('Kali Linux Revealed', 'Raphaël Hertzog, Jim O’Gorman & Mati Aharoni', 'ICT', 'Systems', 'kali_revealed.jpg', 5),
('UNIX and Linux System Administration Handbook', 'Evi Nemeth et al.', 'ICT', 'Systems', 'unix_linux_admin.jpg', 4),
('Database System Concepts', 'Abraham Silberschatz, Henry F. Korth & S. Sudarshan', 'ICT', 'Systems', 'db_system_concepts.jpg', 7),
('Computer Organization and Design', 'David A. Patterson & John L. Hennessy', 'ICT', 'Systems', 'comp_org_design.jpg', 5),
('Site Reliability Engineering', 'Betsy Beyer et al.', 'ICT', 'Systems', 'google_sre.jpg', 5),
('Docker Deep Dive', 'Nigel Poulton', 'ICT', 'Systems', 'docker_deep_dive.jpg', 6),
('Kubernetes Up and Running', 'Brendan Burns, Joe Beda & Kelsey Hightower', 'ICT', 'Systems', 'kubernetes_up_running.jpg', 4),
('The Practice of System and Network Administration', 'Thomas A. Limoncelli et al.', 'ICT', 'Systems', 'practice_sysadmin.jpg', 4),

-- Civil -> Structural Analysis (8 books)
('Structural Analysis', 'Russell C. Hibbeler', 'Civil', 'Structural Analysis', 'hibbeler_structural.jpg', 6),
('Reinforced Concrete Design', 'Abi O. Aghayere & George Vigil', 'Civil', 'Structural Analysis', 'reinforced_concrete.jpg', 5),
('Design of Steel Structures', 'Edwin H. Gaylord, Charles N. Gaylord & James E. Stallmeyer', 'Civil', 'Structural Analysis', 'steel_structures.jpg', 4),
('Matrix Analysis of Structures', 'Aslam Kassimali', 'Civil', 'Structural Analysis', 'matrix_structures.jpg', 5),
('Mechanics of Materials', 'Russell C. Hibbeler', 'Civil', 'Structural Analysis', 'mechanics_materials.jpg', 7),
('Finite Element Analysis for Civil Engineers', 'Robert H. Dodds', 'Civil', 'Structural Analysis', 'fea_civil.jpg', 4),
('Prestressed Concrete Analysis and Design', 'Antoine E. Naaman', 'Civil', 'Structural Analysis', 'prestressed_concrete.jpg', 3),
('Seismic Design of Reinforced Concrete Buildings', 'Jack Moehle', 'Civil', 'Structural Analysis', 'seismic_concrete.jpg', 4),

-- Civil -> Surveying (8 books)
('Elementary Surveying: An Introduction to Geomatics', 'Charles D. Ghilani & Paul R. Wolf', 'Civil', 'Surveying', 'elementary_surveying.jpg', 6),
('Surveying for Engineers', 'John Uren & Bill Price', 'Civil', 'Surveying', 'surveying_engineers.jpg', 5),
('GIS Fundamentals: A First Text on Geographic Information Systems', 'Paul Bolstad', 'Civil', 'Surveying', 'gis_fundamentals.jpg', 5),
('Adjustment Computations: Spatial Data Analysis', 'Charles D. Ghilani', 'Civil', 'Surveying', 'adjustment_computations.jpg', 3),
('GPS for Land Surveyors', 'Jan Van Sickle', 'Civil', 'Surveying', 'gps_land_surveyors.jpg', 4),
('Photogrammetry and Remote Sensing', 'Thomas M. Lillesand, Ralph W. Kiefer & Jonathan Chipman', 'Civil', 'Surveying', 'photogrammetry_rs.jpg', 4),
('Engineering Surveying', 'W. Schofield & Mark Breach', 'Civil', 'Surveying', 'engineering_surveying.jpg', 5),
('Hydrographic Surveying', 'John B. Adams & Michael J. Smith', 'Civil', 'Surveying', 'hydrographic_surveying.jpg', 3),

-- Civil -> Geotechnical (8 books)
('Principles of Geotechnical Engineering', 'Braja M. Das & Khaled Sobhan', 'Civil', 'Geotechnical', 'das_geotechnical.jpg', 6),
('Soil Mechanics in Engineering Practice', 'Karl Terzaghi, Ralph B. Peck & Gholamreza Mesri', 'Civil', 'Geotechnical', 'terzaghi_soil_mech.jpg', 5),
('Foundation Analysis and Design', 'Joseph E. Bowles', 'Civil', 'Geotechnical', 'bowles_foundation.jpg', 5),
('Geotechnical Earthquake Engineering', 'Steven L. Kramer', 'Civil', 'Geotechnical', 'geotech_earthquake.jpg', 3),
('Soil Mechanics and Foundations', 'Muni Budhu', 'Civil', 'Geotechnical', 'budhu_soil_foundations.jpg', 6),
('Slope Stability and Stabilization Methods', 'Lee W. Abramson et al.', 'Civil', 'Geotechnical', 'slope_stability.jpg', 4),
('Ground Improvement Techniques', 'P. Purushothama Raj', 'Civil', 'Geotechnical', 'ground_improvement.jpg', 4),
('Rock Mechanics for Underground Mining', 'E.T. Brown & B.H.G. Brady', 'Civil', 'Geotechnical', 'rock_mechanics.jpg', 3),

-- Electrical -> Circuit Theory (8 books)
('Fundamentals of Electric Circuits', 'Charles K. Alexander & Matthew N. O. Sadiku', 'Electrical', 'Circuit Theory', 'sadiku_circuits.jpg', 7),
('Engineering Circuit Analysis', 'William H. Hayt, Jack E. Kemmerly & Steven M. Durbin', 'Electrical', 'Circuit Theory', 'hayt_circuit_analysis.jpg', 6),
('Microelectronic Circuits', 'Adel S. Sedra & Kenneth C. Smith', 'Electrical', 'Circuit Theory', 'sedra_smith_micro.jpg', 5),
('The Art of Electronics', 'Paul Horowitz & Winfield Hill', 'Electrical', 'Circuit Theory', 'art_of_electronics.jpg', 6),
('Signals and Systems', 'Alan V. Oppenheim & Alan S. Willsky', 'Electrical', 'Circuit Theory', 'oppenheim_signals.jpg', 5),
('Electronic Devices and Circuit Theory', 'Robert L. Boylestad & Louis Nashelsky', 'Electrical', 'Circuit Theory', 'boylestad_devices.jpg', 7),
('Linear Circuit Analysis', 'Raymond A. DeCarlo & Pen-Min Lin', 'Electrical', 'Circuit Theory', 'linear_circuit_analysis.jpg', 4),
('RF Circuit Design', 'Chris Bowick', 'Electrical', 'Circuit Theory', 'rf_circuit_design.jpg', 4),

-- Electrical -> Power Systems (8 books)
('Power System Analysis and Design', 'J. Duncan Glover, Mulukutla S. Sarma & Thomas J. Overbye', 'Electrical', 'Power Systems', 'glover_power_systems.jpg', 6),
('Electrical Power Systems', 'C.L. Wadhwa', 'Electrical', 'Power Systems', 'wadhwa_power.jpg', 5),
('Electric Machinery Fundamentals', 'Stephen J. Chapman', 'Electrical', 'Power Systems', 'chapman_machinery.jpg', 6),
('Power Electronics: Converters, Applications, and Design', 'Ned Mohan, Tore M. Undeland & William P. Robbins', 'Electrical', 'Power Systems', 'mohan_power_elec.jpg', 5),
('High Voltage Engineering', 'M.S. Naidu & V. Kamaraju', 'Electrical', 'Power Systems', 'high_voltage_eng.jpg', 4),
('Protection and Switchgear', 'Bhavesh Bhalja, R.P. Maheshwari & Nilesh G. Chothani', 'Electrical', 'Power Systems', 'protection_switchgear.jpg', 4),
('Smart Grid: Fundamentals of Design and Analysis', 'James Momoh', 'Electrical', 'Power Systems', 'smart_grid_momoh.jpg', 5),
('Renewable and Efficient Electric Power Systems', 'Gilbert M. Masters', 'Electrical', 'Power Systems', 'renewable_power_masters.jpg', 5),

-- Electrical -> Embedded Systems (8 books)
('Making Embedded Systems', 'Elecia White', 'Electrical', 'Embedded Systems', 'making_embedded_sys.jpg', 6),
('Embedded C Programming and the Microchip PIC', 'Richard H. Barnett, Larry D. O’Cull & Sarah A. Cox', 'Electrical', 'Embedded Systems', 'embedded_c_pic.jpg', 5),
('The Definitive Guide to ARM Cortex-M3 and Cortex-M4 Processors', 'Joseph Yiu', 'Electrical', 'Embedded Systems', 'arm_cortex_m3_m4.jpg', 5),
('Real-Time Concepts for Embedded Systems', 'Qing Li & Caroline Yao', 'Electrical', 'Embedded Systems', 'rtos_embedded.jpg', 4),
('Designing Embedded Hardware', 'John Catsoulis', 'Electrical', 'Embedded Systems', 'designing_embedded_hw.jpg', 5),
('Programming Embedded Systems in C and C++', 'Michael Barr', 'Electrical', 'Embedded Systems', 'prog_embedded_c_cpp.jpg', 5),
('Internet of Things with ESP32 and MicroPython', 'Marco Schwartz', 'Electrical', 'Embedded Systems', 'iot_esp32_micropython.jpg', 6),
('FPGA Prototyping by Verilog Examples', 'Pong P. Chu', 'Electrical', 'Embedded Systems', 'fpga_verilog.jpg', 4),

-- Business -> Accounting (10 books)
('Financial Accounting', 'Jerry J. Weygandt, Paul D. Kimmel & Donald E. Kieso', 'Business', 'Accounting', 'weygandt_financial_acc.jpg', 7),
('Accounting Principles', 'Jerry J. Weygandt, Paul D. Kimmel & Donald E. Kieso', 'Business', 'Accounting', 'accounting_principles.jpg', 6),
('Cost Accounting: A Managerial Emphasis', 'Charles T. Horngren, Srikant M. Datar & Madhav V. Rajan', 'Business', 'Accounting', 'horngren_cost_acc.jpg', 6),
('Managerial Accounting', 'Ray H. Garrison, Eric W. Noreen & Peter C. Brewer', 'Business', 'Accounting', 'garrison_managerial_acc.jpg', 5),
('Intermediate Accounting', 'Donald E. Kieso, Jerry J. Weygandt & Terry D. Warfield', 'Business', 'Accounting', 'kieso_intermediate_acc.jpg', 5),
('Auditing and Assurance Services', 'Alvin A. Arens, Randal J. Elder & Mark S. Beasley', 'Business', 'Accounting', 'arens_auditing.jpg', 4),
('Corporate Finance', 'Stephen A. Ross, Randolph W. Westerfield & Jeffrey Jaffe', 'Business', 'Accounting', 'ross_corporate_finance.jpg', 6),
('Principles of Corporate Finance', 'Richard A. Brealey, Stewart C. Myers & Franklin Allen', 'Business', 'Accounting', 'brealey_myers_finance.jpg', 5),
('Accounting Information Systems', 'Marshall B. Romney & Paul John Steinbart', 'Business', 'Accounting', 'romney_ais.jpg', 4),
('International Financial Reporting Standards (IFRS) Guide', 'Ernst & Young', 'Business', 'Accounting', 'ifrs_guide.jpg', 4),

-- Business -> Marketing (9 books)
('Principles of Marketing', 'Philip Kotler & Gary Armstrong', 'Business', 'Marketing', 'kotler_principles_mkt.jpg', 8),
('Marketing Management', 'Philip Kotler & Kevin Lane Keller', 'Business', 'Marketing', 'kotler_mkt_management.jpg', 7),
('Digital Marketing Strategy', 'Simon Kingsnorth', 'Business', 'Marketing', 'digital_mkt_strategy.jpg', 6),
('Consumer Behavior', 'Leon G. Schiffman & Leslie Lazar Kanuk', 'Business', 'Marketing', 'consumer_behavior.jpg', 5),
('Building a StoryBrand', 'Donald Miller', 'Business', 'Marketing', 'building_storybrand.jpg', 6),
('Contagious: Why Things Catch On', 'Jonah Berger', 'Business', 'Marketing', 'contagious_berger.jpg', 5),
('Influence: The Psychology of Persuasion', 'Robert B. Cialdini', 'Business', 'Marketing', 'cialdini_influence.jpg', 7),
('Blue Ocean Strategy', 'W. Chan Kim & Renée Mauborgne', 'Business', 'Marketing', 'blue_ocean_strategy.jpg', 6),
('Marketing Research', 'Naresh K. Malhotra', 'Business', 'Marketing', 'malhotra_mkt_research.jpg', 4),

-- Business -> Management (9 books)
('Organizational Behavior', 'Stephen P. Robbins & Timothy A. Judge', 'Business', 'Management', 'robbins_org_behavior.jpg', 7),
('The Lean Startup', 'Eric Ries', 'Business', 'Management', 'lean_startup.jpg', 7),
('Good to Great', 'Jim Collins', 'Business', 'Management', 'good_to_great.jpg', 6),
('Principles: Life and Work', 'Ray Dalio', 'Business', 'Management', 'ray_dalio_principles.jpg', 5),
('Project Management: A Systems Approach', 'Harold Kerzner', 'Business', 'Management', 'kerzner_project_mgmt.jpg', 5),
('Supply Chain Management: Strategy, Planning, and Operation', 'Sunil Chopra & Peter Meindl', 'Business', 'Management', 'chopra_supply_chain.jpg', 5),
('Human Resource Management', 'Gary Dessler', 'Business', 'Management', 'dessler_hrm.jpg', 6),
('Competitive Strategy', 'Michael E. Porter', 'Business', 'Management', 'porter_competitive_strategy.jpg', 5),
('Measure What Matters', 'John Doerr', 'Business', 'Management', 'measure_what_matters.jpg', 4);