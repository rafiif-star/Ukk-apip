#!/bin/bash
# Verification Script untuk Sistem Manajemen Peminjaman Alat
# Run: bash verify_app.sh

echo "================================"
echo "SISTEM MANAJEMEN PEMINJAMAN ALAT"
echo "Verification Script"
echo "================================"
echo ""

echo "✓ Database Status:"
php artisan tinker --execute="echo 'Users: ' . App\Models\User::count(); echo ' | Alat: ' . App\Models\Alat::count(); echo ' | Peminjaman: ' . App\Models\Peminjaman::count(); echo ' | Pengembalian: ' . App\Models\Pengembalian::count(); echo ' | Aktivitas Log: ' . App\Models\AktifitasLog::count();"

echo ""
echo "✓ Users Created:"
php artisan tinker --execute="App\Models\User::all()->each(function(\$u) { echo \$u->name . ' (' . \$u->role . ') - ' . \$u->email . PHP_EOL; });"

echo ""
echo "✓ Categories Created:"
php artisan tinker --execute="App\Models\Kategori::all()->each(function(\$k) { echo '- ' . \$k->nama_kategori . PHP_EOL; });"

echo ""
echo "✓ Equipment Created:"
php artisan tinker --execute="App\Models\Alat::all()->each(function(\$a) { echo '- ' . \$a->nama_alat . ' (Stok: ' . \$a->stok . ')' . PHP_EOL; });"

echo ""
echo "✓ Routes:"
php artisan route:list --method=GET | head -30

echo ""
echo "================================"
echo "✅ VERIFICATION COMPLETE"
echo "================================"
echo ""
echo "Access application at: http://localhost:8000"
echo "Admin: admin@example.com / password123"
echo "User: user@example.com / password123"
echo ""
