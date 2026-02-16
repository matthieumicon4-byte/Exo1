<?php

declare(strict_types=1);

class DBConnect
{
    private ?PDO $pdo = null;

    public function getPDO(): PDO
    {
        if ($this->pdo === null) {
            $this->pdo = new PDO(
                'mysql:host=localhost;dbname=contact;charset=utf8',
                'root',
                ''
            );
            $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        }

        return $this->pdo;
    }
}

class Contact
{
    private ?int $id = null;
    private ?string $name = null;
    private ?string $email = null;
    private ?string $phoneNumber = null;

    public function __construct(?int $id = null, ?string $name = null, ?string $email = null, ?string $phoneNumber = null)
    {
        $this->id = $id;
        $this->name = $name;
        $this->email = $email;
        $this->phoneNumber = $phoneNumber;
    }

    public function getId(): ?int { return $this->id; }
    public function getName(): ?string { return $this->name; }
    public function getEmail(): ?string { return $this->email; }
    public function getPhoneNumber(): ?string { return $this->phoneNumber; }

    public function __toString(): string
    {
        return sprintf(
            "%d - %s - %s - %s",
            $this->id ?? 0,
            $this->name ?? '',
            $this->email ?? '',
            $this->phoneNumber ?? ''
        );
    }
}

class ContactManager
{
    public function __construct(private DBConnect $dbConnect)
    {
    }

    /**
     * @return Contact[]
     */
    public function findAll(): array
    {
        $pdo = $this->dbConnect->getPDO();
        $stmt = $pdo->query("SELECT id, name, email, phone_number FROM contact");
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $contacts = [];
        foreach ($rows as $row) {
            $contacts[] = new Contact(
                (int)$row['id'],
                $row['name'],
                $row['email'],
                $row['phone_number']
            );
        }

        return $contacts;
    }
}

// on instancie nos classes 1 seule fois
$db = new DBConnect();
$manager = new ContactManager($db);

while (true) {
    $line = readline("Entrez votre commande : ");

    if ($line === "list") {
        $contacts = $manager->findAll();

        if (empty($contacts)) {
            echo "Aucun contact.\n";
            continue;
        }

        foreach ($contacts as $contact) {
            echo $contact . PHP_EOL;
        }

        continue;
    }

    if ($line === "exit") {
        echo "Bye !\n";
        break;
    }

    echo "Commande inconnue. Essayez: list ou exit\n";
}
