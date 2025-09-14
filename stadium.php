<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Stadiun</title>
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
    <div class="header-h1">
        <h1>Stadium Horse in Thailand</h1>
    </div>

    <?php
    $servername = "127.0.0.1";
    $username = "root";
    $dbname = "uma";

    try {
        $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username,);

        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $sql = "SELECT * FROM stadium";
        $stmt = $conn->prepare($sql);
        $stmt->execute();

        $result = $stmt->fetchAll(PDO::FETCH_ASSOC);


        foreach ($result as $row) {

            echo "<div class='stadium'>";
            echo "<img src='" . htmlspecialchars($row['img']) .  "' />";;
            echo "<h1>" . htmlspecialchars($row['stadium_name']) . "</h1>";
            echo "<h3>" . "ที่ตั้ง : " . htmlspecialchars($row['location']) . "</h3>";
            echo "<h3>" . "สมาชิก : " . htmlspecialchars($row['capacity']) . "</h3>";
            echo "<h3>" . "ปีที่ก่อตั้่ง : " . htmlspecialchars($row['opened_year']) . "</h3>";
            echo "</div>";
        }

        $conn = null;
    } catch (PDOException $e) {
        echo "Connection failed: " . $e->getMessage();
    }

    ?>
</body>

</html>