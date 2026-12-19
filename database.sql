-- =========================================================
--  Ali & Basit Car Showroom - Database
--  phpMyAdmin > Import > yeh file select karein > Go
-- =========================================================

CREATE DATABASE IF NOT EXISTS ali_basit_showroom CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
SET NAMES utf8mb4;
USE ali_basit_showroom;

DROP TABLE IF EXISTS orders;
DROP TABLE IF EXISTS messages;
DROP TABLE IF EXISTS cars;
DROP TABLE IF EXISTS admins;

-- ---------- Admin users ----------
CREATE TABLE admins (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    username   VARCHAR(50)  NOT NULL UNIQUE,
    password   VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Default login:  admin / admin123   (login ke baad zaroor change karein)
INSERT INTO admins (username, password) VALUES
('admin', '$2y$10$EXQZosIhloJhq6vOS8EQlutMs0/oPY/kNYL9KoNfDWVl7erFswvdS');

-- ---------- New cars stock ----------
CREATE TABLE cars (
    id           INT AUTO_INCREMENT PRIMARY KEY,
    brand        VARCHAR(60)  NOT NULL,
    model        VARCHAR(80)  NOT NULL,
    variant      VARCHAR(80)  DEFAULT '',
    year         SMALLINT     NOT NULL,
    price        BIGINT       NOT NULL,
    body_type    VARCHAR(30)  NOT NULL DEFAULT 'Sedan',
    fuel         VARCHAR(30)  NOT NULL DEFAULT 'Petrol',
    transmission VARCHAR(30)  NOT NULL DEFAULT 'Automatic',
    engine_cc    INT          NOT NULL DEFAULT 0,
    seats        TINYINT      NOT NULL DEFAULT 5,
    mileage      VARCHAR(40)  DEFAULT '',
    colors       VARCHAR(255) DEFAULT '',
    stock        INT          NOT NULL DEFAULT 0,
    image        VARCHAR(255) DEFAULT '',
    description  TEXT,
    features     TEXT,
    featured     TINYINT(1)   NOT NULL DEFAULT 0,
    created_at   TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ---------- Customer bookings ----------
CREATE TABLE orders (
    id             INT AUTO_INCREMENT PRIMARY KEY,
    car_id         INT NULL,
    car_name       VARCHAR(200) NOT NULL,
    price          BIGINT NOT NULL,
    name           VARCHAR(100) NOT NULL,
    phone          VARCHAR(20)  NOT NULL,
    email          VARCHAR(120) DEFAULT '',
    city           VARCHAR(80)  DEFAULT '',
    color          VARCHAR(60)  DEFAULT '',
    payment_method VARCHAR(30)  DEFAULT 'Full Cash',
    message        TEXT,
    status         VARCHAR(20)  NOT NULL DEFAULT 'Pending',
    created_at     TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (car_id) REFERENCES cars(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- ---------- Contact messages ----------
CREATE TABLE messages (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    name       VARCHAR(100) NOT NULL,
    phone      VARCHAR(20)  NOT NULL,
    email      VARCHAR(120) DEFAULT '',
    subject    VARCHAR(100) DEFAULT '',
    message    TEXT NOT NULL,
    is_read    TINYINT(1) NOT NULL DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ---------- Sample new cars (prices sample hain, admin panel se update karein) ----------
INSERT INTO cars (brand, model, variant, year, price, body_type, fuel, transmission, engine_cc, seats, mileage, colors, stock, image, description, features, featured) VALUES
('Toyota', 'Corolla', 'Altis X 1.6', 2026, 6999000, 'Sedan', 'Petrol', 'Automatic', 1600, 5, '12-14 km/l', 'Super White, Silver Metallic, Black Mica, Grey', 5, 'assets/img/cars/corolla.svg',
 'Toyota Corolla Altis X 1.6 — Pakistan ki sab se bharosemand family sedan. Smooth CVT gearbox, comfortable cabin aur behtareen resale value.',
 'CVT Automatic, Push Start, Climate Control, 7 Airbags, Reverse Camera, Alloy Wheels, Cruise Control, LED Headlamps', 1),

('Honda', 'Civic', 'Oriel 1.5 Turbo', 2026, 9399000, 'Sedan', 'Petrol', 'Automatic', 1500, 5, '13-15 km/l', 'Platinum White, Lunar Silver, Crystal Black, Meteoroid Grey', 3, 'assets/img/cars/civic.svg',
 'Honda Civic Oriel 1.5 Turbo — sporty look, powerful turbo engine aur premium interior. Young drivers ki pasandeeda car.',
 'Turbo Engine, Honda Sensing, Sunroof, Leather Seats, Smart Key, Lane Watch Camera, Paddle Shifters, Dual Zone AC', 1),

('Honda', 'City', 'Aspire 1.5 CVT', 2026, 5849000, 'Sedan', 'Petrol', 'Automatic', 1500, 5, '14-16 km/l', 'Taffeta White, Lunar Silver, Modern Steel, Crystal Black', 6, 'assets/img/cars/city.svg',
 'Honda City Aspire 1.5 — fuel efficient, spacious aur affordable sedan. Shehar aur highway dono ke liye perfect.',
 'CVT Automatic, Push Start, Touchscreen Infotainment, Reverse Camera, Alloy Wheels, Cruise Control', 1),

('Suzuki', 'Alto', 'VXL AGS', 2026, 3290000, 'Hatchback', 'Petrol', 'Automatic', 660, 4, '20-22 km/l', 'White, Silky Silver, Graphite Grey, Red', 8, 'assets/img/cars/alto.svg',
 'Suzuki Alto VXL AGS — sab se zyada fuel average wali automatic city car. Pehli car ke liye behtareen choice.',
 'AGS Automatic, Dual Airbags, ABS, Power Windows, Keyless Entry, Touchscreen', 1),

('Suzuki', 'Swift', 'GLX CVT', 2026, 4899000, 'Hatchback', 'Petrol', 'Automatic', 1200, 5, '16-18 km/l', 'Pearl White, Silky Silver, Fire Red, Blue', 2, 'assets/img/cars/swift.svg',
 'Suzuki Swift GLX CVT — stylish hatchback, zabardast handling aur modern features ke saath.',
 'CVT Automatic, Push Start, Climate Control, Reverse Camera, Alloy Wheels, Android Auto & Apple CarPlay', 1),

('Toyota', 'Fortuner', 'Legender 2.8 4x4', 2026, 19599000, 'SUV', 'Diesel', 'Automatic', 2800, 7, '9-11 km/l', 'Pearl White, Attitude Black, Silver', 2, 'assets/img/cars/fortuner.svg',
 'Toyota Fortuner Legender 2.8 Diesel 4x4 — powerful 7-seater SUV, har raste ke liye tayyar. Shandaar road presence.',
 '4x4 Drive, 2.8 Turbo Diesel, 7 Seats, 360 Camera, Leather Seats, Power Tailgate, Wireless Charging, 7 Airbags', 1),

('Kia', 'Sportage', 'AWD 2.0', 2026, 8999000, 'SUV', 'Petrol', 'Automatic', 2000, 5, '10-12 km/l', 'Snow White Pearl, Steel Grey, Aurora Black, Gravity Blue', 4, 'assets/img/cars/sportage.svg',
 'Kia Sportage AWD — modern family SUV, panoramic sunroof aur all-wheel drive ke saath.',
 'All Wheel Drive, Panoramic Sunroof, Push Start, Ventilated Seats, Electric Parking Brake, 6 Airbags', 0),

('Hyundai', 'Tucson', 'AWD Ultimate', 2026, 9599000, 'SUV', 'Petrol', 'Automatic', 2000, 5, '10-12 km/l', 'Polar White, Phantom Black, Amazon Grey, Titan Grey', 3, 'assets/img/cars/tucson.svg',
 'Hyundai Tucson AWD Ultimate — bold design, smart safety features aur aaraamdeh safar.',
 'All Wheel Drive, Smart Sense Safety, Panoramic Sunroof, Digital Cluster, Wireless Charging, Power Seats', 0),

('MG', 'HS', 'Essence 1.5 Turbo', 2026, 8799000, 'Crossover', 'Petrol', 'Automatic', 1500, 5, '11-13 km/l', 'Dover White, Starry Black, Regal Blue, Diamond Red', 0, 'assets/img/cars/mghs.svg',
 'MG HS Essence — luxury crossover, turbo engine aur feature-packed cabin. (Nayi shipment jald aa rahi hai)',
 '1.5 Turbo, Panoramic Sunroof, 360 Camera, ADAS, Ambient Lighting, Leather Seats', 0);

-- Sample bookings (demo ke liye)
INSERT INTO orders (car_id, car_name, price, name, phone, email, city, color, payment_method, message, status) VALUES
(1, 'Toyota Corolla Altis X 1.6', 6999000, 'Demo Customer', '03001234567', '', 'Lahore', 'Super White', 'Full Cash', 'Delivery kab tak hogi?', 'Pending'),
(4, 'Suzuki Alto VXL AGS', 3290000, 'Demo Buyer', '03111234567', '', 'Rawalpindi', 'Red', 'Bank Leasing', '', 'Delivered');
