<!DOCTYPE html>
<html>
<head>
    <title>Print Item</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        td { padding: 5px; }
        .table-item, .table-item th, .table-item td {
            border: 1px solid black;
        }
        .footer {
            position: fixed;
            bottom: 0;
            width: 100%;
            font-size: 10px;
            text-align: right;
        }
    </style>
</head>
<body>

    <h2>Detail Master Item</h2>
    <table>
        <tr>
            <td><strong>Kode</strong></td>
            <td>: {{ $item->kode }}</td>
        </tr>
        <tr>
            <td><strong>Nama</strong></td>
            <td>: {{ $item->nama }}</td>
        </tr>
        <tr>
            <td><strong>Kategori</strong></td>
            <td>: {{ $item->category ? $item->category->nama : '-' }}</td>
        </tr>
        <tr>
            <td><strong>Jenis</strong></td>
            <td>: {{ $item->jenis }}</td>
        </tr>
        <tr>
            <td><strong>Harga Beli</strong></td>
            <td>: {{ number_format($item->harga_beli) }}</td>
        </tr>
        <tr>
            <td><strong>Harga Jual</strong></td>
            <td>: 
                {{ number_format($item->harga_beli + ($item->harga_beli * $item->laba / 100)) }}
            </td>
        </tr>
        <tr>
            <td><strong>Supplier</strong></td>
            <td>: {{ $item->supplier }}</td>
        </tr>
    </table>
    <div class="footer">
        Dicetak pada: {{ $printed_at }}
    </div>

</body>
</html>