<?php
	class Enemy{
		private $name;
		private $health;
		private $attack;
		private $accuracy;
		
		public function __construct($nm, $hth, $att, $acc){
			$this->name = $nm;
			$this->health = $hth;
			$this->attack = $att;
			$this->accuracy = $acc;
		}
		
		public function attack(){
			return rand(0,100) <= $this->accuracy; //If the random number created is less than or equal to the accuracy, it passes the attack.
		}
		
		public function getName(){return $this->name;}
		public function getHealth(){return $this->health;}
		public function getAttack(){return $this->attack;}
		
		public function setHealth($hth){$this->health = $hth;}
	}
?>