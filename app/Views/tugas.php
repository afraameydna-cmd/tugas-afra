<!-- app/Views/tugas.php -->

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Catatan Tugas Cloud - Afra</title>

    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        :root {
            --primary: #4f46e5;
            --primary-hover: #4338ca;
            --bg-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            --glass: rgba(255, 255, 255, 0.95);
            --text-dark: #1e293b;
            --text-light: #64748b;
        } 

        * {
            margin: 0;
            padding: 0; 
            box-sizing: border-box;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: var(--bg-gradient);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
            color: var(--text-dark);
        }

        .container {
            width: 100%;
            max-width: 950px;
            background: var(--glass);
            border-radius: 24px;
            overflow: hidden;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
        }

        .header {
            background: white;
            padding: 40px 30px;
            text-align: center;
        }

        .header h1 {
            font-size: 2.5rem;
            font-weight: 800;
            background: var(--bg-gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: 15px;
        }

        .profile-badge {
            display: flex;
            justify-content: center;
            gap: 10px;
            flex-wrap: wrap;
        }

        .badge {
            background: #f8fafc;
            padding: 8px 16px;
            border-radius: 100px;
            font-size: 0.85rem;
            font-weight: 600;
            color: var(--primary);
            border: 1px solid #e2e8f0;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .content {
            padding: 30px;
        }

        .section-title {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 1.2rem;
            font-weight: 700;
            margin-bottom: 25px;
        }

        /* FORM */

        .form-input {
            margin-bottom: 30px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr 2fr auto;
            gap: 15px;
        }

        .form-control {
            padding: 14px;
            border-radius: 12px;
            border: 1px solid #e2e8f0;
            outline: none;
            font-family: inherit;
        }

        .btn-add {
            background: var(--primary);
            color: white;
            border: none;
            padding: 14px 20px;
            border-radius: 12px;
            cursor: pointer;
            font-weight: 600;
        }

        .btn-add:hover {
            background: var(--primary-hover);
        }

        /* TABLE */

        table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0 12px;
        }

        th {
            text-align: left;
            padding: 0 15px;
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: var(--text-light);
        }

        td {
            background: white;
            padding: 20px 15px;
        }

        td:first-child {
            border-radius: 12px 0 0 12px;
        }

        td:last-child {
            border-radius: 0 12px 12px 0;
        }

        .mata-kuliah {
            font-weight: 700;
            color: var(--primary);
        }

        .deskripsi {
            color: var(--text-light);
            font-style: italic;
        }

        .btn-delete {
            background: #ef4444;
            color: white;
            border: none;
            padding: 10px 14px;
            border-radius: 8px;
            cursor: pointer;
        }

        .btn-delete:hover {
            background: #dc2626;
        }

        @media (max-width: 768px) {

            .form-grid {
                grid-template-columns: 1fr;
            }

            .header h1 {
                font-size: 1.8rem;
            }
        }
    </style>
</head>

<body>

    <div class="container">

        <div class="header">

            <h1>CATATAN TUGAS QUE</h1>

            <div class="profile-badge">

                <div class="badge">
                    <i class="fas fa-user"></i>
                    Afra Meydina
                </div>

                <div class="badge">
                    <i class="fas fa-id-card"></i>
                    NIM: 32602400027
                </div>

            </div>

        </div>

        <div class="content">

            <div class="section-title">
                <i class="fas fa-history" style="color: var(--primary);"></i>
                Riwayat Tugas Kuliah
            </div>

            <!-- FORM -->

            <form action="/tugas/simpan" method="post" class="form-input">

    <div class="form-grid">

        <input type="text"
            name="urutan"
            class="form-control"
            placeholder="Urutan"
            required>

        <input type="text"
            name="mata_kuliah"
            class="form-control"
            placeholder="Mata Kuliah"
            required>

        <input type="text"
            name="deskripsi"
            class="form-control"
            placeholder="Deskripsi Tugas"
            required>

        <button type="submit" class="btn-add">
            <i class="fas fa-plus"></i>
            Tambah
        </button>

    </div>

</form>

            <!-- TABLE -->

            <table>

                <thead>
                    <tr>
                        <th>Urutan</th>
                        <th>Mata Kuliah</th>
                        <th>Deskripsi Tugas</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>

<?php if (!empty($tugas)) : ?>

    <?php foreach ($tugas as $item) : ?>

        <tr>

            <td>
                <?= $item['urutan']; ?>
            </td>

            <td class="mata-kuliah">
                <?= $item['mata_kuliah']; ?>
            </td>

            <td class="deskripsi">
                <?= $item['deskripsi']; ?>
            </td>

            <td>
                <form action="/tugas/hapus/<?php echo $item['id']; ?>" method="post">

    <button type="submit" class="btn-delete">
        <i class="fas fa-trash"></i>
        Hapus
    </button>

</form> 
            </td>

        </tr>

    <?php endforeach; ?>

<?php else : ?>

    <tr>
        <td colspan="4" style="text-align:center;">
            Data tugas belum tersedia
        </td>
    </tr>

<?php endif; ?>

</tbody>

            </table>

        </div>

    </div>

</body>

</html>