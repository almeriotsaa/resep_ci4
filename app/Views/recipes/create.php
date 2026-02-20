<form action="/recipes/store" method="post" enctype="multipart/form-data">
    <input type="text" name="title" placeholder="Judul Resep"><br>
    <textarea name="description" placeholder="Deskripsi"></textarea><br>
    <textarea name="ingredients" placeholder="Bahan-bahan"></textarea><br>
    <input type="file" name="image"><br>
    <button type="submit">Simpan</button>
</form>