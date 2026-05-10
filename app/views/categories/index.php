<h2>Categories</h2>

<form method="POST" action="/mvc-blog/public/index.php?url=categories/store">
    <input type="text" name="name" placeholder="Category name">
    <button>Add</button>
</form>

<p><strong>Category:</strong> <?php echo $post['category_name']; ?></p>

<?php foreach ($categories as $cat): ?>
    <p><?php echo $cat['name']; ?></p>
<?php endforeach; ?>