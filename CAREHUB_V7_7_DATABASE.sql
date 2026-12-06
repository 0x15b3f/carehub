-- CareHub V7.7 Database
-- MySQL 8.0+ / MariaDB 10.6+
-- Clean-install schema aligned with the V7.7 frontend workflows.
-- IMPORTANT: This file creates a NEW database carehub_db_v77 and does not drop/overwrite carehub_db.

CREATE DATABASE IF NOT EXISTS carehub_db_v77
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE carehub_db_v77;

-- 1. Accounts and role-specific profiles
CREATE TABLE IF NOT EXISTS users (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  public_id VARCHAR(64) NOT NULL UNIQUE,
  full_name VARCHAR(150) NOT NULL,
  email VARCHAR(190) NOT NULL UNIQUE,
  phone VARCHAR(20) NOT NULL,
  password_hash VARCHAR(255) NOT NULL,
  role ENUM('customer','provider','lab','pharmacy','admin') NOT NULL DEFAULT 'customer',
  status ENUM('pending','approved','active','suspended','rejected') NOT NULL DEFAULT 'active',
  gender ENUM('male','female','other','not_specified') NULL,
  governorate VARCHAR(80) NOT NULL DEFAULT 'الدقهلية',
  city VARCHAR(100) NOT NULL DEFAULT 'المنصورة',
  area VARCHAR(120) NULL,
  address VARCHAR(255) NULL,
  photo_path VARCHAR(500) NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  INDEX idx_users_role_status (role,status)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS provider_profiles (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  user_id BIGINT UNSIGNED NOT NULL UNIQUE,
  service_name VARCHAR(180) NOT NULL,
  service_category VARCHAR(120) NOT NULL,
  qualification VARCHAR(180) NULL,
  university VARCHAR(180) NULL,
  experience_years SMALLINT UNSIGNED NOT NULL DEFAULT 0,
  price DECIMAL(10,2) NULL,
  price_unit VARCHAR(40) NULL,
  bio TEXT NULL,
  certificates TEXT NULL,
  verified BOOLEAN NOT NULL DEFAULT FALSE,
  is_available BOOLEAN NOT NULL DEFAULT TRUE,
  average_rating DECIMAL(3,2) NOT NULL DEFAULT 0,
  review_count INT UNSIGNED NOT NULL DEFAULT 0,
  CONSTRAINT fk_provider_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  INDEX idx_provider_category_available (service_category,is_available,verified)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS lab_profiles (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  user_id BIGINT UNSIGNED NOT NULL UNIQUE,
  organization_name VARCHAR(180) NOT NULL,
  license_number VARCHAR(100) NULL,
  lab_address VARCHAR(255) NOT NULL,
  governorate VARCHAR(80) NOT NULL DEFAULT 'الدقهلية',
  city VARCHAR(100) NOT NULL DEFAULT 'المنصورة',
  area VARCHAR(120) NULL,
  contact_phone VARCHAR(20) NULL,
  contact_email VARCHAR(190) NULL,
  service_description TEXT NULL,
  home_visit_available BOOLEAN NOT NULL DEFAULT TRUE,
  starting_price DECIMAL(10,2) NULL,
  is_verified BOOLEAN NOT NULL DEFAULT FALSE,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_lab_profile_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  INDEX idx_lab_directory (is_verified,home_visit_available,city)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS pharmacy_profiles (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  user_id BIGINT UNSIGNED NOT NULL UNIQUE,
  organization_name VARCHAR(180) NOT NULL,
  license_number VARCHAR(100) NULL,
  pharmacy_address VARCHAR(255) NOT NULL,
  governorate VARCHAR(80) NOT NULL DEFAULT 'الدقهلية',
  city VARCHAR(100) NOT NULL DEFAULT 'المنصورة',
  area VARCHAR(120) NULL,
  contact_phone VARCHAR(20) NULL,
  contact_email VARCHAR(190) NULL,
  delivery_available BOOLEAN NOT NULL DEFAULT TRUE,
  is_verified BOOLEAN NOT NULL DEFAULT FALSE,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_pharmacy_profile_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  INDEX idx_pharmacy_directory (is_verified,delivery_available,city)
) ENGINE=InnoDB;

-- 2. Service catalogue and provider availability
CREATE TABLE IF NOT EXISTS service_catalog (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  service_name VARCHAR(180) NOT NULL,
  category VARCHAR(120) NOT NULL,
  description TEXT NULL,
  default_price DECIMAL(10,2) NULL,
  is_active BOOLEAN NOT NULL DEFAULT TRUE,
  INDEX idx_service_category_active (category,is_active)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS provider_availability (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  provider_user_id BIGINT UNSIGNED NOT NULL,
  available_date DATE NOT NULL,
  start_time TIME NOT NULL,
  end_time TIME NOT NULL,
  slot_status ENUM('available','reserved','blocked') NOT NULL DEFAULT 'available',
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_availability_provider FOREIGN KEY (provider_user_id) REFERENCES users(id) ON DELETE CASCADE,
  UNIQUE KEY uq_provider_slot (provider_user_id,available_date,start_time),
  INDEX idx_availability_date (available_date,slot_status)
) ENGINE=InnoDB;

-- 3. Standard service requests (including urgent home-care requests)
CREATE TABLE IF NOT EXISTS service_bookings (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  booking_code VARCHAR(64) NOT NULL UNIQUE,
  customer_id BIGINT UNSIGNED NULL,
  provider_user_id BIGINT UNSIGNED NULL,
  service_id BIGINT UNSIGNED NULL,
  service_name_snapshot VARCHAR(180) NOT NULL,
  customer_name VARCHAR(150) NOT NULL,
  phone VARCHAR(20) NOT NULL,
  governorate VARCHAR(80) NOT NULL,
  city VARCHAR(100) NOT NULL,
  area VARCHAR(120) NULL,
  address VARCHAR(255) NOT NULL,
  booking_date DATE NULL,
  booking_time TIME NULL,
  is_urgent BOOLEAN NOT NULL DEFAULT FALSE,
  price DECIMAL(10,2) NULL,
  price_unit VARCHAR(40) NULL,
  notes TEXT NULL,
  status VARCHAR(50) NOT NULL DEFAULT 'بانتظار موافقة مقدم الخدمة',
  last_rejected_by BIGINT UNSIGNED NULL,
  accepted_at DATETIME NULL,
  started_at DATETIME NULL,
  completed_at DATETIME NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  CONSTRAINT fk_service_customer FOREIGN KEY (customer_id) REFERENCES users(id) ON DELETE SET NULL,
  CONSTRAINT fk_service_provider FOREIGN KEY (provider_user_id) REFERENCES users(id) ON DELETE SET NULL,
  CONSTRAINT fk_service_catalog FOREIGN KEY (service_id) REFERENCES service_catalog(id) ON DELETE SET NULL,
  CONSTRAINT fk_service_last_reject FOREIGN KEY (last_rejected_by) REFERENCES users(id) ON DELETE SET NULL,
  INDEX idx_service_customer (customer_id,created_at),
  INDEX idx_service_provider_status (provider_user_id,status),
  INDEX idx_service_dispatch (status,is_urgent,city,area)
) ENGINE=InnoDB;

-- 4. Home laboratory booking, tests, results and lab ratings
CREATE TABLE IF NOT EXISTS lab_bookings (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  booking_code VARCHAR(64) NOT NULL UNIQUE,
  customer_id BIGINT UNSIGNED NULL,
  lab_user_id BIGINT UNSIGNED NULL,
  source_emergency_id BIGINT UNSIGNED NULL,
  patient_name VARCHAR(150) NOT NULL,
  phone VARCHAR(20) NOT NULL,
  service_type VARCHAR(120) NULL,
  address VARCHAR(255) NOT NULL,
  governorate VARCHAR(80) NULL,
  city VARCHAR(100) NULL,
  area VARCHAR(120) NULL,
  appointment_date DATE NULL,
  appointment_time TIME NULL,
  status VARCHAR(50) NOT NULL DEFAULT 'بانتظار موافقة المعمل',
  notes TEXT NULL,
  price DECIMAL(10,2) NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  CONSTRAINT fk_lab_booking_customer FOREIGN KEY (customer_id) REFERENCES users(id) ON DELETE SET NULL,
  CONSTRAINT fk_lab_booking_lab FOREIGN KEY (lab_user_id) REFERENCES users(id) ON DELETE SET NULL,
  INDEX idx_lab_booking_customer (customer_id,created_at),
  INDEX idx_lab_booking_lab_status (lab_user_id,status),
  INDEX idx_lab_booking_dispatch (status,lab_user_id,appointment_date)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS lab_booking_tests (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  lab_booking_id BIGINT UNSIGNED NOT NULL,
  test_name VARCHAR(180) NOT NULL,
  notes TEXT NULL,
  CONSTRAINT fk_lab_test_booking FOREIGN KEY (lab_booking_id) REFERENCES lab_bookings(id) ON DELETE CASCADE,
  INDEX idx_lab_test_name (test_name)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS lab_results (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  result_code VARCHAR(64) NOT NULL UNIQUE,
  lab_booking_id BIGINT UNSIGNED NOT NULL,
  lab_user_id BIGINT UNSIGNED NOT NULL,
  customer_id BIGINT UNSIGNED NULL,
  test_name VARCHAR(180) NOT NULL,
  result_text LONGTEXT NOT NULL,
  result_file_path VARCHAR(500) NULL,
  result_date DATE NOT NULL,
  entered_by BIGINT UNSIGNED NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT uq_one_result_per_booking UNIQUE (lab_booking_id),
  CONSTRAINT fk_result_booking FOREIGN KEY (lab_booking_id) REFERENCES lab_bookings(id) ON DELETE CASCADE,
  CONSTRAINT fk_result_lab FOREIGN KEY (lab_user_id) REFERENCES users(id) ON DELETE RESTRICT,
  CONSTRAINT fk_result_customer FOREIGN KEY (customer_id) REFERENCES users(id) ON DELETE SET NULL,
  CONSTRAINT fk_result_entered_by FOREIGN KEY (entered_by) REFERENCES users(id) ON DELETE SET NULL,
  INDEX idx_result_customer (customer_id,result_date),
  INDEX idx_result_lab (lab_user_id,result_date)
) ENGINE=InnoDB;

-- 5. Pharmacy orders and line items
CREATE TABLE IF NOT EXISTS pharmacy_orders (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  order_code VARCHAR(64) NOT NULL UNIQUE,
  customer_id BIGINT UNSIGNED NULL,
  pharmacy_user_id BIGINT UNSIGNED NULL,
  source_emergency_id BIGINT UNSIGNED NULL,
  patient_name VARCHAR(150) NOT NULL,
  phone VARCHAR(20) NOT NULL,
  address VARCHAR(255) NOT NULL,
  governorate VARCHAR(80) NULL,
  city VARCHAR(100) NULL,
  area VARCHAR(120) NULL,
  prescription_path VARCHAR(500) NULL,
  status VARCHAR(60) NOT NULL DEFAULT 'طلب جديد - بانتظار مراجعة الصيدلية',
  pharmacist_note TEXT NULL,
  total_amount DECIMAL(10,2) NULL,
  delivery_fee DECIMAL(10,2) NULL,
  is_urgent BOOLEAN NOT NULL DEFAULT FALSE,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  CONSTRAINT fk_pharmacy_order_customer FOREIGN KEY (customer_id) REFERENCES users(id) ON DELETE SET NULL,
  CONSTRAINT fk_pharmacy_order_pharmacy FOREIGN KEY (pharmacy_user_id) REFERENCES users(id) ON DELETE SET NULL,
  INDEX idx_pharmacy_order_customer (customer_id,created_at),
  INDEX idx_pharmacy_order_pharmacy_status (pharmacy_user_id,status),
  INDEX idx_pharmacy_order_dispatch (status,pharmacy_user_id,is_urgent)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS pharmacy_order_items (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  pharmacy_order_id BIGINT UNSIGNED NOT NULL,
  medicine_name VARCHAR(180) NOT NULL,
  strength VARCHAR(100) NULL,
  quantity VARCHAR(80) NULL,
  notes TEXT NULL,
  unit_price DECIMAL(10,2) NULL,
  CONSTRAINT fk_pharmacy_item_order FOREIGN KEY (pharmacy_order_id) REFERENCES pharmacy_orders(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- 6. Emergency request hub links the public tracking code to the operational record.
CREATE TABLE IF NOT EXISTS emergency_requests (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  request_code VARCHAR(64) NOT NULL UNIQUE,
  customer_id BIGINT UNSIGNED NULL,
  service_type VARCHAR(100) NOT NULL,
  route_type ENUM('provider','lab','pharmacy') NOT NULL,
  linked_service_booking_id BIGINT UNSIGNED NULL,
  linked_lab_booking_id BIGINT UNSIGNED NULL,
  linked_pharmacy_order_id BIGINT UNSIGNED NULL,
  assigned_user_id BIGINT UNSIGNED NULL,
  full_name VARCHAR(150) NOT NULL,
  phone VARCHAR(20) NOT NULL,
  governorate VARCHAR(80) NULL,
  city VARCHAR(100) NOT NULL,
  area VARCHAR(120) NULL,
  address VARCHAR(255) NOT NULL,
  request_details TEXT NULL,
  status VARCHAR(60) NOT NULL DEFAULT 'بانتظار مراجعة الجهة المختصة',
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  CONSTRAINT fk_emergency_customer FOREIGN KEY (customer_id) REFERENCES users(id) ON DELETE SET NULL,
  CONSTRAINT fk_emergency_assignee FOREIGN KEY (assigned_user_id) REFERENCES users(id) ON DELETE SET NULL,
  CONSTRAINT fk_emergency_service FOREIGN KEY (linked_service_booking_id) REFERENCES service_bookings(id) ON DELETE SET NULL,
  CONSTRAINT fk_emergency_lab FOREIGN KEY (linked_lab_booking_id) REFERENCES lab_bookings(id) ON DELETE SET NULL,
  CONSTRAINT fk_emergency_pharmacy FOREIGN KEY (linked_pharmacy_order_id) REFERENCES pharmacy_orders(id) ON DELETE SET NULL,
  INDEX idx_emergency_tracking (request_code,phone),
  INDEX idx_emergency_dispatch (route_type,status,assigned_user_id)
) ENGINE=InnoDB;

-- Emergency-to-operational-record links are stored in emergency_requests to avoid circular dependencies.

-- 7. Reviews: a single review can target a provider booking or a completed lab booking.
CREATE TABLE IF NOT EXISTS reviews (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  customer_id BIGINT UNSIGNED NULL,
  provider_user_id BIGINT UNSIGNED NULL,
  service_booking_id BIGINT UNSIGNED NULL,
  lab_booking_id BIGINT UNSIGNED NULL,
  rating TINYINT UNSIGNED NOT NULL,
  comment TEXT NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT chk_review_rating CHECK (rating BETWEEN 1 AND 5),
  CONSTRAINT chk_review_target CHECK ((service_booking_id IS NOT NULL AND lab_booking_id IS NULL) OR (service_booking_id IS NULL AND lab_booking_id IS NOT NULL)),
  CONSTRAINT uq_review_service UNIQUE (service_booking_id),
  CONSTRAINT uq_review_lab UNIQUE (lab_booking_id),
  CONSTRAINT fk_review_customer FOREIGN KEY (customer_id) REFERENCES users(id) ON DELETE SET NULL,
  CONSTRAINT fk_review_provider FOREIGN KEY (provider_user_id) REFERENCES users(id) ON DELETE SET NULL,
  CONSTRAINT fk_review_service FOREIGN KEY (service_booking_id) REFERENCES service_bookings(id) ON DELETE CASCADE,
  CONSTRAINT fk_review_lab FOREIGN KEY (lab_booking_id) REFERENCES lab_bookings(id) ON DELETE CASCADE,
  INDEX idx_reviews_provider (provider_user_id,created_at)
) ENGINE=InnoDB;

-- 8. Complaints, notifications, favorites and audit trail
CREATE TABLE IF NOT EXISTS complaints (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  complaint_code VARCHAR(64) NOT NULL UNIQUE,
  customer_id BIGINT UNSIGNED NULL,
  related_service_booking_id BIGINT UNSIGNED NULL,
  related_lab_booking_id BIGINT UNSIGNED NULL,
  related_pharmacy_order_id BIGINT UNSIGNED NULL,
  complaint_type VARCHAR(120) NOT NULL,
  details TEXT NOT NULL,
  status ENUM('new','under_review','answered','closed') NOT NULL DEFAULT 'new',
  response TEXT NULL,
  handled_by BIGINT UNSIGNED NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  CONSTRAINT fk_complaint_customer FOREIGN KEY (customer_id) REFERENCES users(id) ON DELETE SET NULL,
  CONSTRAINT fk_complaint_service FOREIGN KEY (related_service_booking_id) REFERENCES service_bookings(id) ON DELETE SET NULL,
  CONSTRAINT fk_complaint_lab FOREIGN KEY (related_lab_booking_id) REFERENCES lab_bookings(id) ON DELETE SET NULL,
  CONSTRAINT fk_complaint_pharmacy FOREIGN KEY (related_pharmacy_order_id) REFERENCES pharmacy_orders(id) ON DELETE SET NULL,
  CONSTRAINT fk_complaint_handler FOREIGN KEY (handled_by) REFERENCES users(id) ON DELETE SET NULL,
  INDEX idx_complaint_status (status,created_at)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS notifications (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  user_id BIGINT UNSIGNED NOT NULL,
  title VARCHAR(180) NOT NULL,
  body TEXT NOT NULL,
  related_type VARCHAR(40) NULL,
  related_code VARCHAR(64) NULL,
  is_read BOOLEAN NOT NULL DEFAULT FALSE,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_notification_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  INDEX idx_notifications_user_read (user_id,is_read,created_at)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS customer_favorites (
  customer_id BIGINT UNSIGNED NOT NULL,
  provider_user_id BIGINT UNSIGNED NOT NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (customer_id,provider_user_id),
  CONSTRAINT fk_favorite_customer FOREIGN KEY (customer_id) REFERENCES users(id) ON DELETE CASCADE,
  CONSTRAINT fk_favorite_provider FOREIGN KEY (provider_user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS booking_status_history (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  entity_type ENUM('service','lab','pharmacy','emergency','complaint') NOT NULL,
  entity_id BIGINT UNSIGNED NOT NULL,
  old_status VARCHAR(60) NULL,
  new_status VARCHAR(60) NOT NULL,
  changed_by BIGINT UNSIGNED NULL,
  note TEXT NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_status_changed_by FOREIGN KEY (changed_by) REFERENCES users(id) ON DELETE SET NULL,
  INDEX idx_status_history_entity (entity_type,entity_id,created_at)
) ENGINE=InnoDB;

-- 9. Initial service catalogue (safe to run more than once)
INSERT INTO service_catalog (service_name,category,description)
SELECT v.service_name,v.category,v.description FROM (
  SELECT 'رعاية كبار السن' service_name,'الرعاية المنزلية' category,'رعاية ومرافقة يومية داخل المنزل وفق احتياجات الأسرة' description
  UNION ALL SELECT 'مرافق ورعاية منزلية','الرعاية المنزلية','مساعدة في الأنشطة اليومية داخل المنزل'
  UNION ALL SELECT 'سحب عينات وتحاليل منزلية','الخدمات الطبية','حجز سحب العينات من المنزل مع معمل طبي'
  UNION ALL SELECT 'طلب الأدوية والتوصيل','الخدمات الصيدلية','إرسال طلب الدواء والوصفة ومتابعة التجهيز والتوصيل'
) v
WHERE NOT EXISTS (SELECT 1 FROM service_catalog s WHERE s.service_name=v.service_name);

-- Implementation notes:
-- * IDs in frontend (CHU-..., CH-..., LAB-..., EM-...) should be stored in public_id/booking_code/request_code.
-- * Passwords must be generated and verified by PHP password_hash()/password_verify(); never store plaintext.
-- * Provider/lab/pharmacy access control must be enforced server-side using the authenticated user id.
-- * Dispatch/claim operations must use transactions and SELECT ... FOR UPDATE to ensure first-claim-wins.
-- * Store uploaded files outside the public web root and save only their paths here.
