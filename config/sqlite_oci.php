<?php

if (!defined('OCI_NO_AUTO_COMMIT')) {
    define('OCI_NO_AUTO_COMMIT', 1);
}
if (!defined('OCI_COMMIT_ON_SUCCESS')) {
    define('OCI_COMMIT_ON_SUCCESS', 2);
}

final class ShopStatement
{
    public PDO $pdo;
    public string $sql = '';
    public array $binds = [];
    public ?PDOStatement $result = null;
    public int $affected = 0;
    public int $fetched = 0;

    public function bind(string $name, &$variable): void
    {
        $this->binds[ltrim($name, ':')] = &$variable;
    }

    public function params(): array
    {
        $params = [];
        foreach ($this->binds as $key => $value) {
            $params[':' . $key] = $value;
        }
        return $params;
    }
}

function shop_sql(string $sql): string
{
    $sql = preg_replace('/\bSYSDATE\b/i', "datetime('now')", $sql);
    if (preg_match('/ROWNUM\s*<=\s*(\d+)/i', $sql, $match)) {
        $sql = preg_replace('/\s+WHERE\s+ROWNUM\s*<=\s*\d+/i', '', $sql);
        $sql = preg_replace('/\s+AND\s+ROWNUM\s*<=\s*\d+/i', '', $sql);
        $sql .= ' LIMIT ' . $match[1];
    }
    $sql = preg_replace(
        '/INSERT\s+INTO\s+CART\s+VALUES\s*\(\s*seq_cart\.nextval\s*,/i',
        'INSERT INTO CART (USER_ID, PRODUCT_ID, QTY) VALUES (',
        $sql
    );
    $sql = preg_replace(
        '/INSERT\s+INTO\s+ORDER1\s*\([^)]*\)\s*VALUES\s*\(\s*SEQ_ORDER1\.nextval\s*,/is',
        'INSERT INTO ORDER1 (TOTAL_ORDERS, PRODUCT_ID, PAYMENT_STATUS, ORDER_TIME, COLLECTION_SLOT, COLLECTION_DAY, DELIVER_STATUS) VALUES (',
        $sql
    );
    return $sql;
}

function shop_connect(): PDO
{
    $dir = dirname(__DIR__) . '/data';
    if (!is_dir($dir)) {
        mkdir($dir, 0775, true);
    }
    $pdo = new PDO('sqlite:' . $dir . '/shop.sqlite');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    $pdo->setAttribute(PDO::ATTR_CASE, PDO::CASE_UPPER);
    $pdo->exec('PRAGMA foreign_keys = ON');
    shop_install($pdo);
    return $pdo;
}

function shop_install(PDO $pdo): void
{
    $pdo->exec(
        'CREATE TABLE IF NOT EXISTS User1 (
            USER_ID INTEGER PRIMARY KEY AUTOINCREMENT,
            NAME TEXT UNIQUE,
            EMAIL TEXT UNIQUE,
            CONTACT_NO TEXT,
            ADDRESS TEXT,
            GENDER TEXT,
            ROLE TEXT,
            PASSWORD TEXT,
            VKEY TEXT
        )'
    );
    $pdo->exec(
        'CREATE TABLE IF NOT EXISTS PRODUCT (
            PRODUCT_ID INTEGER PRIMARY KEY AUTOINCREMENT,
            PRODUCT_NAME TEXT,
            SHOP_NAME TEXT,
            PRICE REAL,
            DISCOUNT_ID TEXT,
            STOCK INTEGER,
            INFORMATION TEXT,
            REVIEW TEXT,
            CATEGORY TEXT,
            ALLERGY_INFO TEXT,
            IMAGE TEXT,
            ENTERED_BY TEXT
        )'
    );
    $pdo->exec(
        'CREATE TABLE IF NOT EXISTS CART (
            CART_ID INTEGER PRIMARY KEY AUTOINCREMENT,
            USER_ID INTEGER,
            PRODUCT_ID INTEGER,
            QTY INTEGER
        )'
    );
    $pdo->exec(
        'CREATE TABLE IF NOT EXISTS ORDER1 (
            ORDER_ID INTEGER PRIMARY KEY AUTOINCREMENT,
            TOTAL_ORDERS INTEGER,
            PRODUCT_ID INTEGER,
            PAYMENT_STATUS TEXT,
            ORDER_TIME TEXT,
            COLLECTION_SLOT TEXT,
            COLLECTION_DAY TEXT,
            DELIVER_STATUS TEXT
        )'
    );

    $count = (int) $pdo->query('SELECT COUNT(*) FROM PRODUCT')->fetchColumn();
    if ($count > 0) {
        return;
    }

    $users = $pdo->prepare(
        'INSERT INTO User1 (NAME, EMAIL, CONTACT_NO, ADDRESS, GENDER, ROLE, PASSWORD, VKEY)
         VALUES (:name, :email, :phone, :address, :gender, :role, :pass, :vkey)'
    );
    $accounts = [
        ['customer', 'customer@cleck.local', 'Customer', 'Customerpass1'],
        ['trader', 'trader@cleck.local', 'Trader', 'Traderpass1'],
        ['admin', 'admin@cleck.local', 'Admin', 'Adminpass12'],
    ];
    foreach ($accounts as [$name, $email, $role, $password]) {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $users->execute([
            ':name' => $name,
            ':email' => $email,
            ':phone' => '01677767',
            ':address' => 'Kathmandu',
            ':gender' => 'Female',
            ':role' => $role,
            ':pass' => $hash,
            ':vkey' => bin2hex(random_bytes(16)),
        ]);
    }

    $product = $pdo->prepare(
        'INSERT INTO PRODUCT (PRODUCT_NAME, SHOP_NAME, PRICE, DISCOUNT_ID, STOCK, INFORMATION, REVIEW, CATEGORY, ALLERGY_INFO, IMAGE, ENTERED_BY)
         VALUES (:name, :shop, :price, :discount, :stock, :info, :review, :category, :allergy, :image, :entered)'
    );
    $items = [
        ['Kiwi', 'Fresh Mart', 1.20, 'image/fruit1.jpg', 'Fruit', 'Sold by weight.', 'None'],
        ['Herbs', 'Fresh Mart', 0.90, 'image/veg1.jpg', 'Vegetables', 'Fresh bunch.', 'None'],
        ['Beef steak', 'Fresh Meat', 4.50, 'image/beef.jpg', 'Meat', 'Steak cut.', 'None'],
        ['Chicken breast', 'Fresh Meat', 3.80, 'image/chickenbreast.jpg', 'Meat', 'Two fillets.', 'None'],
        ['Sourdough', 'Fresh Bakery', 2.40, 'image/bread.jpg', 'Bakery', 'Baked this morning.', 'Contains gluten'],
        ['Pastry', 'Fresh Bakery', 1.60, 'image/pastry.jpg', 'Bakery', 'Butter pastry.', 'Contains gluten and milk'],
        ['Rohu', 'Fish Shop', 5.50, 'image/rohu.jpg', 'Fish', 'Whole fish.', 'Fish'],
        ['Tuna', 'Fish Shop', 6.20, 'image/tuna.jpg', 'Fish', 'Steaks.', 'Fish'],
        ['Ham', 'Fresh Deli', 3.10, 'image/porkbelly.jpg', 'Deli', 'Sliced to order.', 'None'],
        ['Coffee', 'Fresh Deli', 2.00, 'image/coffee.jpg', 'Deli', '250g bag.', 'None'],
    ];
    foreach ($items as $item) {
        $product->execute([
            ':name' => $item[0],
            ':shop' => $item[1],
            ':price' => $item[2],
            ':discount' => '0',
            ':stock' => 20,
            ':info' => $item[4] === 'Bakery' ? $item[5] : $item[5],
            ':review' => '',
            ':category' => $item[4],
            ':allergy' => $item[6],
            ':image' => $item[3],
            ':entered' => 'trader',
        ]);
    }

    $cart = $pdo->prepare('INSERT INTO CART (USER_ID, PRODUCT_ID, QTY) VALUES (1, :id, 1)');
    for ($id = 1; $id <= 6; $id++) {
        $cart->execute([':id' => $id]);
    }
}

function oci_parse($connection, $sql)
{
    $statement = new ShopStatement();
    $statement->pdo = $connection;
    $statement->sql = shop_sql((string) $sql);
    return $statement;
}

function oci_bind_by_name($statement, $name, &$variable, $maxLength = -1, $type = 0): bool
{
    if (!$statement instanceof ShopStatement) {
        return false;
    }
    $statement->bind((string) $name, $variable);
    return true;
}

function oci_execute($statement, $mode = OCI_COMMIT_ON_SUCCESS): bool
{
    if (!$statement instanceof ShopStatement) {
        return false;
    }
    try {
        if ($mode === OCI_NO_AUTO_COMMIT && !$statement->pdo->inTransaction()) {
            $statement->pdo->beginTransaction();
        }
        $statement->result = $statement->pdo->prepare($statement->sql);
        $ok = $statement->result->execute($statement->params());
        $statement->affected = $statement->result->rowCount();
        $statement->fetched = 0;
        return $ok;
    } catch (PDOException $exception) {
        error_log($exception->getMessage() . ' SQL: ' . $statement->sql);
        return false;
    }
}

function shop_row(ShopStatement $statement): array|false
{
    if (!$statement->result) {
        return false;
    }
    $row = $statement->result->fetch();
    if ($row === false) {
        return false;
    }
    $statement->fetched++;
    return $row;
}

function oci_fetch_assoc($statement)
{
    if (!$statement instanceof ShopStatement) {
        return false;
    }
    return shop_row($statement);
}

function oci_fetch_array($statement, $mode = null)
{
    return oci_fetch_assoc($statement);
}

function oci_fetch($statement)
{
    return oci_fetch_assoc($statement) !== false;
}

function oci_num_rows($statement): int
{
    if (!$statement instanceof ShopStatement) {
        return 0;
    }
    if ($statement->fetched > 0) {
        return $statement->fetched;
    }
    return $statement->affected;
}

function oci_free_statement($statement): bool
{
    return true;
}

function oci_commit($connection): bool
{
    if ($connection instanceof PDO && $connection->inTransaction()) {
        return $connection->commit();
    }
    return true;
}

function oci_rollback($connection): bool
{
    if ($connection instanceof PDO && $connection->inTransaction()) {
        return $connection->rollback();
    }
    return true;
}

function oci_close($connection): bool
{
    return true;
}
