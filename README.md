masih malas update README. Nanti aja kalo mood

kalo mau lihat, itu kan ada file SQL di root kan? nah itu di-import ke web server kalian entah XAMPP atau Laragon, terus tinggal run aja projectnya.

nih contoh kalo pake XAMPP:

1. Buka XAMPP Control Panel.
2. Nyalakan module Apache dan MySQL.
3. Buka browser dan masuk ke URL "localhost/phpmyadmin" atau di XAMPP Control Panel tadi klik aja tombol "Admin" MySQL di sebelah tombol "Start/Stop".
4. Di sidebar kiri ada tombol "+new" itu diklik terus di menu navbar atas pilih "Import" setelah itu di "Choose File" kalian masukin tuh file SQL "db_sematujaya.sql" dan namanya jangan dirubah-rubah, terus scroll ke bawah dikit klik tombol "Import".
5. Taruh folder projectnya di C:\xampp\htdocs\.
6. Ini kan project CodeIgniter 4 ya kalian harusnya punya Composser lah ya. jadi langsung masuk aja ke folder projectnya terus buka lewat terminal CMD atau apapun lah terminal kalian.
7. Masukin Command atau ketik di terminal "php spark serve" *kalo udah jalan terminalnya jangan ditutup. 
8. Kalian bisa langsung buka aja tuh projectnya di browser dengan URL "localhost:8080" atau bisa lewat URL yang muncul di terminal dengan ctrl+ klik kiri.
9. Untuk akses dashboard admin atau operator itu pake username berikut:
    Username: admin_kecamatan
    Password: password
    *untuk role Admin Kecamatan

    Username: op_purwareja
    Password: password
    *untuk role operator desa Purwareja

    Username: op_jangkar_prima
    Password: password
    *untuk role operator desa Jangkar Prima

    (kalo masih gak bisa karena password salah, ganti aja passwordnya di database).

    kalo udah baca sampe sini masih gak bisa. Bodoh banget sumpah kalian, nonton youtube sana lihat tutorial CI4 di WPU


TUTORIAL LARAGON WHEN-WHEN AJAH AKU LAGI MALES