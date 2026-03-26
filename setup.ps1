cd C:\xampp\htdocs\talent-umkm-app
composer require laravel/jetstream --no-interaction
php artisan jetstream:install livewire --no-interaction
php artisan make:model TalentProfile -m
php artisan make:model UmkmProfile -m
php artisan make:model Project -m
php artisan make:model ProjectApplication -m
php artisan make:model Review -m
php artisan make:model Benefit -m
php artisan make:model BenefitClaim -m
php artisan make:model Wallet -m
php artisan make:model WalletTransaction -m
php artisan make:model SystemEvent -m
npm install
npm run build
