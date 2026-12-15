<?php
require_once 'object.php';
require_once 'player.php';
require_once 'scenes.php';
session_start();

// Which scene to show. Default to the first one.
$id = $_GET['scene'] ?? 'start';
if($id == 'start'){
	session_destroy();
	session_start();
	$_SESSION['rest'] = true;
	$_SESSION['items'] = [];
	$_SESSION['player'] = new Player();
}
$player = $_SESSION['player'];

//Runs the Rest button function
if(isset($_POST['rest'])){
	$player->setHealth(5);
	$player->setStamina(5);
	$player->setSanity(5);
}

//Checks conditions for the maze.
if(isset($_SESSION['maze_solve']) && $_SESSION['maze_solve']){
	$id = 'maze_solve';
	unset($_SESSION['maze_solve']);
}

//Checks conditions for stopping the ritual.
if($id == 'ritual_stop' && null != $player->getSpecial() && $player->getSpecial()->getName() == 'Sapphire Amulet'){
	$id = 'ritual_fail';
}

//Checks conditions for opening treasure chest.
if($id == 'treasure'){
	foreach($_SESSION['items'] as $item){
		if($item->getName() == 'Rusty Key'){
			$id = 'treasure_secret';
		}
	}
}

//Checks conditions for bread
if(null != $player->getSpecial() && $player->getSpecial()->getName() == 'Baby Cub' && $id == 'bread')
	$id = 'bread_eaten';

//Checks conditions for Amulet
if(null != $player->getSpecial() && $id == 'skeleton')
	$id = 'amulet_cub';

$scene = new Scene($id, $scenes);

if(isset($scenes[$id]['onEnter'])){
	$scenes[$id]['onEnter']();
}

//If there is a battle, checks conditions for victory.
if(isset($_SESSION['fight']) && $_SESSION['fight']){
	$_SESSION['rest'] = false;
	
	if($_SESSION['enemy']->getHealth() <= 0){
		$scene->setTtl('Enemy Defeated!');
		$scene->setChce([['Continue', strtolower($_SESSION['enemy']->getName()).'_win']]);
		$_SESSION['fight'] = false;
		$_SESSION['rest'] = true;
	}
}


//Checks conditions for player death.
if($player->getHealth() <= 0 || $player->getSanity() <= 0){
	$scene->setTtl('You Died');
	$scene->setChce([['Restart', 'start']]);
}

//Converts inventory into simple array for JavaScript to use.
$bagData = [];
foreach ($_SESSION['items'] as $slot => $item) {
    $bagData[$slot] = itemToArray($item);
}

function itemToArray($item){
	if($item == null) return null;
	return[
	'name' => $item->getName(),
	'description' => $item->getDesc(),
	'stat' => $item->getStat(),
	'usable' => $item->getUsable()->name,
	];
}
$playerItems = [
	itemToArray($_SESSION['player']->getArmor()),
	itemToArray($_SESSION['player']->getWeapon()),
	itemToArray($_SESSION['player']->getSpecial()),
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($scene->getTtl()) ?> | Castle in the Pines</title>
    <link rel="stylesheet" href="style.css">
	<script>
	const bagItems = <?= json_encode($bagData, JSON_HEX_TAG | JSON_HEX_AMP) ?>;
	const playerItems = <?= json_encode($playerItems, JSON_HEX_TAG | JSON_HEX_AMP) ?>;
	</script>
</head>
<body>
	<div id="tooltip"></div>
	<table>
		<tr>
			<td class="table-small">
				<h3>Player</h3>
				<table class="stats">
					<tr class="stats">
						<td class="equip" id="p-0"><?php if(null != $_SESSION['player']->getArmor()) echo $_SESSION['player']->getArmor()->getName(); ?></td><td class="stats"><?php if(null != $_SESSION['player']->getArmor()) echo '+'.$_SESSION['player']->getArmor()->getStat().' Defense'; ?></td>
					</tr>
					<tr class="stats">
						<td class="equip" id="p-1"><?php if(null != $_SESSION['player']->getWeapon()) echo $_SESSION['player']->getWeapon()->getName(); ?></td><td class="stats"><?php if(null != $_SESSION['player']->getWeapon()) echo '+'.$_SESSION['player']->getWeapon()->getStat().' Attack'; ?></td>
					</tr>
					<tr class="stats">
						<td class="equip" id="p-2"><?php if(null != $_SESSION['player']->getSpecial()) echo $_SESSION['player']->getSpecial()->getName(); ?></td><td class="stats"><?php if(null != $_SESSION['player']->getSpecial()) echo 'effect'; ?></td>
					</tr>
				
				</table>
				<table class="stats">
					<tr class="stats">
						<td class="stats"><p><strong>Health</strong></p></td>
						<td class="stats"><div class="container"><?php for($i=1; $i<=$player->getHealth(); $i++){echo '<div class="stat" id="health"></div>';} ?></div></td>
					</tr>
					<tr class="stats">
						<td class="stats"><p><strong>Stamina</strong></p></td>
						<td class="stats"><div class="container"><?php for($i=1; $i<=$player->getStamina(); $i++){echo '<div class="stat" id="stamina"></div>';} ?></div></td>
					</tr>
					<tr class="stats">
						<td class="stats"><p><strong>Sanity</strong></p></td>
						<td class="stats"><div class="container"><?php for($i=1; $i<=$player->getSanity(); $i++){echo '<div class="stat" id="sanity"></div>';} ?></div></td>
					</tr>
				</table>
			</td>
			
			<td class="table-center">
				<?php if(isset($_SESSION['fight']) && $_SESSION['fight']): ?>
				<section class="boss_health">
					<h3><?php echo $_SESSION['enemy']->getName(); ?></h3>
					<div class="container" id="enemy_health">
						<?php
							for($i = 1; $i <= $_SESSION['enemy']->getHealth(); $i++){
								echo '<div class="stat" id="health"></div>';
							}
						
						endif;	
						?>
					</div>
				</section>
				<form method="post">
					<button type="submit" name="rest" class="rest-button" <?php if($_SESSION['rest'] == false) echo 'style="display: none"'; ?>>Rest</button>
				</form>
				<main>
					<h1><?= htmlspecialchars($scene->getTtl()) ?></h1>
					<p class="story"><?= nl2br(htmlspecialchars($scene->getTxt())) ?></p>
					<nav class="choices" aria-label="Your choices">
						<?php foreach ($scene->getChce() as [$label, $target]): ?>
							<a href="?scene=<?= urlencode($target) ?>"><?= htmlspecialchars($label) ?></a>
						<?php endforeach; ?>
					</nav>
				</main>
			</td>
			
            <td class="bag-button">
                <form method="POST" action="use.php">
                	<select name="slot">
                    	<option disabled selected value=-1>Bag</option>
                   		<?php foreach ($_SESSION['items'] as $key => $item) {
							echo '
                        	<option value="'.$key.'">'.$item->getName().' - '.$item->getDesc().'</option>';
                    	}
                    	?>
                	</select>
                    <input type="hidden" name="scene" value="<?php echo $id; ?>"></input>
                	<button type="submit" name="use">Use Item</button>
        		</form>
            </td>
			<td class="table-small" id="bag"> 
				<h3>Bag</h3>
				<table class="bag">
					<?php
					//Creates the 5x4 inventory box with id numbers 0-19
					$idNum = 0;
						for($i=0; $i < 5; $i++){
							echo '<tr class="bag">';
							for($j=0; $j < 4; $j++){
								echo '<td class="item" id="b-'.$idNum.'">';
								if(isset($_SESSION['items'][$idNum])) echo '<p>'.$_SESSION['items'][$idNum]->getName().'</p>';
								echo '</td>';
								$idNum++;
							}
							echo '</tr>';
						}
					?>
				</table>
<script>
const tooltip = document.getElementById("tooltip");

document.querySelectorAll('td.item').forEach(cell => {
  const slot = cell.id.split('-')[1];   // "b-3" -> "3"
  const item = bagItems[slot];
  
  cell.addEventListener('click', () => {
    if (!item) return;   
	// empty slot, do nothing
    useItem(slot, item);
  });
  
  cell.addEventListener('mouseenter', () => {
	if(!item) return;
	
	tooltip.innerHTML = "<strong>" + item.name + "</strong><br>" + item.description;
	tooltip.style.display = "block";
  });
  
  cell.addEventListener('mouseleave', () => {
	if(!item) return;
	
	tooltip.style.display = 'none';
  });
  
  cell.addEventListener('mousemove', (e) => {
	if(!item) return;
	
	tooltip.style.left = (e.clientX + 12) + 'px';
	tooltip.style.top = (e.clientY + 12) + 'px';
  });
  
  
});

document.querySelectorAll('td.equip').forEach(cell => {
  const slot = cell.id.split('-')[1];
  const item = playerItems[slot];
  
  cell.addEventListener('mouseenter', () => {
	if(!item) return;
	
	tooltip.innerHTML = "<strong>" + item.name + "</strong><br>" + item.description;
	tooltip.style.display = "block";
  });
  
  cell.addEventListener('mouseleave', () => {
	if(!item) return;
	
	tooltip.style.display = 'none';
  });
  
  cell.addEventListener('mousemove', (e) => {
	if(!item) return;
	
	tooltip.style.left = (e.clientX + 12) + 'px';
	tooltip.style.top = (e.clientY + 12) + 'px';
  });
  
  
});



function useItem(slot, item) {
  //TODO If it's consumeable, item is used up and disappears.
  if(item.usable == "consumeable"){
	  const body = new FormData();
	  body.append('slot', slot);
	  
	  fetch('use.php', {method: 'POST', body: body}).then(() => location.reload());
  }
}
</script>				
			</td>
		</tr>
	</table>
</body>
</html>
