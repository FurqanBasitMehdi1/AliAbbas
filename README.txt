=====================================================
   ALI & BASIT CAR SHOWROOM - New Cars Website
   (HTML + CSS + JavaScript + Bootstrap)
=====================================================

KAISE CHALAYEIN?
----------------
1. Zip file ko "Extract All" karein (zip ke andar se seedha na kholein).
2. Folder mein "index.html" par DOUBLE-CLICK karein. Bas! Website chal jayegi.
   - Koi XAMPP, server, ya install ki zaroorat nahi.
   - Bina internet ke bhi chalti hai (Bootstrap andar hi hai).
   - Google Chrome ya Microsoft Edge behtareen hain.

ADMIN PANEL
-----------
"admin.html" par double-click karein (ya website ke footer mein "Admin" link).
   Username: admin
   Password: admin123
Login ke baad "Settings & Backup" se password zaroor badlein.

Admin panel mein:
 - Dashboard (models, stock, pending bookings, sales)
 - Nayi car ADD / EDIT / DELETE — photo ke saath
 - Stock seedha list se update, "Featured" star on/off
 - Bookings: Pending -> Confirmed -> Delivered / Cancelled
     ("Delivered" karne par stock khud 1 kam ho jata hai)
 - Contact messages, WhatsApp par reply
 - Backup download / restore, Reset data

CUSTOMER SIDE
-------------
 - index.html    Home page (search, featured cars, brands, how to buy)
 - cars.html     Saari new cars + filters (brand, body, fuel, budget) + sorting
 - car.html      Car details, Bank Leasing calculator, Booking form
 - contact.html  Contact form + WhatsApp

APNI DETAILS KAHAN BADLEIN
--------------------------
assets/js/config.js ko Notepad se kholein:
   phone, whatsapp (92300xxxxxxx bina +), email, address, timing

Sample cars ki prices sirf demo hain — admin panel se asal prices aur
asal photos daal dein.

ZAROORI BAAT (data kahan save hota hai)
--------------------------------------
Is website mein database nahi hai — saara data (cars, bookings, messages)
usi BROWSER mein save hota hai jahan aap website kholte hain.
 - Isi computer aur isi browser mein data save rehta hai.
 - Doosre computer/browser mein data nahi dikhega. Wahan le jaana ho to
   Admin > Settings & Backup > "Download Backup", phir doosri jagah "Restore".
 - Browser ki history/data clear karne se data mit sakta hai — backup rakhein.
 - Admin password bhi isi browser mein hai, is liye yeh sirf aam hifazat hai;
   asli online bookings ke liye baad mein server/database wala version chahiye hoga.

FOLDER STRUCTURE
----------------
 index.html, cars.html, car.html, contact.html, admin.html
 assets/css/     Design (style.css, admin.css)
 assets/js/      config.js (settings), data.js (default cars), store.js,
                 layout.js, admin.js
 assets/img/     Sample car images
 assets/vendor/  Bootstrap + Bootstrap Icons (offline)
