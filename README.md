Mau bikin tabel ada dua cara :

1. buat tabel di databasenya
2.

-   php artisan make:model _nama_ -m -c (langsung buat model migration dan controller)
-   buat di databate > migrations > _nama_
-   php artisan migrate --path=database/migrations/_nama_.php
