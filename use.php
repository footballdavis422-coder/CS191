<?php
	require_once 'object.php';
	require_once 'player.php';
	session_start();
	
	$slot = (int)($_POST['slot'] ?? -1);
	

	if(isset($_SESSION['items'][$slot])){
		$item = $_SESSION['items'][$slot];
		$player = $_SESSION['player'];
        
		
		switch($item->getName()){
			case 'Bread':
				$player->setHealth($player->getHealth() + $item->getStat());
				break;
				
			case 'Potion':
				$player->setHealth($player->getHealth() + $item->getStat());
				$player->setStamina($player->getStamina() + $item->getStat());
				break;
		}
		
		unset($_SESSION['items'][$slot]);
	}
header("location: index.php?scene=$_POST[scene]");
exit;
?>
