<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />

  <title>نظام إدخال بيانات العملاء</title>

  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: "Cairo", sans-serif;
    }

    body {
      background: linear-gradient(135deg, #0f5132, #198754, #3cb371);
      min-height: 100vh;
      padding: 25px;
      overflow-x: hidden;
    }

    .container {
      display: grid;
      grid-template-columns: 420px 1fr;
      gap: 25px;
      align-items: start;
    }

    .card {
      background: rgba(255, 255, 255, 0.12);
      backdrop-filter: blur(12px);
      border: 1px solid rgba(255, 255, 255, 0.2);
      border-radius: 25px;
      padding: 25px;
      box-shadow: 0 10px 35px rgba(0, 0, 0, 0.25);
    }

    .title {
      color: white;
      font-size: 30px;
      font-weight: 800;
      margin-bottom: 25px;
      text-align: center;
    }

    .form-group {
      margin-bottom: 18px;
    }

    label {
      display: block;
      margin-bottom: 8px;
      color: white;
      font-weight: 700;
      font-size: 15px;
    }

    input,
    select {
      width: 100%;
      padding: 14px;
      border: none;
      outline: none;
      border-radius: 14px;
      background: white;
      font-size: 15px;
      transition: 0.3s;
    }

    input:focus,
    select:focus {
      transform: scale(1.02);
      box-shadow: 0 0 15px rgba(255, 255, 255, 0.5);
    }

    .btn {
      width: 100%;
      padding: 15px;
      border: none;
      border-radius: 16px;
      background: linear-gradient(135deg, #00c853, #009624);
      color: white;
      font-size: 18px;
      font-weight: 800;
      cursor: pointer;
      transition: 0.3s;
      margin-top: 10px;
    }

    .btn:hover {
      transform: translateY(-2px);
      box-shadow: 0 10px 20px rgba(0, 0, 0, 0.25);
    }

    .export-btn {
      display: inline-block;
      padding: 14px 22px;
      background: linear-gradient(135deg, #1b5e20, #43a047);
      color: white;
      text-decoration: none;
      border-radius: 14px;
      font-weight: bold;
      margin-bottom: 20px;
      transition: 0.3s;
    }

    .export-btn:hover {
      transform: translateY(-2px);
      box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2);
    }

    .right-side {
      display: flex;
      flex-direction: column;
      gap: 20px;
    }

    table {
      width: 100%;
      border-collapse: collapse;
      overflow: hidden;
      border-radius: 18px;
    }

    th {
      background: #0f5132;
      color: white;
      padding: 15px;
      font-size: 15px;
    }

    td {
      background: rgba(255, 255, 255, 0.92);
      padding: 14px;
      text-align: center;
      font-size: 14px;
      border-bottom: 1px solid #ddd;
    }

    tr:hover td {
      background: #eafff2;
    }

    .stats-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
      gap: 18px;
    }

    .stat-box {
      background: linear-gradient(135deg, #ffffff, #e8fff3);
      border-radius: 20px;
      padding: 20px;
      box-shadow: 0 5px 20px rgba(0, 0, 0, 0.12);
    }

    .stat-box h3 {
      color: #0f5132;
      margin-bottom: 15px;
      font-size: 20px;
    }

    .stat-item {
      display: flex;
      justify-content: space-between;
      margin-bottom: 10px;
      padding: 10px;
      border-radius: 12px;
      background: #f7fff9;
      font-size: 14px;
      font-weight: 700;
    }

    @media(max-width:1100px) {
      .container {
        grid-template-columns: 1fr;
      }
    }
  </style>
</head>

<body>

  <div class="container">

    <div class="card">

      <div class="title">إدخال بيانات العميل</div>

      <form action="save.php" method="POST">

        <div class="form-group">
          <label>الاسم</label>
          <input type="text" name="name" required>
        </div>

        <div class="form-group">
          <label>رقم الهاتف</label>
          <input type="tel" name="phone" required>
        </div>

        <div class="form-group">
          <label>العنوان - محافظة الإسكندرية</label>

          <select name="address" required>
            <option value="">اختر المنطقة</option>
            <option>سموحة</option>
            <option>سيدي جابر</option>
            <option>العوايد</option>
            <option>السيوف</option>
            <option>سيدي بشر</option>
            <option>كفر عبده</option>
            <option>المنشية</option>
            <option>محطة الرمل</option>
            <option>العجمي</option>
          </select>
        </div>

        <div class="form-group">
          <label>العدد المطلوب</label>

          <select name="quantity" required>
            <option value="">اختر العدد</option>
            <option>1</option>
            <option>2</option>
            <option>3</option>
            <option>4</option>
            <option>5</option>
            <option>6</option>
            <option>7</option>
            <option>8</option>
            <option>9</option>
            <option>10</option>
          </select>
        </div>

        <div class="form-group">
          <label>الوزن المطلوب</label>

          <select name="weight" required>
            <option value="">اختر الوزن</option>
            <option>أي وزن</option>
            <option>أقل من 2 كيلو جرام</option>
            <option>من 2 إلى 2 ونص كجم</option>
            <option>أكبر من 2 ونصف بحد أقصى 3 كجم</option>
          </select>
        </div>

        <button type="submit" class="btn">
          حفظ البيانات
        </button>

      </form>

    </div>

    <div class="right-side">

      <div class="card">

        <div class="title">سجل العملاء</div>

        <a href="export.php" class="export-btn">
          تصدير Excel
        </a>

        <table>

          <thead>
            <tr>
              <th>#</th>
              <th>الاسم</th>
              <th>الهاتف</th>
              <th>العنوان</th>
              <th>العدد</th>
              <th>الوزن</th>
            </tr>
          </thead>

          <tbody>

            <?php

            include "db.php";

            $query = mysqli_query($conn, "SELECT * FROM customers ORDER BY id DESC");

            while($row = mysqli_fetch_assoc($query)){
            ?>

            <tr>
              <td><?php echo $row['id']; ?></td>
              <td><?php echo $row['name']; ?></td>
              <td><?php echo $row['phone']; ?></td>
              <td><?php echo $row['address']; ?></td>
              <td><?php echo $row['quantity_num']; ?></td>
              <td><?php echo $row['weight_type']; ?></td>
            </tr>

            <?php } ?>

          </tbody>

        </table>

      </div>

    </div>

  </div>

</body>
</html>
