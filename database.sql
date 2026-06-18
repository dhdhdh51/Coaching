-- ============================================================
--  Premium Rebrandable Coaching Centre Website
--  database.sql  -  MySQL schema + seed data
--  Import via phpMyAdmin or:  mysql -u root -p coaching_centre < database.sql
-- ============================================================

SET NAMES utf8mb4;
SET time_zone = '+00:00';
SET foreign_key_checks = 0;

-- Optional: create & use the database
CREATE DATABASE IF NOT EXISTS `coaching_centre`
  DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `coaching_centre`;

-- ------------------------------------------------------------
-- 1. admin_users
-- ------------------------------------------------------------
DROP TABLE IF EXISTS `admin_users`;
CREATE TABLE `admin_users` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `username` VARCHAR(60) NOT NULL,
  `password_hash` VARCHAR(255) NOT NULL,
  `must_change_password` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_username` (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Default login -> username: admin  /  password: admin123
INSERT INTO `admin_users` (`username`, `password_hash`, `must_change_password`) VALUES
('admin', '$2y$12$yGaQrnq5e120eAcI.sDYgueGWcxE.JObBuCvL9BZjJK.V0L5DP0Lu', 1);

-- ------------------------------------------------------------
-- 2. site_settings  (key/value store)
-- ------------------------------------------------------------
DROP TABLE IF EXISTS `site_settings`;
CREATE TABLE `site_settings` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `setting_key` VARCHAR(80) NOT NULL,
  `setting_value` TEXT,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_key` (`setting_key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `site_settings` (`setting_key`, `setting_value`) VALUES
('institute_name', 'Vidya Path Coaching Centre'),
('logo', ''),
('favicon', ''),
('tagline', 'Your Trusted Partner For Government Exam Success'),
('primary_color', '#0a1f44'),
('secondary_color', '#1e6fff'),
('accent_color', '#ff7a00'),
('currency_symbol', '₹'),
('hero_heading', 'Build Your Future With The Right Guidance'),
('hero_subheading', 'Join our expert-led coaching programs for SSC, Railway, Banking, Police, Defence and competitive exams. Learn with experienced faculty, structured study plans and regular mock tests.'),
('hero_bg_image', ''),
('hero_student_image', ''),
('about_content', 'Founded with a mission to make quality competitive-exam coaching accessible and affordable, our institute has guided thousands of students toward government jobs. We combine experienced faculty, structured study plans, daily practice sets and regular mock tests to ensure every student reaches their full potential.'),
('whatsapp_number', '919999999999'),
('phone_number', '+919999999999'),
('email', 'info@example.com'),
('address', '2nd Floor, Knowledge Plaza, Main Market Road, Your City - 000000'),
('map_embed', '<iframe src="https://www.google.com/maps?q=India&output=embed" width="100%" height="300" style="border:0;" allowfullscreen="" loading="lazy"></iframe>'),
('business_hours', 'Mon - Sat: 7:00 AM - 8:00 PM | Sunday: 9:00 AM - 1:00 PM'),
('instagram_link', 'https://instagram.com/'),
('facebook_link', 'https://facebook.com/'),
('youtube_link', 'https://youtube.com/'),
('footer_text', 'We are committed to helping aspirants achieve their dream government jobs through disciplined preparation and expert mentorship.'),
('google_analytics', ''),
('gsc_verification', ''),
('facebook_pixel', ''),
('default_meta_title', 'Best Coaching Institute | SSC, Railway, Banking, Police & Competitive Exam Preparation'),
('default_meta_description', 'Join our expert-led coaching programs for SSC, Railway, Banking, Police, Defence and competitive exams. Get free demo classes, mock tests, study material and admission guidance.'),
('default_meta_keywords', 'best coaching institute, SSC coaching, railway coaching, banking coaching, police coaching, competitive exam preparation, demo class, coaching centre near me, mock test, study material');

-- ------------------------------------------------------------
-- 3. seo_settings
-- ------------------------------------------------------------
DROP TABLE IF EXISTS `seo_settings`;
CREATE TABLE `seo_settings` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `page_key` VARCHAR(60) NOT NULL,
  `page_name` VARCHAR(120) NOT NULL,
  `meta_title` VARCHAR(255) DEFAULT NULL,
  `meta_description` TEXT,
  `meta_keywords` TEXT,
  `slug` VARCHAR(160) DEFAULT NULL,
  `canonical_url` VARCHAR(255) DEFAULT NULL,
  `robots_meta` VARCHAR(80) DEFAULT 'index, follow',
  `og_title` VARCHAR(255) DEFAULT NULL,
  `og_description` TEXT,
  `og_image` VARCHAR(255) DEFAULT NULL,
  `twitter_title` VARCHAR(255) DEFAULT NULL,
  `twitter_description` TEXT,
  `twitter_image` VARCHAR(255) DEFAULT NULL,
  `schema_json` MEDIUMTEXT,
  `focus_keyword` VARCHAR(160) DEFAULT NULL,
  `custom_header_scripts` MEDIUMTEXT,
  `custom_footer_scripts` MEDIUMTEXT,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_page_key` (`page_key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `seo_settings` (`page_key`, `page_name`, `meta_title`, `meta_description`, `robots_meta`) VALUES
('home', 'Home', 'Best Coaching Institute for SSC, Railway, Banking & Police Exams', 'Expert-led coaching for SSC, Railway, Banking, Police and Defence exams with free demo classes, mock tests and study material.', 'index, follow'),
('about', 'About Us', 'About Us | Trusted Competitive Exam Coaching Centre', 'Learn about our mission, vision, faculty and proven track record of guiding students to government jobs.', 'index, follow'),
('courses', 'Courses', 'Courses | SSC, Railway, Banking, Police & Defence Coaching', 'Explore our complete range of competitive exam courses with structured study plans and expert faculty.', 'index, follow'),
('faculty', 'Faculty', 'Expert Faculty | Experienced Competitive Exam Mentors', 'Meet our experienced faculty members specialising in SSC, Railway, Banking and other competitive exams.', 'index, follow'),
('results', 'Results', 'Results & Selections | Our Student Success Stories', 'See the results and selections achieved by our students across SSC, Railway, Banking and Police exams.', 'index, follow'),
('batches', 'Batches & Timetable', 'Batches & Timetable | Class Schedule', 'Check our latest batch schedule and timetable for offline, online and hybrid classes.', 'index, follow'),
('study-material', 'Study Material', 'Free Study Material, Notes & Previous Year Papers', 'Download free PDF notes, previous year papers, mock test PDFs and current affairs notes.', 'index, follow'),
('gallery', 'Gallery', 'Gallery | Classroom, Events & Result Celebrations', 'Browse photos of our classrooms, faculty, events and student result celebrations.', 'index, follow'),
('demo-booking', 'Free Demo Class Booking', 'Book a Free Demo Class | Try Before You Enroll', 'Book a free demo class, meet our faculty and choose the right course before admission.', 'index, follow'),
('blog', 'Blog', 'Blog | Exam Tips, Notifications & Preparation Strategy', 'Read the latest exam tips, notifications, current affairs and preparation strategies.', 'index, follow'),
('contact', 'Contact', 'Contact Us | Admission Enquiry & Centre Location', 'Contact us for admission enquiries, demo class booking and course information.', 'index, follow'),
('testimonials', 'Testimonials', 'Student Testimonials | Reviews & Success Feedback', 'Read genuine reviews and testimonials from our successful students.', 'index, follow'),
('privacy-policy', 'Privacy Policy', 'Privacy Policy', 'Read our privacy policy regarding the collection and use of your information.', 'index, follow'),
('terms', 'Terms & Conditions', 'Terms & Conditions', 'Read the terms and conditions for using our website and services.', 'index, follow');

-- ------------------------------------------------------------
-- 4. course_categories
-- ------------------------------------------------------------
DROP TABLE IF EXISTS `course_categories`;
CREATE TABLE `course_categories` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `category_name` VARCHAR(120) NOT NULL,
  `category_slug` VARCHAR(140) NOT NULL,
  `sort_order` INT NOT NULL DEFAULT 0,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_cat_slug` (`category_slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `course_categories` (`category_name`, `category_slug`, `sort_order`) VALUES
('SSC Exams', 'ssc-exams', 1),
('Railway Exams', 'railway-exams', 2),
('Banking Exams', 'banking-exams', 3),
('Police & Defence', 'police-defence', 4),
('Teaching Exams', 'teaching-exams', 5),
('Skill Courses', 'skill-courses', 6);

-- ------------------------------------------------------------
-- 5. faculty
-- ------------------------------------------------------------
DROP TABLE IF EXISTS `faculty`;
CREATE TABLE `faculty` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(140) NOT NULL,
  `photo` VARCHAR(255) DEFAULT NULL,
  `subject` VARCHAR(140) DEFAULT NULL,
  `qualification` VARCHAR(180) DEFAULT NULL,
  `experience` VARCHAR(80) DEFAULT NULL,
  `bio` TEXT,
  `specialization` VARCHAR(200) DEFAULT NULL,
  `social_link` VARCHAR(255) DEFAULT NULL,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `faculty` (`name`, `subject`, `qualification`, `experience`, `bio`, `specialization`, `social_link`) VALUES
('Rajesh Sharma', 'Quantitative Aptitude', 'M.Sc Mathematics', '12+ Years', 'Specialist in fast calculation techniques and shortcut methods that help students solve quant questions in seconds.', 'SSC & Banking Quant', 'https://facebook.com/'),
('Anjali Verma', 'English Language', 'MA English, B.Ed', '9+ Years', 'Helps students master grammar, vocabulary and comprehension with a structured daily practice approach.', 'Grammar & Comprehension', 'https://instagram.com/'),
('Vikram Singh', 'Reasoning Ability', 'MCA', '10+ Years', 'Known for breaking down complex reasoning puzzles into simple, repeatable problem-solving frameworks.', 'Logical & Analytical Reasoning', 'https://linkedin.com/'),
('Priya Nair', 'General Awareness', 'MA Political Science', '8+ Years', 'Curates daily current affairs and static GK capsules tailored for SSC, Railway and Banking exams.', 'Current Affairs & Static GK', 'https://facebook.com/');

-- ------------------------------------------------------------
-- 6. courses
-- ------------------------------------------------------------
DROP TABLE IF EXISTS `courses`;
CREATE TABLE `courses` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `category_id` INT UNSIGNED DEFAULT NULL,
  `course_name` VARCHAR(180) NOT NULL,
  `course_slug` VARCHAR(200) NOT NULL,
  `course_image` VARCHAR(255) DEFAULT NULL,
  `short_description` VARCHAR(300) DEFAULT NULL,
  `full_description` MEDIUMTEXT,
  `duration` VARCHAR(80) DEFAULT NULL,
  `regular_fee` DECIMAL(10,2) DEFAULT NULL,
  `offer_fee` DECIMAL(10,2) DEFAULT NULL,
  `batch_type` VARCHAR(120) DEFAULT NULL,
  `course_mode` ENUM('Offline','Online','Hybrid') DEFAULT 'Offline',
  `eligibility` TEXT,
  `syllabus` MEDIUMTEXT,
  `study_material_info` TEXT,
  `mock_test_info` TEXT,
  `faculty_id` INT UNSIGNED DEFAULT NULL,
  `is_featured` TINYINT(1) NOT NULL DEFAULT 0,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `meta_title` VARCHAR(255) DEFAULT NULL,
  `meta_description` TEXT,
  `meta_keywords` TEXT,
  `schema_json` MEDIUMTEXT,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_course_slug` (`course_slug`),
  KEY `idx_cat` (`category_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `courses`
(`category_id`,`course_name`,`course_slug`,`short_description`,`full_description`,`duration`,`regular_fee`,`offer_fee`,`batch_type`,`course_mode`,`eligibility`,`syllabus`,`study_material_info`,`mock_test_info`,`faculty_id`,`is_featured`)
VALUES
(1,'SSC CGL & CHSL','ssc-cgl-chsl','Complete preparation for SSC CGL & CHSL with concept building, practice and mock tests.','<p>Our SSC CGL &amp; CHSL program covers the full syllabus with concept-first teaching, daily practice sets and full-length mock tests. Ideal for graduates and 12th-pass aspirants targeting central government jobs.</p>','6 Months',15000,9999,'Weekday & Weekend','Hybrid','Graduates for CGL, 12th pass for CHSL','Quantitative Aptitude, Reasoning, English, General Awareness','Printed booklets + digital PDFs + daily current affairs','40+ full-length mocks with detailed analysis',1,1),
(2,'Railway NTPC & Group D','railway-ntpc-group-d','Targeted coaching for Railway NTPC and Group D with speed-building practice.','<p>Designed for Railway NTPC &amp; Group D aspirants, this course focuses on speed, accuracy and the exact exam pattern with extensive practice and revision.</p>','5 Months',12000,7999,'Morning & Evening','Offline','10th / 12th / Graduate as per post','Maths, Reasoning, General Science, General Awareness','Topic-wise practice booklets + PYQ sets','30+ sectional and full mocks',3,1),
(3,'Banking PO & Clerk','banking-po-clerk','IBPS & SBI PO/Clerk preparation with prelims + mains coverage.','<p>Comprehensive Banking exam coaching covering Prelims and Mains for IBPS and SBI PO &amp; Clerk, including descriptive writing and interview guidance.</p>','6 Months',18000,11999,'Weekend Batch','Hybrid','Graduate in any discipline','Quant, Reasoning, English, GA, Computer, Descriptive','Bank-specific notes + banking awareness capsule','50+ mocks including sectional tests',1,1),
(4,'Police Constable','police-constable','State Police Constable exam + physical preparation guidance.','<p>Focused written exam preparation for Police Constable recruitment along with physical test guidance and tips.</p>','4 Months',9000,5999,'Morning Batch','Offline','As per state notification','GK, Reasoning, Maths, State-specific subjects','State-specific GK + practice sets','20+ mock tests',4,0),
(4,'NDA & CDS','nda-cds','Defence exam coaching for NDA & CDS with maths and English focus.','<p>Structured coaching for NDA &amp; CDS aspirants covering Mathematics, English and General Ability, with SSB interview orientation.</p>','8 Months',22000,15999,'Weekday Batch','Offline','As per UPSC NDA/CDS notification','Mathematics, English, General Ability Test','Defence-focused notes + SSB orientation','35+ full-length mocks',1,0),
(5,'TET / Teaching Exams','tet-teaching-exams','CTET/STET preparation for aspiring teachers.','<p>Complete preparation for teaching eligibility tests including child development, pedagogy and subject knowledge.</p>','4 Months',10000,6999,'Weekend Batch','Hybrid','As per CTET/STET notification','Child Development & Pedagogy, Language, Maths, EVS','Pedagogy notes + practice questions','20+ topic and full mocks',2,0),
(6,'Spoken English','spoken-english','Build confident, fluent English speaking skills.','<p>A practical spoken English program focused on real conversation practice, vocabulary building and confidence to speak fluently.</p>','3 Months',6000,3999,'Daily Batch','Hybrid','Open to all','Grammar, Conversation, Vocabulary, Public Speaking','Workbook + audio practice material','Weekly speaking assessments',2,0),
(6,'Computer Basics & MS Office','computer-basics-ms-office','Essential computer skills and MS Office training.','<p>Hands-on computer training covering fundamentals, MS Office, internet and typing - useful for exams and jobs alike.</p>','2 Months',5000,2999,'Daily Batch','Offline','Open to all','Computer Fundamentals, MS Word, Excel, PowerPoint, Internet','Practical lab manual','Skill assessment tests',3,0);

-- ------------------------------------------------------------
-- 7. batches
-- ------------------------------------------------------------
DROP TABLE IF EXISTS `batches`;
CREATE TABLE `batches` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `course_id` INT UNSIGNED DEFAULT NULL,
  `faculty_id` INT UNSIGNED DEFAULT NULL,
  `batch_name` VARCHAR(160) NOT NULL,
  `start_date` DATE DEFAULT NULL,
  `end_date` DATE DEFAULT NULL,
  `class_days` VARCHAR(120) DEFAULT NULL,
  `start_time` TIME DEFAULT NULL,
  `end_time` TIME DEFAULT NULL,
  `available_seats` INT DEFAULT 0,
  `course_mode` ENUM('Offline','Online','Hybrid') DEFAULT 'Offline',
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_course` (`course_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `batches`
(`course_id`,`faculty_id`,`batch_name`,`start_date`,`end_date`,`class_days`,`start_time`,`end_time`,`available_seats`,`course_mode`) VALUES
(1,1,'SSC CGL Morning Batch','2026-07-01','2026-12-31','Mon, Tue, Wed, Thu, Fri','07:00:00','09:00:00',25,'Offline'),
(2,3,'Railway Evening Batch','2026-07-05','2026-12-05','Mon, Wed, Fri','18:00:00','20:00:00',30,'Offline'),
(3,1,'Banking Weekend Batch','2026-07-06','2027-01-06','Sat, Sun','10:00:00','13:00:00',20,'Hybrid'),
(4,4,'Police Constable Morning','2026-07-10','2026-11-10','Mon, Tue, Wed, Thu, Fri','06:30:00','08:30:00',35,'Offline'),
(7,2,'Spoken English Daily','2026-07-01','2026-09-30','Mon, Tue, Wed, Thu, Fri, Sat','17:00:00','18:00:00',40,'Hybrid');

-- ------------------------------------------------------------
-- 8. results
-- ------------------------------------------------------------
DROP TABLE IF EXISTS `results`;
CREATE TABLE `results` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `student_name` VARCHAR(140) NOT NULL,
  `student_photo` VARCHAR(255) DEFAULT NULL,
  `exam_name` VARCHAR(160) DEFAULT NULL,
  `achievement` VARCHAR(160) DEFAULT NULL,
  `course_id` INT UNSIGNED DEFAULT NULL,
  `result_year` VARCHAR(10) DEFAULT NULL,
  `description` TEXT,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `results`
(`student_name`,`exam_name`,`achievement`,`course_id`,`result_year`,`description`) VALUES
('Amit Kumar','SSC CGL','Selected - Income Tax Inspector',1,'2025','The structured study plan and mock tests made all the difference in my preparation.'),
('Sneha Patel','IBPS PO','Selected - Probationary Officer',3,'2025','Faculty support and daily practice helped me clear both prelims and mains.'),
('Rohit Yadav','Railway NTPC','Selected - Station Master',2,'2024','Speed-building practice sessions were exactly what I needed.'),
('Kavita Singh','SSC CHSL','Rank 142 - LDC',1,'2025','Regular doubt-clearing sessions kept me on track throughout.'),
('Deepak Joshi','State Police','Selected - Constable',4,'2024','The physical guidance along with written coaching was very helpful.'),
('Megha Rao','SBI Clerk','Selected - Junior Associate',3,'2025','I am grateful for the personal attention from every teacher.');

-- ------------------------------------------------------------
-- 9. study_materials
-- ------------------------------------------------------------
DROP TABLE IF EXISTS `study_materials`;
CREATE TABLE `study_materials` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `title` VARCHAR(200) NOT NULL,
  `category` VARCHAR(120) DEFAULT NULL,
  `description` TEXT,
  `file_path` VARCHAR(255) DEFAULT NULL,
  `external_link` VARCHAR(255) DEFAULT NULL,
  `access_type` ENUM('free','enquiry') NOT NULL DEFAULT 'free',
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `study_materials`
(`title`,`category`,`description`,`external_link`,`access_type`) VALUES
('SSC CGL Tier-1 Quick Revision Notes','Free PDF Notes','Concise revision notes covering all Tier-1 topics.','#','free'),
('Railway NTPC Previous Year Papers','Previous Year Papers','Solved previous year question papers for NTPC.','#','free'),
('Banking Reasoning Practice Set','Practice Sets','High-yield reasoning practice questions with answers.','#','enquiry'),
('Monthly Current Affairs Capsule','Current Affairs Notes','Latest current affairs compiled for all competitive exams.','#','free'),
('Full Length Mock Test - SSC CGL','Mock Test PDFs','A full-length practice mock paper with answer key.','#','enquiry'),
('Complete Exam Syllabus Booklet','Exam Syllabus','Detailed syllabus for all major government exams.','#','free');

-- ------------------------------------------------------------
-- 10. gallery
-- ------------------------------------------------------------
DROP TABLE IF EXISTS `gallery`;
CREATE TABLE `gallery` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `title` VARCHAR(180) DEFAULT NULL,
  `image` VARCHAR(255) NOT NULL,
  `category` VARCHAR(120) DEFAULT NULL,
  `sort_order` INT NOT NULL DEFAULT 0,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- 11. testimonials
-- ------------------------------------------------------------
DROP TABLE IF EXISTS `testimonials`;
CREATE TABLE `testimonials` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `student_name` VARCHAR(140) NOT NULL,
  `photo` VARCHAR(255) DEFAULT NULL,
  `course_name` VARCHAR(160) DEFAULT NULL,
  `rating` TINYINT DEFAULT 5,
  `review` TEXT,
  `city` VARCHAR(120) DEFAULT NULL,
  `video_url` VARCHAR(255) DEFAULT NULL,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `testimonials`
(`student_name`,`course_name`,`rating`,`review`,`city`) VALUES
('Pooja Mehta','Banking PO & Clerk',5,'The teachers are extremely supportive and the mock tests are very close to the real exam. Highly recommended!','Jaipur'),
('Arjun Reddy','SSC CGL & CHSL',5,'Concept clarity here is excellent. I improved my quant score dramatically in just three months.','Hyderabad'),
('Neha Gupta','Railway NTPC & Group D',4,'Affordable fees and great study material. The doubt sessions helped me a lot.','Lucknow'),
('Sahil Khan','Spoken English',5,'I can now speak English confidently. The daily practice approach really works.','Delhi');

-- ------------------------------------------------------------
-- 12. demo_bookings
-- ------------------------------------------------------------
DROP TABLE IF EXISTS `demo_bookings`;
CREATE TABLE `demo_bookings` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `student_name` VARCHAR(140) NOT NULL,
  `parent_name` VARCHAR(140) DEFAULT NULL,
  `phone` VARCHAR(20) NOT NULL,
  `whatsapp` VARCHAR(20) DEFAULT NULL,
  `email` VARCHAR(160) DEFAULT NULL,
  `city` VARCHAR(120) DEFAULT NULL,
  `course_id` INT UNSIGNED DEFAULT NULL,
  `preferred_batch` VARCHAR(160) DEFAULT NULL,
  `preferred_date` DATE DEFAULT NULL,
  `preferred_time` VARCHAR(60) DEFAULT NULL,
  `class_mode` ENUM('Offline','Online') DEFAULT 'Offline',
  `message` TEXT,
  `status` ENUM('new','contacted','confirmed','attended','converted','cancelled') NOT NULL DEFAULT 'new',
  `notes` TEXT,
  `follow_up_date` DATE DEFAULT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- 13. admission_enquiries
-- ------------------------------------------------------------
DROP TABLE IF EXISTS `admission_enquiries`;
CREATE TABLE `admission_enquiries` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(140) NOT NULL,
  `phone` VARCHAR(20) NOT NULL,
  `email` VARCHAR(160) DEFAULT NULL,
  `course_id` INT UNSIGNED DEFAULT NULL,
  `city` VARCHAR(120) DEFAULT NULL,
  `message` TEXT,
  `status` ENUM('new','contacted','interested','follow_up','admitted','not_interested') NOT NULL DEFAULT 'new',
  `notes` TEXT,
  `follow_up_date` DATE DEFAULT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- 14. blog_posts
-- ------------------------------------------------------------
DROP TABLE IF EXISTS `blog_posts`;
CREATE TABLE `blog_posts` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `title` VARCHAR(220) NOT NULL,
  `slug` VARCHAR(240) NOT NULL,
  `category` VARCHAR(120) DEFAULT NULL,
  `author` VARCHAR(140) DEFAULT NULL,
  `featured_image` VARCHAR(255) DEFAULT NULL,
  `content` MEDIUMTEXT,
  `meta_title` VARCHAR(255) DEFAULT NULL,
  `meta_description` TEXT,
  `meta_keywords` TEXT,
  `canonical_url` VARCHAR(255) DEFAULT NULL,
  `schema_json` MEDIUMTEXT,
  `status` ENUM('draft','published') NOT NULL DEFAULT 'draft',
  `published_at` DATETIME DEFAULT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_blog_slug` (`slug`),
  KEY `idx_status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `blog_posts`
(`title`,`slug`,`category`,`author`,`content`,`meta_title`,`meta_description`,`status`,`published_at`) VALUES
('How to Start Your SSC CGL Preparation From Zero','how-to-start-ssc-cgl-preparation','Exam Strategy','Admin','<p>Starting your SSC CGL journey can feel overwhelming. Begin with understanding the exam pattern, build a realistic daily timetable, and focus on concept clarity before jumping into mock tests. Consistency beats intensity - studying four focused hours every day for six months will take you further than occasional marathon sessions.</p><p>Divide your day across Quant, Reasoning, English and General Awareness. Revise daily, attempt sectional tests weekly, and analyse every mistake.</p>','How to Start SSC CGL Preparation From Zero','A step-by-step beginner guide to starting your SSC CGL preparation the right way.','published','2026-06-01 10:00:00'),
('Top 5 Time Management Tips for Competitive Exams','time-management-tips-competitive-exams','Preparation Tips','Admin','<p>Time management is the single biggest differentiator between selected and non-selected candidates. Use the Pomodoro technique, prioritise high-weight topics, and never skip revision. Practising with a timer trains your brain to perform under real exam pressure.</p>','Top 5 Time Management Tips for Competitive Exams','Practical time management strategies to boost your competitive exam score.','published','2026-06-05 10:00:00'),
('Why Mock Tests Are Essential Before Any Government Exam','why-mock-tests-are-essential','Exam Strategy','Admin','<p>Mock tests reveal your real preparation level, expose weak areas, and build exam-day stamina. Treat every mock like the real exam, analyse your performance, and track improvement over time. Students who attempt 30+ full-length mocks consistently outperform those who do not.</p>','Why Mock Tests Are Essential Before Any Government Exam','Discover why regular mock tests are critical for cracking government exams.','published','2026-06-10 10:00:00');

SET foreign_key_checks = 1;

-- ============================================================
--  END OF SCHEMA
-- ============================================================
