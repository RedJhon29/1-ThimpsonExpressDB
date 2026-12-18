<?php
/** Listado de todas las tablas del esquema thimpsonexpress */
$pdo = new PDO("pgsql:host=127.0.0.1;port=5432;dbname=postgres", "postgres", "");
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
// Listar bases de datos
$stmt = $pdo->query("SELECT datname FROM pg_database WHERE datname NOT IN ('postgres', 'template0', 'template1') ORDER BY datname");
$dbs = $stmt->fetchAll(PDO::FETCH_ASSOC);
echo "Bases de datos disponibles:\n";
foreach ($dbs as $d) {
    echo "  " . $d['datname'] . "\n";
}
// Ahora conectar a thimpsonexpress y listar tablas
if (in_array("thimpsonexpress", array_column($dbs, "datname"))) {
    $pdo2 = new PDO("pgsql:host=127.0.0.1;port=5432;dbname=thimpsonexpress", "postgres", "");
    $pdo2->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $stmt2 = $pdo2->query("SELECT table_schema, table_name FROM information_schema.tables WHERE table_type='BASE TABLE' AND table_schema NOT IN ('pg_catalog','information_schema') ORDER BY table_schema, table_name");
    $rows = $stmt2->fetchAll(PDO::FETCH_ASSOC);
    $schemas = [];
    foreach ($rows as $r) {
        $schemas[$r['table_schema']][] = $r['table_name'];
    }
    foreach ($schemas as $schema => $tbls) {
        echo "\n=== $schema ===\n";
        foreach ($tbls as $t) {
            echo "  " . $t . "\n";
        }
    }
    echo "\nTotal: " . count($rows) . " tablas\n";
} else {
    echo "\nBase thimpsonexpress no encontrada.\n";
}
?>