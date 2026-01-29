<?php
    class Voiture {
        private $marque;
        private $modele;
        private $vitesse = 0;
	
	public function __construct($marque, $modele){
		$this->marque = $marque;
		$this->modele = $modele;
	}

        public function accelerer($amount) {
            	return $this->vitesse += $amount;
        }
    }

	$car1 = new Voiture("mer", 86);
	$car = $car1->accelerer(10);

	$car2 = new Voiture('od', 83);
	$carr = $car2->accelerer(20);
