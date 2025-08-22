<div class="dashboard-header">
    <h1>CMS Dashboard</h1>
    <a href="<?php echo site_url('auth/logout'); ?>" class="btn logout-btn">Logout</a>
</div>
<div class="dashboard-container">
    <div class="dashboard-top">
        <h2>Posts</h2>
        <a href="<?php echo site_url('posts/create'); ?>" class="btn add-btn">+ Add New Post</a>
    </div>
    <table class="dashboard-table">
        <thead>
            <tr>
                <th>Title</th>
                <th>Slug</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach($posts as $post): ?>
            <tr>
                <td><?php echo htmlspecialchars($post['title']); ?></td>
                <td><?php //echo htmlspecialchars($post['slug']); ?></td>
                <td>
                    <a href="<?php echo site_url('posts/edit/'.$post['id']); ?>" class="btn edit-btn">Edit</a>
                    <a href="<?php echo site_url('posts/delete/'.$post['id']); ?>" class="btn delete-btn">Delete</a>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>