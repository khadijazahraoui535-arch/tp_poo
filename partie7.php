<?php

class Compte
{
    public function __construct(
        private float $montant,
        private float $interet
    ) {}

    public function get_montant(): float
    {
        return $this->montant;
    }

    public function un_an(): void
    {
        $this->montant = $this->montant * (1 + ($this->interet / 100));
    }
}

$c1 = new Compte(400.0, 10.0);
$c2 = new Compte(2500.0, 5.0);

for ($i = 1; $i <= 10; $i++) {
    $c1->un_an();
    $c2->un_an();
}

echo "Valeur du compte 1 = " . number_format($c1->get_montant(), 2, ',', ' ') . " dirhams" . PHP_EOL;
echo "Valeur du compte 2 = " . number_format($c2->get_montant(), 2, ',', ' ') . " dirhams" . PHP_EOL;