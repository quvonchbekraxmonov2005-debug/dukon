TexnoDunyo - ishga tushirish (XAMPP)

1. XAMPP Control Panel: Apache va MySQL uchun "Start" bosing.
2. "texnodunyo" papkasini C:\xampp\htdocs ichiga ko'chiring.
3. O'zingizning fayllaringizni shu papkaga (index.php yoniga) qo'ying:
     logo.jpg
     iphone 15 pro max.avif
     S 24 ultr.avif
     apple watch series 9 gps.avif
     air pods pro.avif
     video.05.mp4
   (Rasm topilmasa, o'rniga oddiy belgi-rasm chiqadi.)
4. http://localhost/phpmyadmin da texnodunyo nomli baza yarating va tanlang.
   Import > database.sql faylini tanlang > Import.
   Diqqat: import shu nomdagi jadvallarni o'chirib qayta yaratadi.
5. Brauzerda oching: http://localhost/texnodunyo/

Admin paneldan foydalanish uchun saytda akkaunt yarating. So'ng phpMyAdmin > texnodunyo > SQL bo'limida quyidagi buyruqni ishga tushiring (YOUR_LOGIN o'rniga akkaunt loginingizni yozing):
  UPDATE users SET role='admin' WHERE username='YOUR_LOGIN';

"Bazaga ulanib bo'lmadi" chiqsa, config.php dagi DB_USER va DB_PASS ni tekshiring.
Bootstrap va Bootstrap Icons papka ichida bor, internet shart emas.

Railway:
1. PHP web service Variables bo'limida MySQL service'dan MYSQLHOST, MYSQLPORT,
   MYSQLUSER, MYSQLPASSWORD va MYSQLDATABASE qiymatlarini Add Reference orqali ulang.
2. database.sql ni aynan MYSQLDATABASE ko'rsatgan bo'sh bazaga import qiling.
   Fayl shu nomdagi jadvallarni o'chiradi, shuning uchun mavjud ma'lumotli bazaga import qilmang.
3. Maxfiy qiymatlarni GitHub'ga yubormang. config.php ularni muhit o'zgaruvchilaridan oladi.
