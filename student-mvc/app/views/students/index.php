<h2>Students</h2>

<table borders="1" cellpadding="5">
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Student ID</th>
        <th>Email</th>
        <th>Action</th>
    </tr>

    <?php foreach ($students as $s): ?>
        <tr>
            <td><?php echo $s['id']; ?></td>
            <td><?php echo $s['student_name']; ?></td>
            <td><?php echo $s['student_id']; ?></td>
            <td><?php echo $s['email']; ?></td>
            <td>
                <a href="index.php?controller=student&action=delete&id=<?php echo $s['id']; ?>"
                   onclick="return confirm('Delete this student?');">
                    Delete
                </a>
            </td>
        </tr>
    <?php endforeach; ?>
</table>