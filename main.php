<?php
declare(strict_types=1);

require_once __DIR__ . '/Command.php';

$cmd = new Command();

while (true) {
    $line = trim(readline("Entrez votre commande : "));

    if ($line === 'exit') {
        echo "Bye !\n";
        break;
    }

    if ($line === 'help') {
        $cmd->help();
        continue;
    }

    if ($line === 'list') {
        $cmd->list();
        continue;
    }

    if (preg_match('/^detail\s+(\d+)$/', $line, $m)) {
        $cmd->detail((int)$m[1]);
        continue;
    }

    if (preg_match('/^modify\s+(\d+)$/', $line, $m)) {
        $cmd->modify((int)$m[1]);
        continue;
    }

    echo "Commande inconnue. Tapez 'help'.\n";
}
