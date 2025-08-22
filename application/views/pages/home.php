<p>Welcome to the home page!</p>
<p>This is where you can find the latest posts.</p>

<!-- Displaying the posts -->
<?php if (!empty($posts)): ?>
    <ul>
        <?php foreach ($posts as $post): ?>
            <li><?php echo $post['title']; ?> - <?php echo $post['description']; ?></li>
        <?php endforeach; ?>
    </ul>
<?php else: ?>
    <p>No posts available.</p>
<?php endif; ?>
