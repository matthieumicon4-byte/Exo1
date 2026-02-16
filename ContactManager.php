<?php
declare(strict_types=1);

require_once __DIR__ . '/DBConnect.php';
require_once __DIR__ . '/Contact.php';

class ContactManager
{
    private DBConnect $dbConnect;

    public function __construct()
    {
        $this->dbConnect = new DBConnect();
    }

    public function findAll(): array
    {
        $pdo = $this->dbConnect->getPDO();
        $stmt = $pdo->query("SELECT id, name, email, phone_number FROM contact");

        $contacts = [];
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $c = new Contact();
            $c->setId((int)$row['id']);
            $c->setName($row['name']);
            $c->setEmail($row['email']);
            $c->setPhoneNumber($row['phone_number']);
            $contacts[] = $c;
        }

        return $contacts;
    }

    public function findById(int $id): ?Contact
    {
        $pdo = $this->dbConnect->getPDO();
        $stmt = $pdo->prepare("SELECT id, name, email, phone_number FROM contact WHERE id = :id");
        $stmt->execute(['id' => $id]);

        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$row) {
            return null;
        }

        $c = new Contact();
        $c->setId((int)$row['id']);
        $c->setName($row['name']);
        $c->setEmail($row['email']);
        $c->setPhoneNumber($row['phone_number']);

        return $c;
    }

    public function update(Contact $contact): void
    {
        $pdo = $this->dbConnect->getPDO();

        $stmt = $pdo->prepare("
            UPDATE contact
            SET name = :name, email = :email, phone_number = :phone
            WHERE id = :id
        ");

        $stmt->execute([
            'id' => $contact->getId(),
            'name' => $contact->getName(),
            'email' => $contact->getEmail(),
            'phone' => $contact->getPhoneNumber(),
        ]);
    }
}
