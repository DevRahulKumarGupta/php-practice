<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Multiplication Tables 1–10 (PHP)</title>
  <style>
    :root { font-family: system-ui, -apple-system, Segoe UI, Roboto, sans-serif; }
    body { margin: 24px; }
    h1 { margin: 0 0 16px; }
    .wrap {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
      gap: 16px;
    }
    .card {
      border: 1px solid #e5e7eb;
      border-radius: 12px;
      padding: 14px 16px;
      box-shadow: 0 1px 2px rgba(0,0,0,.04);
      background: #fff;
    }
    .card h2 {
      margin: 0 0 8px;
      font-size: 16px;
    }
    .pairs { margin: 0; padding-left: 20px; line-height: 1.6; }
    .muted { color: #6b7280; font-size: 12px; margin-top: 6px; }
  </style>
</head>
<body>
  <h1>Multiplication Tables 1–10</h1>
  <p class="muted">Generated with PHP loops.</p>

  <div class="wrap">
    <?php for ($n = 1; $n <= 10; $n++): ?>
      <div class="card">
        <h2>Table of <?php echo $n; ?></h2>
        <ol class="pairs">
          <?php for ($i = 1; $i <= 10; $i++): ?>
            <li><?php echo $n . " × " . $i . " = " . ($n * $i); ?></li>
          <?php endfor; ?>
        </ol>
      </div>
    <?php endfor; ?>
  </div>

  <hr style="margin:24px 0;">
  <h2>10×10 Grid (optional)</h2>
  <p class="muted">Same data displayed as a single table.</p>
  <table border="1" cellpadding="8" cellspacing="0">
    <thead>
      <tr>
        <th>×</th>
        <?php for ($col = 1; $col <= 10; $col++): ?>
          <th><?php echo $col; ?></th>
        <?php endfor; ?>
      </tr>
    </thead>
    <tbody>
      <?php for ($row = 1; $row <= 10; $row++): ?>
        <tr>
          <th><?php echo $row; ?></th>
          <?php for ($col = 1; $col <= 10; $col++): ?>
            <td><?php echo $row * $col; ?></td>
          <?php endfor; ?>
        </tr>
      <?php endfor; ?>
    </tbody>
  </table>
</body>
</html>
