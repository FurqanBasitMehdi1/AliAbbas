=====================================================
   ALI & BASIT CAR SHOWROOM - New Cars Selling Website
=====================================================

Technology: HTML, CSS, JavaScript, Bootstrap 5, PHP + MySQL
(Bilkul light — koi framework ya composer nahi chahiye)


-----------------------------------------------------
 1) COMPUTER PAR KAISE CHALAYEIN (XAMPP)
-----------------------------------------------------
1. XAMPP install karein (https://www.apachefriends.org)
2. XAMPP Control Panel kholein -> "Apache" aur "MySQL" START karein.
3. Yeh poora folder "ali-basit-car-showroom" copy karke yahan paste karein:
      C:\xampp\htdocs\
4. Browser mein kholein:  http://localhost/phpmyadmin
      -> upar "Import" tab -> "Choose File" -> database.sql select karein -> "Import/Go"
   (Database "ali_basit_showroom" khud ban jayega, sample cars ke saath.)
5. Website kholein:   http://localhost/ali-basit-car-showroom/
6. Admin panel:       http://localhost/ali-basit-car-showroom/admin/

   Admin Login:
      Username: admin
      Password: admin123
   ** Pehli dafa login ke baad "Change Password" se password zaroor badlein. **


-----------------------------------------------------
 2) WEBSITE MEIN KYA KYA HAI
-----------------------------------------------------
CUSTOMER SIDE:
 - Home page: hero, car search, featured new cars, brands, "kaise khareedein" steps, about
 - New Cars page: brand / body type / transmission / fuel / budget filter + sorting
 - Car detail page: specs, colors, features, Bank Leasing (EMI) calculator
 - Online Booking form (Full Cash ya Bank Leasing) -> Booking number milta hai
 - Contact page (message form) + WhatsApp button har page par
 - Mobile friendly (Bootstrap)

ADMIN PANEL:
 - Dashboard: total models, stock, pending bookings, sales
 - New car ADD / EDIT / DELETE (photo upload ke saath)
 - Stock quantity seedha list se update
 - Bookings: status Pending -> Confirmed -> Delivered / Cancelled
     * "Delivered" karne par stock khud 1 kam ho jata hai
 - Contact messages dekhein, WhatsApp par reply
 - Password change

Sirf NEW cars ka kaam hai — koi used cars, rent, ya kuch aur nahi.


-----------------------------------------------------
 3) APNI DETAILS KAHAN CHANGE KAREIN
-----------------------------------------------------
config.php file kholein (Notepad / VS Code) aur yeh badlein:
   SITE_PHONE     -> showroom ka phone number
   SITE_WHATSAPP  -> WhatsApp number (92300xxxxxxx format, bina +)
   SITE_EMAIL     -> email
   SITE_ADDRESS   -> showroom ka address
   SITE_TIMING    -> timing

Database password alag hai (online hosting par) to DB_USER / DB_PASS bhi wahin badlein.

Sample cars ki prices sirf demo hain — admin panel se asal prices aur
asal photos (JPG/PNG/WEBP, max 5MB) daal dein.


-----------------------------------------------------
 4) FOLDER STRUCTURE
-----------------------------------------------------
 index.php        Home page
 cars.php         All new cars + filters
 car.php          Car detail + booking form
 contact.php      Contact page
 config.php       Database + showroom settings
 database.sql     Database (phpMyAdmin mein import karein)
 includes/        Header, footer, car card
 assets/          CSS, JS, sample car images
 uploads/         Admin ki upload ki hui car photos
 admin/           Admin panel


-----------------------------------------------------
 5) ONLINE HOSTING PAR DALNE SE PEHLE
-----------------------------------------------------
 - Hosting ke cPanel mein MySQL database banayein, database.sql import karein
   (agar "CREATE DATABASE" par error aaye to file se "CREATE DATABASE..." aur
   "USE ali_basit_showroom;" wali lines hata kar dobara import karein).
 - config.php mein naye DB name / user / password likhein.
 - Admin password change karein.
 - database.sql file server se delete kar dein.
 - "uploads" folder ko write permission (755) honi chahiye.

Note: Bootstrap aur icons internet (CDN) se load hote hain, is liye
website kholte waqt internet on hona chahiye.
