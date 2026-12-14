<?php
	class Player{
		//Equipment
		private $armor; //Determines the strength of attacks you can withstand
		private $weapon; //Determines the damange you do to enemies
		private $special; //Differs from items
		
		//Stats
		private $health; //How many hits you can take. Depleting to zero means defeat.
		private $stamina; //Used for certain actions, including attacking.
		private $sanity; //Some enemies may attack sanity. Depleting to zero means defeat.
		
		public function __construct(){
			$this->setArmor(new Item("Leather Armor", "Tough leather armor. It's got a few scratches, but still gets the job done. +2 Defense", usable::armor, 2));
			$this->setWeapon(new Item("Iron Sword", "Simple iron sword. It's a little rusty, but still sharp. +1 Attack", usable::weapon, 1));
			
			$this->setHealth(5);
			$this->setStamina(5);
			$this->setSanity(5);
		}
		
		public function getArmor(){return $this->armor;}
		public function getWeapon(){return $this->weapon;}
		public function getSpecial(){return $this->special;}
		public function getHealth(){return $this->health;}
		public function getStamina(){return $this->stamina;}
		public function getSanity(){return $this->sanity;}
		
		public function setArmor($arm){$this->armor = $arm;}
		public function setWeapon($wpn){$this->weapon = $wpn;}
		public function setSpecial($spc){$this->special = $spc;}
		public function setHealth($var){$this->health = $var;}
		public function setStamina($var){$this->stamina = $var;}
		public function setSanity($var){$this->sanity = $var;}
	}

?>