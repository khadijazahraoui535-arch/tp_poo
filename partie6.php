<?php

// --- 6.1 Découverte : Animal, Chien, Chat ---
class Animal
{
    public function manger(): void
    {
        echo "L'animal mange." . PHP_EOL;
    }
}

class Chien extends Animal
{
    public function aboyer(): void
    {
        echo "Le chien aboie : Woof !" . PHP_EOL;
    }
}

class Chat extends Animal
{
    public function miauler(): void
    {
        echo "Le chat miaule : Miaou !" . PHP_EOL;
    }
}

$c = new Chien();
$c->manger();
$c->aboyer();

$chat = new Chat();
$chat->manger();
$chat->miauler();

// --- 6.2 parent:: et redéfinition ---
class PersonneBase
{
    public function __construct(
        protected string $nom
    ) {}

    public function presentation(): string
    {
        return "Je suis {$this->nom}";
    }
}

class EtudiantDemo extends PersonneBase
{
    public function __construct(
        string $nom,
        private string $filiere
    ) {
        parent::__construct($nom);
    }

    public function presentation(): string
    {
        return parent::presentation() . ", étudiant en " . $this->filiere;
    }
}

$eDemo = new EtudiantDemo("Ahmed", "Informatique");
echo $eDemo->presentation() . PHP_EOL;

// --- 6.3 final et readonly ---
class Base
{
    final public function afficher(): void
    {
        echo "Méthode finale de Base." . PHP_EOL;
    }
}

final class Outil
{
    public function utiliser(): void
    {
        echo "Outil final." . PHP_EOL;
    }
}

class Produit
{
    public function __construct(
        public readonly string $reference
    ) {}
}

$p = new Produit("REF-001");
echo "Référence : " . $p->reference . PHP_EOL;

// --- 6.4 Exercice principal : Personne et Etudiant ---
class Personne
{
    public function __construct(
        private string $nom,
        private string $prenom,
        private string $dateNaissance,
        private string $villeNaissance,
        private string $cin
    ) {}

    protected function getAge(): int
    {
        $naissance = new DateTime($this->dateNaissance);
        $aujourdhui = new DateTime();
        return $naissance->diff($aujourdhui)->y;
    }

    public function __toString(): string
    {
        return "{$this->prenom} {$this->nom} ({$this->getAge()} ans)";
    }
}

class Etudiant extends Personne
{
    public function __construct(
        string $nom,
        string $prenom,
        string $dateNaissance,
        string $villeNaissance,
        string $cin,
        private string $cne
    ) {
        parent::__construct($nom, $prenom, $dateNaissance, $villeNaissance, $cin);
    }

    public function getCne(): string
    {
        return $this->cne;
    }

    public function __toString(): string
    {
        return parent::__toString() . " - CNE : {$this->cne}";
    }
}

$etudiants = [
    new Etudiant("Zahraoui", "Khadija", "2002-04-12", "Marrakech", "EE111111", "R130001001"),
    new Etudiant("Nejmi", "Amal", "2002-07-22", "Casablanca", "BK222222", "R130001002"),
    new Etudiant("Tahiri", "Bayane", "2001-11-05", "Rabat", "AB333333", "R130001003"),
    new Etudiant("El Mansouri", "Youssef", "2002-01-19", "Fès", "CD444444", "R130001004"),
    new Etudiant("Bennani", "Salma", "2003-03-30", "Agadir", "SH555555", "R130001005"),
];

foreach ($etudiants as $etudiant) {
    echo $etudiant . PHP_EOL;
}