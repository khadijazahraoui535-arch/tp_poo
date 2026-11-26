<?php

class Voiture
{
    private string $marque;

    public function setMarque(string $m): void
    {
        $this->marque = $m;
    }

    public function afficher(): void
    {
        echo "Marque: " . $this->marque . PHP_EOL;
    }
}

$v1 = new Voiture();
$v1->setMarque("Toyota");
$v1->afficher();