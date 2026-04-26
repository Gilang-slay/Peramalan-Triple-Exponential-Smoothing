<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Petunjuk Import</title>
</head>
<body>
    <h1>Petunjuk Import Data</h1>

    <form action="{{ route('import.process') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <label for="file">Pilih file untuk diimport:</label>
        <input type="file" id="file" name="file" accept=".csv, .xlsx">

        <br><br>

        <label for="jangan_update_stok">
            <input type="checkbox" id="jangan_update_stok" name="jangan_update_stok" value="1">
            Jangan update stok sama sekali (untuk data historis)
        </label>

        <br><br>

        <button type="submit">Proses Import</button>
    </form>
</body>
</html>