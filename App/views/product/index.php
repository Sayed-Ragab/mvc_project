<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
<table border="1" cellpadding="10" cellspacing="0">
    <thead>
        <tr>
            <th>#</th>
            <th>اسم المنتج</th>
            <th>السعر</th>
        </tr>
    </thead>

    <tbody>
        <?php foreach($products as $prod):?>
        <tr>
            <td><?php echo $prod['id']?></td>
            <td><?php echo $prod['name']?></td>
            <td><?php echo $prod['price']?></td>
        </tr>
        <?php endforeach?>
    </tbody>
</table>
</body>
</html>