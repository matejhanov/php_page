<?php
include '_inc/db.php';

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/styles.scss">

</head>

<body>
    <header>
        <?php
        include '_partials/header.php';
        ?>
    </header>


    <main class="container">
        <p>Lorem ipsum dolor sit, amet consectetur adipisicing elit. Provident eaque adipisci incidunt minima sit sequi consequatur dolore quaerat assumenda officia consectetur reiciendis, sapiente quae quibusdam quos tempora suscipit ea iusto!</p>

        <?php

        function redirect_self(): void
        {
            header('Location: ' . $_SERVER['REQUEST_URI'], true, 303); // 303 = See Other
            exit;
        }


        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $which = $_POST['_form'] ?? '';
            if ($which == 'add_user') {
                $name = $_POST['name'];

                try {
                    $stmt = $pdo->prepare("INSERT INTO uzivatelia (meno) VALUES (:meno)");
                    $stmt->execute([':meno' => $name]);
                } catch (PDOException $e) {
                    echo "Chyba DB: " . $e->getMessage();
                }
                redirect_self();
            } else if ($which == 'delete') {

                try {
                    $id = $_POST['id'];
                    $stmt = $pdo->prepare("DELETE FROM uzivatelia WHERE id = :id");
                    $stmt->execute([':id' => $id]);
                } catch (PDOException $e) {
                    echo "Chyba DB: " . $e->getMessage();
                }
                redirect_self();
            }
        }
        ?>



        <div class="row">

            <div class="col-md-6 ">
                <table class="table">
                    <thead class="table-secondary">
                        <th scope="col">ID</th>
                        <th scope="col">Meno</th>
                        <th scope="col">Odstrániť</th>
                    </thead>
                    <?php
                    try {
                        $selct = $pdo->query("SELECT * FROM uzivatelia");
                        while ($row = $selct->fetch(PDO::FETCH_ASSOC)) {
                            $name = $row['meno'];
                            $id_user = $row['id'];
                    ?>
                        
                        <tbody>
                            <td>
                                <?php echo ($id_user . '.' . ' ');?>
                            </td>
                            <td>
                                <?php echo ($name); ?>
                            </td>
                            <td>
                            <form action="" method="POST">
                                <input type="hidden" name="_form" value="delete">
                                <input type="hidden" name="id" value="<?= (int)$id_user ?>">
                                <button class="btn_delete" type="submit">X</button>
                            </form>
                            </td>
                        </tbody>
                         
                    <?php
                    }
                    echo ('</table>');
                    } catch (PDOException $e) {
                        echo "Chyba DB: " . $e->getMessage();
                    }
                    ?>
                </table>
            </div>

            <div class="col-md-6">
                <h3>Pridať uživaťeľa</h3>
                <form action="" method="POST">
                    <input type="hidden" name="_form" value="add_user">
                    <input type="text" name="name">

                    <button type="submit">Odošli</button>
                </form>
            </div>

        </div>

    </main>


    <footer>
        <?php
        include '_partials/footer.php';
        ?>
    </footer>
</body>

</html>