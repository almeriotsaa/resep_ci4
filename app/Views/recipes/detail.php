<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<div class="container mt-5">

    <a href="/recipes" class="btn btn-secondary mb-4">← Kembali</a>

    <div class="card shadow">
        <div class="row g-0">
            
            <div class="col-md-5">
                <img src="/uploads/<?= $recipe['image']; ?>" 
                     class="img-fluid rounded-start w-100"
                     style="height:100%; object-fit:cover;">
            </div>

            <div class="col-md-7">
                <div class="card-body">

                    <h2 class="card-title mb-3">
                        <?= $recipe['title']; ?>
                    </h2>

                    <h5 class="text-muted">Deskripsi</h5>
                    <p><?= $recipe['description']; ?></p>

                    <hr>

                    <h5 class="text-muted">Bahan-bahan</h5>

                    <ul class="list-group list-group-flush">
                        <?php 
                        $ingredients = explode(",", $recipe['ingredients']);
                        foreach($ingredients as $item): 
                        ?>
                            <li class="list-group-item">
                                <?= trim($item); ?>
                            </li>
                        <?php endforeach; ?>
                    </ul>

                </div>
            </div>

        </div>
    </div>

</div>