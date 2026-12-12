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
4. http://localhost/phpmyadmin > Import > database.sql faylini tanlang > Import.
   Diqqat: qayta import qilsangiz, bazadagi eski ma'lumotlar o'chadi.
5. Brauzerda oching: http://localhost/texnodunyo/

Admin paneldan foydalanish uchun saytda akkaunt yarating. So'ng phpMyAdmin > texnodunyo > SQL bo'limida quyidagi buyruqni ishga tushiring (YOUR_LOGIN o'rniga akkaunt loginingizni yozing):
  UPDATE users SET role='admin' WHERE username='YOUR_LOGIN';

"Bazaga ulanib bo'lmadi" chiqsa, config.php dagi DB_USER va DB_PASS ni tekshiring.
Bootstrap va Bootstrap Icons papka ichida bor, internet shart emas.
