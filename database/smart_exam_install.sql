CREATE TABLE IF NOT EXISTS `smart_exam_exam` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `branch_id` int(11) NOT NULL,
  `session_id` int(11) NOT NULL,
  `existing_exam_id` int(11) DEFAULT NULL,
  `term_id` int(11) DEFAULT NULL,
  `class_id` int(11) NOT NULL,
  `section_id` int(11) NOT NULL,
  `subject_id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `exam_mode` enum('omr','ocr') NOT NULL DEFAULT 'omr',
  `template_code` varchar(100) DEFAULT NULL,
  `total_questions` int(11) NOT NULL DEFAULT 0,
  `total_marks` decimal(10,2) NOT NULL DEFAULT 0.00,
  `pass_mark` decimal(10,2) NOT NULL DEFAULT 0.00,
  `negative_mark` decimal(10,2) NOT NULL DEFAULT 0.00,
  `camera_enabled` tinyint(1) NOT NULL DEFAULT 1,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`), KEY `branch_id` (`branch_id`), KEY `class_id` (`class_id`), KEY `subject_id` (`subject_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `smart_exam_question_bank` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `branch_id` int(11) NOT NULL,
  `session_id` int(11) NOT NULL,
  `class_id` int(11) NOT NULL,
  `section_id` int(11) NOT NULL,
  `subject_id` int(11) NOT NULL,
  `question_type` enum('omr','ocr') NOT NULL DEFAULT 'omr',
  `question_title` text NOT NULL,
  `chapter_name` varchar(255) DEFAULT NULL,
  `difficulty_level` varchar(20) DEFAULT 'medium',
  `mark` decimal(10,2) NOT NULL DEFAULT 1.00,
  `answer_key` text DEFAULT NULL,
  `options_json` longtext DEFAULT NULL,
  `explanation` longtext DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`), KEY `branch_id` (`branch_id`), KEY `subject_id` (`subject_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `smart_exam_exam_question` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `exam_id` int(11) NOT NULL,
  `question_bank_id` int(11) NOT NULL,
  `serial_no` int(11) NOT NULL,
  `mark` decimal(10,2) NOT NULL DEFAULT 1.00,
  `answer_key` text DEFAULT NULL,
  PRIMARY KEY (`id`), KEY `exam_id` (`exam_id`), KEY `question_bank_id` (`question_bank_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `smart_exam_omr_scan` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `exam_id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `sheet_code` varchar(150) DEFAULT NULL,
  `scan_source` varchar(50) DEFAULT 'mobile_camera',
  `image_path` varchar(255) DEFAULT NULL,
  `detected_answers` longtext DEFAULT NULL,
  `correct_count` int(11) NOT NULL DEFAULT 0,
  `wrong_count` int(11) NOT NULL DEFAULT 0,
  `blank_count` int(11) NOT NULL DEFAULT 0,
  `obtained_mark` decimal(10,2) NOT NULL DEFAULT 0.00,
  `status` varchar(30) DEFAULT 'uploaded',
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`), KEY `exam_id` (`exam_id`), KEY `student_id` (`student_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `smart_exam_omr_scan_answer` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `scan_id` int(11) NOT NULL,
  `question_no` int(11) NOT NULL,
  `detected_option` varchar(25) DEFAULT NULL,
  `expected_option` varchar(25) DEFAULT NULL,
  `is_correct` tinyint(1) NOT NULL DEFAULT 0,
  `confidence` decimal(5,2) NOT NULL DEFAULT 0.00,
  `review_status` varchar(30) DEFAULT 'pending',
  PRIMARY KEY (`id`), KEY `scan_id` (`scan_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `smart_exam_ocr_sheet` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `exam_id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `sheet_path` varchar(255) DEFAULT NULL,
  `ocr_text` longtext DEFAULT NULL,
  `review_note` longtext DEFAULT NULL,
  `review_status` varchar(30) DEFAULT 'pending',
  `created_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`), KEY `exam_id` (`exam_id`), KEY `student_id` (`student_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
