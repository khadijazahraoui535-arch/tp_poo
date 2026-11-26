<?php

class Personne
{
    private string $nom;
    private string $prenom;
    private string $dateNaissance;
    private string $villeNaissance;
    private string $cin;

    /** @var array<string, mixed> Propriétés dynamiques ajoutées à l'exécution */
    private array $donneesDynamiques = [];

    public function __construct(
        string $nom = "",
        string $prenom = "",
        string $dateNaissance = "2000-01-01",
        string $villeNaissance = "",
        string $cin = ""
    ) {
        $this->nom = $nom;
        $this->prenom = $prenom;
        $this->dateNaissance = $dateNaissance;
        $this->villeNaissance = $villeNaissance;
        $this->cin = $cin;
    }

    public function __set(string $name, mixed $value): void
    {
        if ($name === "nom") {
            if (!is_string($value) || trim($value) === "" || mb_strlen(trim($value)) < 2) {
                throw new InvalidArgumentException(
                    "Le nom ne doit pas être vide et doit contenir au moins 2 caractères."
                );
            }
            $this->nom = trim($value);
            return;
        }

        if (property_exists($this, $name)) {
            $this->$name = $value;
            return;
        }

        // Propriété inexistante : stockage dynamique contrôlé
        $this->donneesDynamiques[$name] = $value;
    }

    public function __get(string $name): mixed
    {
        if ($name === "nom") {
            return $this->nom;
        }

        if (property_exists($this, $name)) {
            return $this->$name;
        }

        return $this->donneesDynamiques[$name] ?? null;
    }

    public function __isset(string $name): bool
    {
        if ($name === "nom") {
            return isset($this->nom);
        }

        if (property_exists($this, $name)) {
            return isset($this->$name);
        }

        return isset($this->donneesDynamiques[$name]);
    }

    public function __unset(string $name): void
    {
        if ($name === "nom") {
            unset($this->nom);
            return;
        }

        if (property_exists($this, $name)) {
            unset($this->$name);
            return;
        }

        unset($this->donneesDynamiques[$name]);
    }
}

// Programme de test
$p = new Personne("Hachimi", "Sara", "2000-05-14", "Marrakech", "EE123456");

$p->nom = "Hachimi"; // -> __set
echo $p->nom . PHP_EOL; // -> __get
var_dump(isset($p->nom)); // -> __isset (true)

unset($p->nom); // -> __unset
var_dump(isset($p->nom)); // -> false

$p->telephone = "0600000000"; // propriété inexistante -> __set puis __get
echo "Téléphone : " . $p->telephone . PHP_EOL;

// Test validation __set (décommente pour tester l'exception InvalidArgumentException)
// $p->nom = "A";