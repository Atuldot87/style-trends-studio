-- ============================================================
--  Style Trends Studio  –  Complete Database Setup Script
--  Run this ONCE on a fresh MySQL server.
--  Default admin login:  username=admin  password=Admin@123
-- ============================================================

CREATE DATABASE IF NOT EXISTS style_trend_studio
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE style_trend_studio;

-- ── employees ────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS employees (
  id          INT AUTO_INCREMENT PRIMARY KEY,
  emp_code    VARCHAR(20)  UNIQUE NOT NULL,
  name        VARCHAR(100) NOT NULL,
  phone       VARCHAR(15),
  role        VARCHAR(60)  DEFAULT 'Stylist',
  active      TINYINT(1)   DEFAULT 1,
  created_at  TIMESTAMP    DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ── services ─────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS services (
  id            INT AUTO_INCREMENT PRIMARY KEY,
  category      VARCHAR(100) NOT NULL,
  service_name  VARCHAR(200) NOT NULL,
  price_min     DECIMAL(10,2) NOT NULL DEFAULT 0,
  price_max     DECIMAL(10,2) DEFAULT NULL,
  duration_mins INT          DEFAULT 30,
  gender        ENUM('unisex','male','female') DEFAULT 'unisex',
  active        TINYINT(1)   DEFAULT 1,
  sort_order    INT          DEFAULT 0
) ENGINE=InnoDB;

-- ── bookings ─────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS bookings (
  id             INT AUTO_INCREMENT PRIMARY KEY,
  booking_ref    VARCHAR(25)  UNIQUE NOT NULL,
  customer_name  VARCHAR(100) NOT NULL,
  customer_phone VARCHAR(15)  NOT NULL,
  customer_email VARCHAR(120),
  service_id     INT          DEFAULT NULL,
  service_name   VARCHAR(200) DEFAULT NULL,
  booking_date   DATE         NOT NULL,
  time_slot      VARCHAR(20)  NOT NULL,
  notes          TEXT,
  status         ENUM('pending','confirmed','completed','cancelled') DEFAULT 'confirmed',
  payment_mode   ENUM('cash','online','upi','card','pay_on_arrival') DEFAULT 'pay_on_arrival',
  payment_status ENUM('pending','paid','refunded') DEFAULT 'pending',
  amount         DECIMAL(10,2) DEFAULT 0.00,
  cancel_reason  TEXT,
  created_at     TIMESTAMP    DEFAULT CURRENT_TIMESTAMP,
  updated_at     TIMESTAMP    DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (service_id) REFERENCES services(id) ON DELETE SET NULL,
  INDEX idx_date_slot  (booking_date, time_slot),
  INDEX idx_phone      (customer_phone),
  INDEX idx_ref        (booking_ref)
) ENGINE=InnoDB;

-- ── bills ────────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS bills (
  id              INT AUTO_INCREMENT PRIMARY KEY,
  bill_no         VARCHAR(30)  UNIQUE NOT NULL,
  booking_id      INT          DEFAULT NULL,
  customer_name   VARCHAR(100) NOT NULL,
  customer_phone  VARCHAR(15),
  employee_id     INT          DEFAULT NULL,
  employee_name   VARCHAR(100),
  employee_code   VARCHAR(20),
  bill_date       DATE         NOT NULL,
  subtotal        DECIMAL(10,2) DEFAULT 0.00,
  discount        DECIMAL(10,2) DEFAULT 0.00,
  gst             DECIMAL(10,2) DEFAULT 0.00,
  total           DECIMAL(10,2) DEFAULT 0.00,
  payment_mode    ENUM('cash','upi','card','net_banking','wallet','cheque','mixed') DEFAULT 'cash',
  payment_status  ENUM('paid','pending','partial') DEFAULT 'paid',
  notes           TEXT,
  created_at      TIMESTAMP    DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (booking_id)  REFERENCES bookings(id)  ON DELETE SET NULL,
  FOREIGN KEY (employee_id) REFERENCES employees(id) ON DELETE SET NULL,
  INDEX idx_bill_date (bill_date),
  INDEX idx_bill_cust (customer_phone)
) ENGINE=InnoDB;

-- ── bill_items ───────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS bill_items (
  id            INT AUTO_INCREMENT PRIMARY KEY,
  bill_id       INT           NOT NULL,
  service_name  VARCHAR(200)  NOT NULL,
  quantity      INT           DEFAULT 1,
  unit_price    DECIMAL(10,2) NOT NULL,
  total_price   DECIMAL(10,2) NOT NULL,
  FOREIGN KEY (bill_id) REFERENCES bills(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ── reviews ──────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS reviews (
  id             INT AUTO_INCREMENT PRIMARY KEY,
  customer_name  VARCHAR(100) NOT NULL,
  customer_phone VARCHAR(15),
  rating         TINYINT      NOT NULL DEFAULT 5,
  review_text    TEXT         NOT NULL,
  service_name   VARCHAR(200),
  approved       TINYINT(1)   DEFAULT 0,
  created_at     TIMESTAMP    DEFAULT CURRENT_TIMESTAMP,
  CHECK (rating BETWEEN 1 AND 5)
) ENGINE=InnoDB;

-- ── admin_users ──────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS admin_users (
  id            INT AUTO_INCREMENT PRIMARY KEY,
  username      VARCHAR(60)  UNIQUE NOT NULL,
  password_hash VARCHAR(255) NOT NULL,
  full_name     VARCHAR(100),
  role          ENUM('superadmin','admin','staff') DEFAULT 'admin',
  last_login    TIMESTAMP    NULL,
  created_at    TIMESTAMP    DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ── salon_settings ───────────────────────────────────────────
CREATE TABLE IF NOT EXISTS salon_settings (
  id           INT AUTO_INCREMENT PRIMARY KEY,
  setting_key  VARCHAR(80)  UNIQUE NOT NULL,
  setting_val  TEXT,
  updated_at   TIMESTAMP    DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ── DEFAULT DATA ─────────────────────────────────────────────
-- Default admin  (password: Admin@123)
INSERT IGNORE INTO admin_users (username, password_hash, full_name, role)
VALUES ('admin',
        '$2y$12$LrXHwAR1P8x8J9k6L3kFce7wf5wXQq3OqLZJM1DWKiFtAnJh8GlSu',
        'Salon Owner', 'superadmin');

-- Default employee
INSERT IGNORE INTO employees (emp_code, name, phone, role)
VALUES ('STS001','Salon Manager','9709864233','Manager');

-- Salon settings
INSERT IGNORE INTO salon_settings (setting_key, setting_val) VALUES
('salon_name',      'Style Trends Studio'),
('salon_phone',     '9709864233'),
('salon_email',     'styletrendsstudio@gmail.com'),
('salon_address',   'Hatiya Gachhi, Above Killer Showroom, Saharsa, Bihar – 852201'),
('open_time',       '09:00'),
('close_time',      '20:00'),
('slot_duration',   '30'),
('max_slots_day',   '24'),
('gst_percent',     '0'),
('currency_symbol', '₹');

-- ── SERVICES SEED DATA ───────────────────────────────────────
INSERT IGNORE INTO services (category, service_name, price_min, price_max, duration_mins, gender) VALUES
/* ── Men: Hair Cut ── */
('Hair Cut Style (Men)','Baby Hair Cut (Below 10 Years)',130,NULL,20,'male'),
('Hair Cut Style (Men)','Normal Hair Cut',150,NULL,25,'male'),
('Hair Cut Style (Men)','Stylist Hair Cut',200,NULL,30,'male'),
('Hair Cut Style (Men)','Normal Shave',100,NULL,15,'male'),
('Hair Cut Style (Men)','Power Shave',150,NULL,20,'male'),
/* ── Men: Hair Style ── */
('Hair Style (Men)','Hair Wash & Styling',100,NULL,30,'male'),
('Hair Style (Men)','Hair Wash & Ironing',300,NULL,45,'male'),
('Hair Style (Men)','Only Dryers Setting',100,NULL,20,'male'),
('Hair Style (Men)','Hair Wash & Conditioning',70,NULL,25,'male'),
/* ── Men: Hair Colour ── */
('Hair Colour (Men)','Fashion Hair Colour',1000,NULL,60,'male'),
('Hair Colour (Men)','Global Colour',700,NULL,60,'male'),
('Hair Colour (Men)','Full Highlights',1500,NULL,90,'male'),
('Hair Colour (Men)','Par Stricks',200,NULL,20,'male'),
/* ── Men: Texture ── */
('Texture (Men)','Hair Straightening',2500,NULL,120,'male'),
('Texture (Men)','Rebonding',3000,NULL,180,'male'),
('Texture (Men)','Smoothing',2000,NULL,120,'male'),
('Texture (Men)','Keratin Treatment',3000,NULL,180,'male'),
('Texture (Men)','Bio Plastia Treatment',3500,NULL,240,'male'),
/* ── Men: Skin Care ── */
('Skin Care D-Tan & Bleach (Men)','Only Face',400,700,30,'male'),
('Skin Care D-Tan & Bleach (Men)','Under Arms',250,NULL,15,'male'),
('Skin Care D-Tan & Bleach (Men)','Full Hand',500,NULL,30,'male'),
('Skin Care D-Tan & Bleach (Men)','Neck',200,NULL,15,'male'),
('Skin Care D-Tan & Bleach (Men)','Feet',500,NULL,30,'male'),
('Skin Care D-Tan & Bleach (Men)','Full Body',2500,NULL,90,'male'),
/* ── Men: Hair Removal ── */
('Hair Removal (Men)','Eyebrow',30,NULL,10,'male'),
('Hair Removal (Men)','Chicks',40,NULL,10,'male'),
('Hair Removal (Men)','Forehead',30,NULL,10,'male'),
/* ── Men: Waxing ── */
('Waxing (Men)','Full Arms',600,NULL,40,'male'),
('Waxing (Men)','Full Legs',700,NULL,45,'male'),
('Waxing (Men)','Front',700,NULL,40,'male'),
('Waxing (Men)','Back',600,NULL,40,'male'),
('Waxing (Men)','Full Body',3000,NULL,120,'male'),
/* ── Men: Face Clean Up ── */
('Face Clean Up (Men)','Normal Clean Up',700,NULL,45,'male'),
('Face Clean Up (Men)','Deep Cleansing',900,NULL,60,'male'),
('Face Clean Up (Men)','O3+ Clean Up',1000,NULL,60,'male'),
/* ── Men: Makeup ── */
('Makeup (Men)','Pre-Groom Package',9000,NULL,240,'male'),
('Makeup (Men)','Groom Makeup',5500,NULL,180,'male'),
('Makeup (Men)','Reception Makeup',3000,NULL,120,'male'),
('Makeup (Men)','Party Makeup',2000,NULL,90,'male'),
/* ── Women: Hair Cut ── */
('Hair Cut (Women)','Baby Hair Cut',200,NULL,20,'female'),
('Hair Cut (Women)','Basic Hair Cut',300,NULL,30,'female'),
('Hair Cut (Women)','Advance Hair Cut',500,NULL,45,'female'),
/* ── Women: Hair Style ── */
('Hair Style (Women)','Shampoo Conditioning Ironing',600,NULL,60,'female'),
('Hair Style (Women)','Only Ironing',400,NULL,40,'female'),
('Hair Style (Women)','Blow Dry With Shampoo & Conditioning',400,NULL,45,'female'),
('Hair Style (Women)','Normal Hair Du',400,NULL,40,'female'),
('Hair Style (Women)','Advance Hair Du',600,NULL,60,'female'),
('Hair Style (Women)','Tonging',600,NULL,60,'female'),
/* ── Women: Hair Colour ── */
('Hair Colour (Women)','Root Touch Up',700,NULL,45,'female'),
('Hair Colour (Women)','Global Colour',3000,NULL,90,'female'),
('Hair Colour (Women)','Global Highlights',4500,NULL,120,'female'),
('Hair Colour (Women)','Par Stricks',300,NULL,20,'female'),
('Hair Colour (Women)','Balayage Hair Colour',4000,NULL,120,'female'),
('Hair Colour (Women)','Ombre Hair Colour',4000,NULL,120,'female'),
/* ── Women: Texture ── */
('Texture (Women)','Hair Straightening',5000,NULL,180,'female'),
('Texture (Women)','Rebonding',6000,NULL,240,'female'),
('Texture (Women)','Smoothing',5000,NULL,180,'female'),
('Texture (Women)','Keratin Treatment',6000,NULL,240,'female'),
('Texture (Women)','Bio Plastia Treatment',8000,NULL,300,'female'),
('Texture (Women)','Nano Plastia Treatment',6000,NULL,240,'female'),
/* ── Women: Skin Care ── */
('Skin Care D-Tan & Bleach (Women)','Only Face',400,700,30,'female'),
('Skin Care D-Tan & Bleach (Women)','Under Arms',200,NULL,15,'female'),
('Skin Care D-Tan & Bleach (Women)','Full Hand',700,NULL,35,'female'),
('Skin Care D-Tan & Bleach (Women)','Half Hand',400,NULL,25,'female'),
('Skin Care D-Tan & Bleach (Women)','Full Legs',1000,NULL,45,'female'),
('Skin Care D-Tan & Bleach (Women)','Half Legs',600,NULL,30,'female'),
('Skin Care D-Tan & Bleach (Women)','Neck',200,NULL,15,'female'),
('Skin Care D-Tan & Bleach (Women)','Feet',500,NULL,30,'female'),
('Skin Care D-Tan & Bleach (Women)','Front & Back',800,NULL,45,'female'),
('Skin Care D-Tan & Bleach (Women)','Full Body',3000,NULL,120,'female'),
/* ── Women: Hair Removal ── */
('Hair Removal (Women)','Eyebrow Shape',50,NULL,10,'female'),
('Hair Removal (Women)','Chin',50,NULL,10,'female'),
('Hair Removal (Women)','Forehead',50,NULL,10,'female'),
('Hair Removal (Women)','Upper Lips',50,NULL,10,'female'),
('Hair Removal (Women)','Full Face',140,NULL,25,'female'),
/* ── Women: Waxing ── */
('Waxing (Women)','Upper Lips',100,NULL,10,'female'),
('Waxing (Women)','Chin',100,NULL,10,'female'),
('Waxing (Women)','Forehead',110,NULL,10,'female'),
('Waxing (Women)','Under Arms',120,NULL,15,'female'),
('Waxing (Women)','Upper Lips & Chin',150,NULL,15,'female'),
('Waxing (Women)','Half Arms',300,NULL,25,'female'),
('Waxing (Women)','Full Arms',600,NULL,40,'female'),
('Waxing (Women)','Half Legs',600,NULL,40,'female'),
('Waxing (Women)','Full Legs',800,NULL,50,'female'),
('Waxing (Women)','Full Face',400,NULL,30,'female'),
('Waxing (Women)','Full Body',3000,NULL,120,'female'),
('Waxing (Women)','Body Polishing',3000,NULL,120,'female'),
/* ── Unisex: Spa Treatment ── */
('Spa Treatment','Normal Hair Spa',900,NULL,60,'unisex'),
('Spa Treatment','Moisturizing Hair Spa',1100,NULL,70,'unisex'),
('Spa Treatment','Colour Hair Spa',1000,NULL,60,'unisex'),
('Spa Treatment','Frizzy Hair Spa',1100,NULL,70,'unisex'),
('Spa Treatment','Repair Hair Spa',1200,NULL,75,'unisex'),
('Spa Treatment','Dandruff Hair Spa',1400,NULL,75,'unisex'),
('Spa Treatment','Hair Fall Spa Treatment',1700,NULL,90,'unisex'),
('Spa Treatment','Protein Treatment Spa',1700,NULL,90,'unisex'),
/* ── Unisex: Massage ── */
('Massage','Head Massage Incl. Hair Wash',500,NULL,45,'unisex'),
('Massage','Oil Massage with Steam',300,NULL,30,'unisex'),
('Massage','Deep Conditioning',400,NULL,40,'unisex'),
/* ── Unisex: Facials ── */
('Facials','Basic Facial',1000,NULL,60,'unisex'),
('Facials','Whitening Brightening Facial',2000,NULL,75,'unisex'),
('Facials','Anti Ageing Facial',2000,NULL,75,'unisex'),
('Facials','Pigmentation Facial',2500,NULL,90,'unisex'),
('Facials','Gold Facial',2000,NULL,75,'unisex'),
('Facials','Diamond Facial',2500,NULL,90,'unisex'),
('Facials','O3+ Bridal Facial',3500,NULL,120,'unisex'),
('Facials','O3+ Facial',2000,NULL,75,'unisex'),
/* ── Unisex: Face Clean Up ── */
('Face Clean Up','Normal Clean Up',700,NULL,45,'unisex'),
('Face Clean Up','Deep Cleansing',900,NULL,60,'unisex'),
('Face Clean Up','O3+ Clean Up',1000,NULL,60,'unisex'),
/* ── Unisex: Nail Care ── */
('Nail Care','Normal Pedicure',500,NULL,45,'unisex'),
('Nail Care','Normal Manicure',400,NULL,40,'unisex'),
('Nail Care','French Pedicure',700,NULL,60,'unisex'),
('Nail Care','French Manicure',600,NULL,55,'unisex'),
('Nail Care','Advance Pedicure',1000,NULL,75,'unisex'),
('Nail Care','Advance Manicure',800,NULL,70,'unisex'),
/* ── Women: Makeup ── */
('Makeup (Women)','Pre-Bridal Package',12000,NULL,240,'female'),
('Makeup (Women)','Bridal Makeup',10000,15000,300,'female'),
('Makeup (Women)','Engagement / Reception Makeup',5500,NULL,180,'female'),
('Makeup (Women)','Party Makeup',3000,NULL,120,'female'),
('Makeup (Women)','Eyebrow Shaping',50,NULL,10,'female'),
/* ── Women: Mehandi ── */
('Mehandi','Simple Mehandi (Both Hands)',300,NULL,60,'female'),
('Mehandi','Bridal Mehandi (Full)',2000,5000,240,'female'),
('Mehandi','Arabic Mehandi',500,NULL,90,'female'),
('Mehandi','Leg Mehandi',500,NULL,90,'female');

-- ── SAMPLE REVIEWS (pre-approved) ───────────────────────────
INSERT IGNORE INTO reviews (customer_name, customer_phone, rating, review_text, service_name, approved) VALUES
('Priya Sharma',    '9876500001', 5, 'Absolutely loved the bridal makeup! The team is highly professional and the results were stunning. Best salon in Saharsa — hands down!',            'Bridal Makeup', 1),
('Rahul Kumar',     '9876500002', 5, 'Great haircut and styling. Very clean, hygienic salon. Staff is friendly and skilled. Highly recommended for men!',                              'Stylist Hair Cut', 1),
('Anita Singh',     '9876500003', 5, 'The gold facial was absolutely amazing. My skin feels so fresh and glowing after just one session. Will definitely come back!',                 'Gold Facial', 1),
('Deepak Verma',    '9876500004', 4, 'Good experience overall. The protein hair spa was excellent — my hair feels so much smoother. Staff is very professional.',                     'Protein Treatment Spa', 1),
('Sunita Devi',     '9876500005', 5, 'Best salon in Bihar! Pre-bridal package was worth every rupee. My wedding look was absolutely perfect. Thank you STS team!',                   'Pre-Bridal Package', 1),
('Amit Raj',        '9876500006', 4, 'Neat and clean place with good service at reasonable prices. My go-to salon for haircuts now. Always leave looking sharp!',                    'Normal Hair Cut', 1),
('Pooja Kumari',    '9876500007', 5, 'The keratin treatment completely transformed my hair! Frizz is gone and my hair shines like never before. Love this place!',                   'Keratin Treatment', 1),
('Vikash Gupta',    '9876500008', 5, 'Got the groom makeup done here for my wedding. The artist is very talented and understood exactly what I wanted. Highly satisfied!',           'Groom Makeup', 1),
('Meena Devi',      '9876500009', 5, 'The bridal mehandi design was so intricate and beautiful. All my relatives asked who did it! Style Trends Studio is the best!',               'Bridal Mehandi (Full)', 1);
