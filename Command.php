<?php
declare(strict_types=1);

require_once __DIR__ . '/ContactManager.php';

class Command
{
    private ContactManager $contactManager;

    public function __construct()
    {
        $this->contactManager = new ContactManager();
    }

    public function list(): void
    {
        foreach ($this->contactManager->findAll() as $contact) {
            echo $contact . PHP_EOL;
        }
    }

    public function detail(int $id): void
    {
        $contact = $this->contactManager->findById($id);

        if ($contact === null) {
            echo "Contact introuvable.\n";
            return;
        }

        echo $contact . PHP_EOL;
    }

    public function modify(int $id): void
    {
        $contact = $this->contactManager->findById($id);

        if ($contact === null) {
            echo "Contact introuvable.\n";
            return;
        }

        echo "Contact actuel: " . $contact . PHP_EOL;

        $name = readline("Nouveau nom (laisser vide pour garder): ");
        $email = readline("Nouvel email (laisser vide pour garder): ");
        $phone = readline("Nouveau téléphone (laisser vide pour garder): ");

        if (trim($name) !== '') { $contact->setName($name); }
        if (trim($email) !== '') { $contact->setEmail($email); }
        if (trim($phone) !== '') { $contact->setPhoneNumber($phone); }

        $this->contactManager->update($contact);

        echo "Contact mis à jour.\n";
    }

    public function help(): void
    {
        echo "Commandes disponibles :\n";
        echo "  help               Affiche l'aide\n";
        echo "  list               Liste tous les contacts\n";
        echo "  detail <id>        Affiche un contact\n";
        echo "  modify <id>        Modifie un contact\n";
        echo "  exit               Quitte le programme\n";
    }
}
