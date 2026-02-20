<form action="/recipes/update/<?= $recipe['id']; ?>" method="post" enctype="multipart/form-data">
    <input type="hidden" name="old_image" value="<?= $recipe['image']; ?>">

    <input type="text" name="title" value="<?= $recipe['title']; ?>"><br>
    <textarea name="description"><?= $recipe['description']; ?></textarea><br>
    <textarea name="ingredients"><?= $recipe['ingredients']; ?></textarea><br>

    <img src="/uploads/<?= $recipe['image']; ?>" width="120"><br>
    <input type="file" name="image"><br>

    <button type="submit">Update</button>
</form>