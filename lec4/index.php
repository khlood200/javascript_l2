<?php

require_once "db.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = trim($_POST["name"]);
    $age = intval($_POST["age"]);
    $item_order = intval($_POST["item_order"]);

 if ($name == "" || $age <= 0 || $item_order <= 0) {
        $message = "أدخل جميع البيانات بشكل صحيح";

    } else {

        if (isset($_FILES["image"]) && $_FILES["image"]["error"] == 0) {

            $image_name = $_FILES["image"]["name"];
            $image_temp = $_FILES["image"]["tmp_name"];

            $extension = pathinfo(
                $image_name,
                PATHINFO_EXTENSION
            );

            $new_image_name = time() . "." . $extension;
            $image_path = "uploads/" . $new_image_name;

            if (move_uploaded_file($image_temp, $image_path)) {

                $sql = "INSERT INTO items
                (name, age, item_order, image)
                VALUES
                (:name, :age, :item_order, :image)";

                $query = $conn->prepare($sql);

                $query->execute(array(
                    ":name" => $name,
                    ":age" => $age,
                    ":item_order" => $item_order,
                    ":image" => $image_path
                ));

                $message = "تمت إضافة العنصر بنجاح";

            } else {

                $message = "حدث خطأ أثناء حفظ الصورة";
            }

        } else {

            $message = "اختر صورة أولًا";
        }
    }
}

$sql = "SELECT * FROM items ORDER BY item_order ASC";
$query = $conn->query($sql);
$items = $query->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>إضافة العناصر</title>

    <link rel="stylesheet" href="style.css">

</head>

<body>

    <div class="container">

        <h1>إضافة عنصر جديد</h1>

        <?php

        if ($message != "") {
            echo "<div class='message'>";
            echo htmlspecialchars($message);
            echo "</div>";
        }

        ?>

        <form method="POST" enctype="multipart/form-data">

            <label>الاسم</label>
            <input type="text" name="name" required>

            <label>العمر</label>
            <input type="number" name="age" required>

            <label>الترتيب</label>
            <input type="number" name="item_order" required>

            <label>الصورة</label>
            <input type="file" name="image" accept="image/*" required>

            <button type="submit">إضافة العنصر</button>

        </form>

        <h2>العناصر المضافة</h2>

        <div class="items-list">

            <?php

            if (count($items) == 0) {

                echo "<p>لا توجد عناصر مضافة</p>";

            } else {

                foreach ($items as $item) {

                    echo "<div class='item-card'>";

                    echo "<img src='" .
                    htmlspecialchars($item["image"]) .
                    "' alt='صورة العنصر'>";

                    echo "<div class='item-info'>";

                    echo "<h3>" .
                    htmlspecialchars($item["name"]) .
                    "</h3>";

                    echo "<p>العمر: " .
                    htmlspecialchars($item["age"]) .
                    "</p>";

                    echo "<p>الترتيب: " .
                    htmlspecialchars($item["item_order"]) .
                    "</p>";

                    echo "</div>";

                    echo "</div>";
                }
            }

            ?>

        </div>

    </div>

</body>

</html>