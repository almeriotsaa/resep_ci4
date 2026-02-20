<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<div class="container mt-5">

    <div class="d-flex justify-content-between mb-3">
        <h2>Daftar Resep</h2>
        <a href="/recipes/create" class="btn btn-primary">+ Tambah Resep</a>
    </div>

    <table class="table table-bordered table-hover align-middle">
        <thead class="table-dark text-center">
            <tr>
                <th>No</th>
                <th>Gambar</th>
                <th>Judul</th>
                <th>Deskripsi</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php $no = 1; ?>
            <?php foreach ($recipes as $r): ?>
                <tr>
                    <td class="text-center"><?= $no++; ?></td>

                    <td class="text-center">
                        <img src="/uploads/<?= $r['image']; ?>" width="80" class="rounded">
                    </td>

                    <td><?= $r['title']; ?></td>

                    <td><?= substr($r['description'], 0, 80); ?>...</td>

                    <td class="text-center">
                        <a href="/recipes/detail/<?= $r['id']; ?>" class="btn btn-info btn-sm">Detail</a>
                        <a href="/recipes/edit/<?= $r['id']; ?>" class="btn btn-warning btn-sm">Edit</a>
                        <a href="/recipes/delete/<?= $r['id']; ?>" 
                           class="btn btn-danger btn-sm"
                           onclick="return confirm('Yakin mau hapus?')">
                           Hapus
                        </a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

</div>