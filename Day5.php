<?php
    class Voiture {
        private $marque;
        private $modele;
        private $vitesse = 0;

        public function __construct($marque, $modele){
                $this->marque = $marque;
                $this->modele = $modele;
	}

	public function getVitesse(){
		return $this->vitesse;
	}

	public function setVitesse(int $v){
		$this->vitesse = $v;
	}

        public function accelerer($amount) {
                return $this->vitesse += $amount;
        }
    }
    
    class CompteBancaire {
	    private $solde;


	    public function deposer($d){
		    if($d < 0 ){
		    	return "u can't add neg value";
		    }else{
		    	return $this->solde += $d;
		    }
	    }

	    public function retirer($r){
		    if($this->solde >= $r){
		    	return $this->solde -= $r;
		    }else{
		    	return "no";
		    }
	    }
    }

    $gh = new CompteBancaire(10);
    echo "deposet : " . $gh->deposer(10) . "\n";
    echo "retrie : " . $gh->retirer(13) . "\n";
