<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upload</title>
</head>

<body>
    <form action="<?= site_url('import/upload2') ?>" method="post" enctype="multipart/form-data">
        <input type="file" name="csv_file">
        <button type="submit">Importer</button>
    </form>
</body>

</html>