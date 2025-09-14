<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Umamusume</title>
    <link rel="stylesheet" href="styles.css">
</head>

<body>
    <header class="header">
        <nav class="nav-bar">
            <ul>
                <li><a href="index.php">Character</a></li>
                <li><a href="stadium.php">Stadium</a></li>
            </ul>
        </nav>
    </header>
    <main class="main-content">
        <h1>History of horses in Umamusume pretty derby</h1>
    </main>

    <?php

    $servername = "127.0.0.1";
    $username = "root";
    $dbname = "uma";

    try {
        $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username,);
        // set the PDO error mode to exception
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        $sql = "SELECT * FROM uma_story";
        $stmt = $conn->prepare($sql);
        $stmt->execute();

        // set the resulting array to associative
        $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
        echo "<div class='character-container'>";
        foreach ($result as $row) {

            echo "<div class='character-card'>";
            echo "<img src='" . htmlspecialchars($row['img']) .  "' />";;
            echo "<h1>" . htmlspecialchars($row['name']) . "</h1>";
            echo "<h3>" . htmlspecialchars($row['rarity']) . "</h3>";
            echo "<h3>" . htmlspecialchars($row['strategy']) . "</h3>";
            echo "<h3>" . htmlspecialchars($row['distance_aptitude']) . "</h3>";
            echo "<h3>" . htmlspecialchars($row['turf_aptitude']) . "</h3>";
            echo "<p>" . htmlspecialchars($row['description']) . "</p>";
            echo "</div>";
        }
        echo "</div>";
        $conn = null;
    } catch (PDOException $e) {
        echo "Connection failed: " . $e->getMessage();
    }
    ?>

</body>

</html>