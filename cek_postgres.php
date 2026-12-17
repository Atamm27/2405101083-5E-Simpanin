
<?php
echo "<h2>Pemeriksaan PostgreSQL</h2>";

if (extension_loaded('pdo_pgsql')) {
    echo "PDO PostgreSQL: AKTIF";
} else {
    echo "PDO PostgreSQL: BELUM AKTIF";
}

echo "<br>";

if (extension_loaded('pgsql')) {
    echo "PostgreSQL: AKTIF";
} else {
    echo "PostgreSQL: BELUM AKTIF";
}
?>
