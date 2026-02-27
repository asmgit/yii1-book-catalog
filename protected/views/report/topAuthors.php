<h1>Top 10 authors in <?php echo (int)$year; ?></h1>

<form method="get">
    <label>Year:
        <input type="text" name="year" value="<?php echo CHtml::encode($year); ?>">
    </label>
    <button type="submit">Show</button>
</form>

<?php if (empty($rows)): ?>
    <p>No data.</p>
<?php else: ?>
    <table border="1" cellpadding="4">
        <tr>
            <th>#</th>
            <th>Author</th>
            <th>Number of books</th>
        </tr>
        <?php foreach ($rows as $i => $row): ?>
            <tr>
                <td><?php echo $i + 1; ?></td>
                <td><?php echo CHtml::encode($row['name']); ?></td>
                <td><?php echo (int)$row['books_count']; ?></td>
            </tr>
        <?php endforeach; ?>
    </table>
<?php endif; ?>

