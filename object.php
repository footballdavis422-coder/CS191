<?php
	enum usable{
		case armor; //Defense +
		case weapon; //Attack +
		case special; //TBD
		case consumeable; //Health +
	}

	class Item{
		private $name;
		private $description;
		private $usable; //What type of use in the enum usable?
		private $stat; //How much of its assigned stat does it increase?	
		
		public function __construct($nm, $des, $usable, $stat){
			$this->name = $nm;
			$this->description = $des;
			$this->usable = $usable;
			$this->stat = $stat;
		}
		
		public function getName(){return $this->name;}
		public function getDesc(){return $this->description;}
		public function getUsable(){return $this->usable;}
		public function getStat(){return $this->stat;}
	}
	
	
?>