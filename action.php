<?php
include '_inc/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['name'])) {

        $name = $_POST['name'];

        try {
            $pdo = new PDO($dsn, $user, $pass);
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            $stmt = $pdo->prepare("INSERT INTO uzivatelia (meno) VALUES (:meno)");
            $stmt->execute([':meno' => $name]);

            // var_dump($_SERVER);


            header('Location: ' . $_SERVER['REQUEST_URI']);
            exit;
        

        } catch (PDOException $e) {
            echo "Chyba DB: " . $e->getMessage();
        }
    } else
        echo "zapis do db sa nepodaril";
}
