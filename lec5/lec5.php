<?php

session_start();
require_once "db.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: index.php");
    exit;
}

$products = $pdo->query(
    "SELECT * FROM products ORDER BY product_id DESC"
)->fetchAll();

$users = $pdo->query(
    "SELECT * FROM users ORDER BY user_id DESC"
)->fetchAll();

$is_admin = $_SESSION["account_type"] === "admin";
$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST"
    && isset($_POST["action"])
    && $_POST["action"] === "add_product"
    && $is_admin) {

    $product_name = trim($_POST["product_name"]);
    $price = (float) $_POST["price"];
    $discount_coupon = (float) $_POST["discount_coupon"];

    $remaining_amount = $price - $discount_coupon;
    $image_name = null;

    if ($product_name === "") {
        $message = "اكتب اسم المنتج";
    } elseif ($price < 0 || $discount_coupon < 0) {
        $message = "السعر والخصم يجب أن يكونا أرقامًا موجبة";
    } elseif ($discount_coupon > $price) {
        $message = "الخصم لا يمكن أن يكون أكبر من السعر";
    } else {

        if (isset($_FILES["product_image"])
            && $_FILES["product_image"]["error"] === UPLOAD_ERR_OK) {

            $extension = strtolower(
                pathinfo($_FILES["product_image"]["name"], PATHINFO_EXTENSION)
            );

            $allowed = ["jpg", "jpeg", "png", "gif"];

            if (!in_array($extension, $allowed)) {
                $message = "نوع الصورة غير مسموح";
            } else {
                $image_name = time() . "_" . uniqid() . "." . $extension;

                move_uploaded_file(
                    $_FILES["product_image"]["tmp_name"],
                    "uploads/" . $image_name
                );
            }
        }

        if ($message === "") {
            $sql = "INSERT INTO products
                    (product_name, price, discount_coupon,
                     remaining_amount, product_image)
                    VALUES
                    (:product_name, :price, :discount_coupon,
                     :remaining_amount, :product_image)";

            $stmt = $pdo->prepare($sql);

            $stmt->execute([
                ":product_name" => $product_name,
                ":price" => $price,
                ":discount_coupon" => $discount_coupon,
                ":remaining_amount" => $remaining_amount,
                ":product_image" => $image_name
            ]);

            $message = "تم حفظ المنتج بنجاح";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>تكليف المحاضرة الخامسة</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 25px;
            font-family: Arial, sans-serif;
            background-color: white;
            color: #222;
        }

        .page-title {
            width: 320px;
            margin: 0 auto 25px;
            text-align: center;
            border: 1px solid #222;
        }

        .page-title div {
            padding: 12px;
            background-color: #4779c9;
            color: white;
            border-bottom: 1px solid #222;
        }

        .page-title div:last-child {
            border-bottom: none;
        }

        .layout {
            display: grid;
            grid-template-columns: 1.2fr 1.2fr 0.8fr;
            gap: 22px;
            align-items: start;
        }

        .panel {
            border: 2px solid #333;
            background-color: white;
            min-height: 230px;
        }

        .panel-title {
            margin: 0;
            padding: 9px;
            background-color: #4779c9;
            color: white;
            text-align: center;
            font-size: 17px;
        }

        .panel-body {
            padding: 12px;
        }

        .dashboard {
            background-color: #000;
            color: white;
            text-align: center;
            min-height: 300px;
        }

        .dashboard h2 {
            margin: 0;
            padding: 45px 10px;
            font-size: 22px;
        }

        .dashboard a {
            display: block;
            padding: 13px 5px;
            margin: 2px 0;
            background-color: #4779c9;
            color: white;
            text-decoration: none;
        }

        .dashboard a:last-child {
            background-color: #4779c9;
            color: yellow;
        }

        .form-row {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 9px;
        }

        .form-row label {
            width: 110px;
            color: #c5221f;
            font-size: 13px;
        }

        .form-row input,
        .form-row select {
            flex: 1;
            padding: 7px;
            border: 2px solid #4779c9;
        }

        .green-button {
            padding: 9px 25px;
            background-color: #00a651;
            color: white;
            border: none;
            cursor: pointer;
        }

        .products-list {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 8px;
        }

        .product-card {
            border: 1px solid #333;
            text-align: center;
            overflow: hidden;
        }

        .product-card .image {
            height: 60px;
            padding: 8px;
            background-color: #4779c9;
            color: white;
        }

        .product-card img {
            width: 55px;
            height: 45px;
            object-fit: cover;
        }

        .product-data {
            padding: 5px;
            background-color: #4779c9;
            color: white;
            font-size: 12px;
            line-height: 1.8;
        }

        .product-actions {
            padding: 6px;
        }

        .edit-button,
        .delete-button {
            padding: 5px 13px;
            border: none;
            color: white;
            cursor: pointer;
        }

        .edit-button {
            background-color: #f1c40f;
            color: #111;
        }

        .delete-button {
            background-color: #e74c3c;
        }
        .note {
            margin-top: 12px;
            padding: 10px;
            color: #c5221f;
            background-color: #fff0f0;
            font-size: 12px;
            text-align: center;
        }

        .users-note {
            padding: 10px;
            background-color: #e7f0ff;
            font-size: 12px;
            line-height: 1.8;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 12px;
        }

        th,
        td {
            border: 1px solid #777;
            padding: 6px;
            text-align: center;
        }

        th {
            background-color: #4779c9;
            color: white;
        }

        .empty {
            padding: 25px;
            text-align: center;
            color: #777;
        }

        @media (max-width: 900px) {
            .layout {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>

<div class="page-title">
    <div>تطوير ويب PHP</div>
    <div>تكليف المحاضرة الخامسة</div>
</div>

<div class="layout">

    <!-- واجهة المنتجات -->
    <section class="panel">
        <h2 class="panel-title">واجهة المنتجات</h2>

        <div class="panel-body">
            <?php if (count($products) > 0): ?>

                <div class="products-list">
                    <?php foreach ($products as $product): ?>
                        <div class="product-card">

                            <div class="image">
                                <?php if ($product["product_image"]): ?>
                                    <img src="uploads/<?= htmlspecialchars($product["product_image"]) ?>">
                                <?php else: ?>
                                    صورة المنتج
                                <?php endif; ?>
                            </div>

                            <div class="product-data">
                                اسم المنتج:
                                <?= htmlspecialchars($product["product_name"]) ?><br>

                                السعر:
                                <?= htmlspecialchars($product["price"]) ?><br>

                                الخصم:
                                <?= htmlspecialchars($product["discount_coupon"]) ?><br>

                                المتبقي:
                                <?= htmlspecialchars($product["remaining_amount"]) ?>
                            </div>

                            <?php if ($is_admin): ?>
                                <div class="product-actions">
                                    <button class="delete-button">حذف</button>
                                    <button class="edit-button">تعديل</button>
                                </div>
                            <?php endif; ?>

                        </div>
                    <?php endforeach; ?>
                </div>

            <?php else: ?>
                <div class="empty">لا توجد منتجات حاليًا</div>
            <?php endif; ?>
        </div>
    </section>

    <!-- واجهة إضافة منتج -->
    <section class="panel">
        <h2 class="panel-title">واجهة إضافة منتج</h2>

        <div class="panel-body">
                <form method="POST" enctype="multipart/form-data">
                        <input type="hidden" name="action" value="add_product">
                <div class="form-row">
                    <label>اسم المنتج</label>
                    <input type="text" name="product_name">
                </div>

                <div class="form-row">
                    <label>سعر المنتج</label>
                    <input type="number" name="price">
                </div>

                <div class="form-row">
                    <label>كوبون الخصم</label>
                    <input type="number" name="discount_coupon">
                </div>

                <div class="form-row">
                    <label>المبلغ المتبقي</label>
                    <input type="number" name="remaining_amount">
                </div>
                <div class="form-row">
                    <label>صورة المنتج</label>
                    <input type="file" name="product_image">
                </div>

                <button class="green-button" type="submit">
                    حفظ
                </button>
            </form>

            <div class="note">
                عند النقر على الزر حفظ يتم إرسال البيانات إلى واجهة المنتجات
            </div>
        </div>
    </section>

    <!-- لوحة التحكم -->
    <section class="dashboard">
        <h2>لوحة التحكم</h2>

        <?php if ($is_admin): ?>
            <a href="#add">انقر لإضافة منتج</a>
            <a href="#users">انقر لإدارة المستخدمين</a>
            <a href="#products">انقر لعرض المنتجات</a>
        <?php endif; ?>

        <a href="index.php">تسجيل خروج</a>
    </section>

    <!-- إدارة المستخدمين -->
    <section class="panel" id="users">
        <h2 class="panel-title">إدارة المستخدمين</h2>

        <div class="panel-body">
            <div class="form-row">
                <label>اسم المستخدم</label>
                <input type="text">
            </div>

            <div class="form-row">
                <label>كلمة السر</label>
                <input type="password">
            </div>

            <div class="form-row">
                <label>نوع الحساب</label>
                <select>
                    <option value="admin">admin</option>
                    <option value="enduser">enduser</option>
                </select>
            </div>

            <div class="users-note">
                إذا كان نوع الحساب admin فإنه يتوجه إلى لوحة التحكم.
                وإذا كان نوع الحساب enduser فإنه يشاهد المنتجات فقط.
            </div>

            <br>

            <button class="green-button">حفظ</button>
        </div>
    </section>

    <!-- واجهة تعديل المنتجات -->
    <section class="panel">
        <h2 class="panel-title">واجهة تعديل المنتجات</h2>

        <div class="panel-body">
            <div class="form-row">
                <label>اسم المنتج</label>
                <input type="text">
            </div>

            <div class="form-row">
                <label>سعر المنتج</label>
                <input type="number">
            </div>

            <div class="form-row">
                <label>كوبون الخصم</label>
                <input type="number">
            </div>

            <div class="form-row">
                <label>المبلغ المتبقي</label>
                <input type="number">
            </div>

            <div class="form-row">
                <label>صورة المنتج</label>
                <input type="file">
            </div>

            <button class="green-button">تحديث</button>

            <div class="note">
                عند النقر على تحديث يتم تحديث البيانات في واجهة المنتجات
            </div>
        </div>
    </section>

    <!-- واجهة عرض منتجات المحل -->
    <section class="panel" id="products">
        <h2 class="panel-title">واجهة عرض منتجات المحل</h2>

        <div class="panel-body">
            <table>
                <tr>
                    <th>اسم المنتج</th>
                    <th>السعر</th>
                    <th>الخصم</th>
                    <th>المتبقي</th>
                    <th>الصورة</th>
                </tr>

                <?php foreach ($products as $product): ?>
                    <tr>
                        <td><?= htmlspecialchars($product["product_name"]) ?></td>
                        <td><?= htmlspecialchars($product["price"]) ?></td>
                        <td><?= htmlspecialchars($product["discount_coupon"]) ?></td>
                        <td><?= htmlspecialchars($product["remaining_amount"]) ?></td>
                        <td>
                            <?= $product["product_image"] ? "صورة" : "لا توجد" ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </table>
        </div>
    </section>

</div>

</body>
</html>