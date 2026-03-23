<?php

$max = 999;
$errors = [];
$n = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $raw = isset($_POST['size']) ? trim($_POST['size']) : '';
    if ($raw === '') {
        $errors[] = 'Please enter a table size.';
    } elseif (!ctype_digit($raw)) {
        $errors[] = 'Size must be a positive integer.';
    } else {
        $n = (int)$raw;
        if ($n < 1) $errors[] = 'Size must be at least 1.';
        if ($n > $max) $errors[] = "Size must be {$max} or less.";
    }
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Multiplication Table</title>
  <style>
    body { font-family: Arial, Helvetica, sans-serif; padding:20px; background:#f6f6f6; }
    .error { color:#b00020; margin-bottom:12px; }
    table { border-collapse:collapse; background:#fff; margin-top:12px; }
    th, td { border:1px solid #ccc; padding:10px 14px; text-align:center; min-width:48px; }
    th { background:#eee; font-weight:700; }
    .header-cell { background:#f0f0f0; font-weight:700; }
    @media (max-width:600px) { th, td { padding:8px; min-width:36px; } }
  </style>
</head>
<body>

<h3>Multiplication Table</h3>

<?php if ($errors): ?>
  <div class="error"><strong>Error</strong>: <?php echo htmlspecialchars(implode(' ', $errors)); ?></div>
<?php endif; ?>

<?php if ($n !== null && empty($errors)): ?>
  <table>
    <tr>
      <th class="header-cell"></th>
      <?php for ($col = 1; $col <= $n; $col++): ?>
        <th class="header-cell"><?php echo $col; ?></th>
      <?php endfor; ?>
    </tr>

    <?php for ($row = 1; $row <= $n; $row++): ?>
      <tr>
        <th class="header-cell"><?php echo $row; ?></th>
        <?php for ($col = 1; $col <= $n; $col++): ?>
          <td><?php echo $row * $col; ?></td>
        <?php endfor; ?>
      </tr>
    <?php endfor; ?>
  </table>
<?php else: ?>
  <p><strong>Note</strong>: Submit the form from your HTML page to generate the table. Allowed range 1 to <?php echo $max; ?>.</p>
<?php endif; ?>

</body>
</html>
