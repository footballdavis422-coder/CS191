<?php
require_once 'enemy.php';
// All story content lives here. To add a scene, add an entry to this array.
// Each choice is [button text, id of the scene it leads to].
// A scene with no choices is an ending (set 'ending' => 'death' or 'win').


class Scene{
	private $title;
	private $text;
	private $choices = [];
	
	public function __construct($scene, $scenes){
		if(isset($scenes[$scene])){
			$this->setScene($scenes[$scene]);
		}else{
		$this->noScene();
		}
	}
	
	public function noScene(){
		$this->setTtl('Scene does not exist');
		$this->setTxt('Something went wrong and this scene doesn\'t exist.');
		$this->setChce($return = [['Return to start', 'start']]);
		
	}
	
	public function setScene($scene){
		$this->setTtl($scene['title']);
		$this->setTxt($scene['text']);
		$this->setChce($scene['choices']);
	}
	
	public function setTtl($thing){$this->title = $thing;}
	public function setTxt($thing){$this->text = $thing;}
	public function setChce($thing){$this->choices = $thing;}
	public function getTtl(){return $this->title;}
	public function getTxt(){return $this->text;}
	public function getChce(){return $this->choices;}
}


$scenes = 
[
    'start' => [
        'title'   => 'The Forest Edge',
        'text'    => "Mist hangs between the pines as you reach the end of the old road. "
                   . "Ahead, a castle rises out of the trees, its towers crooked and dark. "
                   . "The main road runs straight to the gate. A narrow trail bends away "
                   . "through the undergrowth.",
        'choices' => [
            ['Follow the main road', 'gate'],
            ['Take the hidden trail', 'trail'],
        ],
    ],

	'gate'	=> [
		'title'		=> 'Castle Gate',
		'text'		=> "A rusted iron gate stands half-open, and the castle looms behind it. Nobody answers when you call out.",
		'choices'	=> [
			['Knock on the great door', 'great_hall'],
			['Climb the crumbling wall', 'wall_fall'],
			['Search for a side entrance', 'kitchen'],
		],
	],
	
	'great_hall'	=> [
		'title'		=> 'Great Hall',
		'text'		=> "A huge, dusty hall with torn banners and a cold fireplace. A grand staircase climbs into shadow, and a low door in the corner leads downward.",
		'choices'	=> [
			['Climb the grand staircase', 'tower_stairs'],
			['Open the low door', 'cellar'],
		],
	],
	
	'tower_stairs'	=> [
		'title'		=> 'Tower Stairs',
		'text'		=> "A narrow spiral staircase winds up the tower. On the landing near the top, a suit of armor stands in the way, holding a sword.",
		'choices'	=> [
			['Sneak past the armor', 'armor_death'],
			['Bow to the armor, as if to a knight', 'chest_room'],
		],
	],
	
	'chest_room'	=> [
		'title'		=> 'Chest Room',
		'text'		=> "The top of the castle. Moonlight falls through a broken roof onto an old chest bound in iron, and the lock is already hanging open.",
		'choices'	=> [
			['Throw open the lid', 'treasure'],
		],
	],
	
	'kitchen'	=> [
		'title'		=> 'Kitchen',
		'text'		=> "A cold, cluttered kitchen with a pot of something long-spoiled on the stove. Another door leads further in.",
		'choices'	=> [
			['Take a loaf of bread from the shelf', 'bread'],
			['Go through the inner door', 'great_hall'],
		],
	],
	
	'bread'	=> [
		'title'		=> '',
		'text'		=> "It's stale, but it's food",
		'onEnter'	=> function () {
			if(!isset($_SESSION['bread'])){
			
			$_SESSION['items'][] = new Item("Bread", "An old piece of bread: +1 Health", usable::consumeable, 1);
			$_SESSION['bread'] = true;
			}
		},
		'choices'	=> [
			['Go through the inner door', 'great_hall'],
		],
	],
	
	'bread_eaten'	=> [
		'title'		=> 'Bread Crumbs',
		'text'		=> 'Before you can grab it, your baby cub snatches the bread in its mouth. Your stomach growls in protest, but the cub only smiles and dances as it continues to follow behind you.',
		'choices'	=> [
			['Go through the inner door', 'great_hall'],
		],
	],
	
	'cellar'	=> [
		'title'		=> 'Cellar',
		'text'		=> "Stone steps lead down into a damp cellar. There’s a shelf with a rusted key and, in the far wall, an iron door with scratches on the inside.",
		'choices'	=> [
			['Open the iron door', 'cellar_death'],
			['Take the key', 'rusty_key'],
			['Go back up', 'great_hall']
		],
	],
	
	'rusty_key'		=> [
		'title'		=> 'Rusty Key',
		'text'		=> 'You take the rusty key. It must be used for something...',
		'onEnter'	=> function(){
			if(!isset($_SESSION['key'])){
				$_SESSION['items'][] = new Item('Rusty Key', 'An old key that must belong to some lock in the castle.', usable::special, 0);
				$_SESSION['key'] = true;
			}
		},
		
		'choices'	=> [
			['Open the iron door', 'cellar_death'],
			['Go back up', 'great_hall'],
		],
	],
	
	'wall_fall'	=> [
		'title'		=> 'You Fell',
		'text'		=> "The stone crumbles under your hand, and you fall into the brambles below. -1 Stamina. -1 Health",
		'onEnter'	=> function(){
			$player = $_SESSION['player'];
			$damage = $player->getArmor()->getStat() - 3; //Maximum 3 damage with zero defense
			if($damage > 0) $player->setHealth($player->getHealth() - $damage);
			else $player->setHealth($player->getHealth() - 1); //Minimum 1 damage point no matter what
			$player->setStamina($player->getStamina() - 1);
		},
		'choices'	=> [
			['Return to the gate', 'gate'],
		],
	],
	
	'cellar_death'	=> [
		'title'		=> 'A Troll!',
		'text'		=> "A troll towers over you, its head nearly reaching the ceiling. It stares down at you like you're it's next meal.",
		'choices'	=> [
			['Run away and close the door', 'troll_flee'],
			['Stand corageously and fight', 'troll_fight'],
		],
	],
	
	'troll_flee'	=> [
		'title'		=> 'Too Slow!',
		'text'		=> 'The troll grabs you by the leg and throws you against the wall. Now it stands between you and your way out. -1 Stamina. 4 damage.',
		'onEnter'	=> function(){
			$player = $_SESSION['player'];
			$damage = 4 - $player->getArmor()->getStat();
			if($damage > 0) $player->setHealth($player->getHealth() - $damage);
			$player->setStamina($player->getStamina() - 1);
		},
		'choices'	=> [
			['Look for another way out.', 'troll_escape'],
			['Grit your teeth and fight', 'troll_fight'],
		],
	],
	
	'troll_fight'	=> [
		'title'		=> 'Fight',
		'text'		=> 'You attack, but the troll strikes back. 70% chance to hit.',
		'onEnter'	=> function(){
			$_SESSION['fight'] = true; //Marks that there is currently a battle.
			
			if(!isset($_SESSION['troll'])) {
				$_SESSION['enemy'] = new Enemy('Troll', 5, 4, 70); 
				$_SESSION['troll'] = true;
			}
			
			$player = $_SESSION['player'];
			$troll = $_SESSION['enemy'];
			
			if($troll->getHealth() > 0){ //Troll attacks if it is not dead
				if($troll->attack()){ //Troll rolls for accuracy
					$damage = $troll->getAttack() - $player->getArmor()->getStat();
					$player->setHealth($player->getHealth() - $damage);
				}
			}
			if($player->getStamina() > 0){
				$troll->setHealth($troll->getHealth() - $player->getWeapon()->getStat());
				$player->setStamina($player->getStamina() - 1);
			}else $player->setStamina(2);
			
			if(null != $player->getSpecial() && $player->getSpecial()->getName() == 'Baby Cub')
				$troll->setHealth($troll->getHealth() - $player->getSpecial()->getStat());
			
		},
		'choices'	=> [
			['Keep fighting', 'troll_fight']
		],
	],
	
	'troll_escape'	=> [
		'title'		=> 'You Escape',
		'text'		=> 'You find a metal door behind you and quickly enter without a second thought. Behind you, the troll roars in frustration.',
		'choices'	=> [
			['Continue', 'maze_entrance'],
		],
	],
	
	'troll_win'		=> [
		'title'		=> 'The Troll Collapses',
		'text'		=> 'The troll falls with a loud thud. The entire castle shakes. Looking around, you find an old skeleton in a cell with a sapphire amulet. You also spot a strong steel door on the other end of the room. It\'s unlocked.',
		'choices'	=> [
			['Search the skeleton', 'skeleton'],
			['Return back to the great hall', 'great_hall'],
			['Open the steel door', 'maze_entrance'],
		],
	],
	
	'amulet_cub'	=> [
		'title'		=> 'Are you sure?',
		'text'		=> 'As it turns out, the cub doesn\'t like magic amulets. You can only have one or the other.',
		'choices'	=> [
			['Search the skeleton', 'skeleton_cub'],
			['Return back to the great hall', 'great_hall'],
			['Open the steel door', 'maze_entrance'],
		],
	],
	
	'skeleton'		=> [
		'title'		=> 'Doesn\'t Need These Anymore',
		'text'		=> 'As you search the skeleton, you find some gold coins, a potion, and a strange sapphire amulet. You put on the amulet. It feels magical, but you don\'t know what it does.',
		'onEnter'	=> function(){
			if(!isset($_SESSION['skeleton'])){
				$_SESSION['items'][] = new Item('Gold Coins', '5 gold coins. Not too useful now, but they feel good in your pocket.', usable::special, 0);
				$_SESSION['items'][] = new Item('Potion', 'A glowing red potion. Probably safe to drink.', usable::consumeable, 3);
				$_SESSION['player']->setSpecial(new Item('Sapphire Amulet', 'A beautiful blue amulet. It hums with magic, but you don\'t know what.', usable::special, 3));
				
				$_SESSION['skeleton'] = true;
			}
		},
		'choices'	=> [
			['Return back to the great hall', 'great_hall'],
			['Open the steel door', 'maze_entrance'],
		],
	],
	
	'skeleton_cub'		=> [
		'title'		=> 'Doesn\'t Need These Anymore',
		'text'		=> 'As you search the skeleton, you find some gold coins, a potion, and a strange sapphire amulet. You put on the amulet. It feels magical, but you don\'t know what it does. Your cub squeels sadly before walking out of the cellar and alone into the forest.',
		'onEnter'	=> function(){
			if(!isset($_SESSION['skeleton'])){
				$_SESSION['items'][] = new Item('Gold Coins', '5 gold coins. Not too useful now, but they feel good in your pocket.', usable::special, 0);
				$_SESSION['items'][] = new Item('Potion', 'A glowing red potion. Probably safe to drink.', usable::consumeable, 3);
				$_SESSION['player']->setSpecial(new Item('Sapphire Amulet', 'A beautiful blue amulet. It hums with magic, but you don\'t know what.', usable::special, 3));
				
				$_SESSION['skeleton'] = true;
			}
		},
		'choices'	=> [
			['Return back to the great hall', 'great_hall'],
			['Open the steel door', 'maze_entrance'],
		],
	],
	
	'maze_entrance'		=> [
		'title'		=> 'Maze entrance',
		'text'		=> 'The door closes behind you. When you turn around, it\'s just a blank wall. A strange presence exists here. Continuing forward, there\'s four paths to take. The dark magic prevents you from resting.',
		'onEnter'	=> function(){
			$_SESSION['rest'] = false;
		},
		'choices'	=> [
			['North', 'maze'],
			['East', 'maze'],
			['South', 'maze'],
			['West', 'maze'],
		],
	],
	
	'maze'		=> [
		'title'		=> 'Dark Maze',
		'text'		=> 'That paths themselves seem to be changing. You lose sense of direction and your skull pounds painfully. -1 Sanity.',
		'onEnter'	=> function(){
			if(!isset($_SESSION['maze_solve'])) $_SESSION['maze_solve'] = false;
			
			$_SESSION['player']->setSanity($_SESSION['player']->getSanity() - 1);
			if($_SESSION['player']->getSanity() <= 0 && null != $_SESSION['player']->getSpecial() && $_SESSION['player']->getSpecial()->getName() == 'Sapphire Amulet') $_SESSION['player']->setSanity(1);
			
			if(rand(1, 3) == rand(1,2)) $_SESSION['maze_solve'] = true; //It's a 1 in 6 chance. Essentially, the correct path is constantly changing.
		},
		'choices'	=> [
			['North', 'maze'],
			['East', 'maze'],
			['South', 'maze'],
			['West', 'maze'],
		],
	],
	
	'maze_solve'		=> [
		'title'		=> 'Ritual Chamber',
		'text'		=> 'There\'s a massive chamber lit by candles in front of you. A group of cultists is gathered around an altar and chanting something in an archaic langauge.',
		
		'choices'	=> [
			['Watch quietly', 'ritual_complete'],
			['Announce yourself boldly', 'cultists'],
			['Disguise as a cultist', 'cultist_disguise'],
		],
	],
	
	'cultist_disguise'			=> [
		'title'		=> 'Ritual Chamber',
		'text'		=> 'You kill one cultist in the shadows and put on the disguise. Soon, you find yourself in the front of the altar, the cultist leader standing over it with his hands outstretched.',
		
		'choices'	=> [
			['Strike the cultist leader', 'cultist_sneak_attack'],
			['Wait for the ritual to end', 'ritual_complete'],
			['Join in the ritual', 'ritual_death'],
		],
	],
	
	'ritual_death'			=> [
		'title'		=> 'You Died',
		'text'		=> 'As you begin mumbling the words to the chant, a voice enters your head, and suddenly your own body won\'t obey your commands. "Your souls feed mine. Your bodies create mine. And my will breaks yours."',
		
		'choices'	=> [
			['Restart', 'start'],
		],
	],
	
	'cultist_sneak_attack'			=> [
		'title'		=> 'Ritual Chamber',
		'text'		=> 'The cultist leader falls over dead on the altar. The other cultists stare at you in shock. One by one, they fall over dead and a voice echoes in the chamber. "You dare interrupt my rebirth? You will witness true horror!"',
		
		'choices'	=> [
			['Run away', 'demon_flee'],
			['Try to stop the ritual', 'ritual_stop'],
		],
	],
	
	'ritual_stop'			=> [
		'title'		=> 'Ritual Chamber',
		'text'		=> 'You try everything. You slash your sword, search the cultist leader, and destroy the altar, but it\'s no good. The demon stands over you with fury and crushes your head in one of his six hands.',
		
		'choices'	=> [
			['Restart', 'start'],
		],
	],
	
	'ritual_fail'			=> [
		'title'		=> 'Ritual chamber',
		'text'		=> 'You try everything. You slash your sword, search the cultist leader, and destroy the altar, but it\'s no good. But just as the demon\'s body forms, you remember the amulet. In a desperate attempt, you break the amulet over the altar. The magic released from the amulet stops the ritual and brings peace to the chamber. A distant voice echoes, "This will not be the last that you see of me."',
		'onEnter'	=> function(){
			$_SESSION['player']->setSpecial(null);
			$_SESSION['items'][] = new Item('Broken Amulet', 'The mysterious magic is now faded. It\'s useless.', usable::special, 0);
		},
		'choices'	=> [
			['Restart', 'start'],
		],
	],
	
	'cultists'			=> [
		'title'		=> 'Cultists',
		'text'		=> '"You dare come here and interrupt this ritual! You will pay!"',
		
		'choices'	=> [
			['Fight', 'cultist_fight'],
		],
	],
	
	'cultist_fight'			=> [
		'title'		=> 'Cultists',
		'text'		=> 'They charge at you like an uncoordinated gang of thugs. But they attack using magic you\'ve never seen before.',
		'onEnter'	=> function(){
			$_SESSION['fight'] = true; //Marks that there is currently a battle.
			
			if(!isset($_SESSION['cultists'])) {
				$_SESSION['enemy'] = new Enemy('Cultists', 14, 4, 80); 
				$_SESSION['cultists'] = true;
			}
			
			$player = $_SESSION['player'];
			$cultist = $_SESSION['enemy'];
			
			if($cultist->getHealth() > 0){ //attacks if it is not dead
				if($cultist->attack()){ //rolls for accuracy
					$damage = $cultist->getAttack();
					if($player->getHealth() > $player->getSanity()){ //Physical attacks if your health > sanity.
						$damage -= $player->getArmor()->getStat();
						$player->setHealth($player->getHealth() - $damage);
					}else{
						if(null != $player->getSpecial() && $player->getSpecial()->getName() == 'Sapphire Amulet') $damage = 1; //Amulet protects against magic attacks.
						$player->setSanity($player->getSanity() - $damage);
					}
				}
			}
			
			if($player->getStamina() > 0){
				$cultist->setHealth($cultist->getHealth() - $player->getWeapon()->getStat());
				$player->setStamina($player->getStamina() - 1);
			}else $player->setStamina(2);
			
			if(null != $player->getSpecial() && $player->getSpecial()->getName() == 'Baby Cub')
				$troll->setHealth($troll->getHealth() - $player->getSpecial()->getStat());

			
			if($cultist->getHealth() <= 5) $cultist->setHealth(0); //Battle ends when cultists get to <= 5 health.
		},
		
		'choices'	=> [
			['Fight', 'cultist_fight'],
		],
	],
	
	'cultists_win'			=> [
		'title'		=> 'Ritual Chamber',
		'text'		=> 'A sudden explosion erupts from the altar. The last remaining cultists fall over dead and a demon rises from the altar. He has hellish red skin and six arms that could easily crush your skull.',
		
		'choices'	=> [
			['Raise your sword and fight', 'demon_mercy'],
			['Drop your sword and give up', 'demon_disappoint'],
			['Bow your head and offer your meager sword', 'demon_join'],
		],
	],
	
	'demon_mercy'			=> [
		'title'		=> 'Ritual Chamber',
		'text'		=> 'The demon smiles. "You have a brave soul. Now put down your sword and submit yourself to me."',
		
		'choices'	=> [
			['Thrust the sword into the demon\'s heart.', 'demon_death'],
			['Do as he says and offer your soul.', 'demon_join'],
		],
	],
	
	'demon_death'			=> [
		'title'		=> 'You Died',
		'text'		=> 'Your sword, rather than stabbing the demon, pierces your own heart.',
		'onEnter'	=> function(){
			$_SESSION['player']->setHealth(0);
			$_SESSION['player']->setStamina(0);
			$_SESSION['player']->setSanity(0);
		},
		'choices'	=> [
			['Restart', 'start'],
		],
	],
	
	'demon_disappoint'			=> [
		'title'		=> 'Ritual Chamber',
		'text'		=> '"You fought with such courage against my cultists, yet now you decide to run away? Such cowards don\'t deserve the life they\'re given."',
		
		'choices'	=> [
			['Restart', 'start'],
		],
	],
	
	'demon_join'			=> [
		'title'		=> 'Ritual Chamber',
		'text'		=> '"A wise choice. You shall be my thrall. You shall witness the rise of my power.',
		
		'choices'	=> [
			['Restart', 'start'],
		],
	],
	
	'ritual_complete'		=> [
		'title'		=> 'Ritual Chamber',
		'text'		=> 'An explosion, followed by demonic laughter fills the room. All the cultists fall dead as a demon twice your size with six arms and six swords rises from the altar. Though you\'re hidden, his eyes immediately find yours.',
		
		'choices'	=> [
			['Fight', 'demon_fight_1'],
			['Flee', 'demon_flee'],
			['Freeze', 'demon_freeze'],
		],
	],
	
	'demon_fight_1'		=> [
		'title'		=> 'Demon!',
		'text'		=> 'He hardly seems to be taking you seriously',
		'onEnter'	=> function(){
			$_SESSION['fight'] = true; //Marks that there is currently a battle.
			
			if(!isset($_SESSION['demon'])){
				$_SESSION['enemy'] = new Enemy("Demon", 30, 1, 100);
				$_SESSION['demon'] = true;
			}			
			
			$player = $_SESSION['player'];
			$demon = $_SESSION['enemy'];
			
			if($demon->getHealth() > 0){ //Attacks if it is not dead
				if($demon->attack()){ //Rolls for accuracy
					$player->setHealth($player->getHealth() - 1);//Always one damage
				}
			}
			
			if($player->getStamina() > 0){
				$demon->setHealth($demon->getHealth() - $player->getWeapon()->getStat());
				$player->setStamina($player->getStamina() - 1);
			}else $player->setStamina(2);
			
			if(null != $player->getSpecial() && $player->getSpecial()->getName() == 'Baby Cub')
				$troll->setHealth($troll->getHealth() - $player->getSpecial()->getStat());
		},
		'choices'	=> [
			['Fight', 'demon_fight_1'],
		],
	],
	
	'demon_flee'		=> [
		'title'		=> 'Ritual Chamber',
		'text'		=> '"Prey is always much more fun to catch when they run. Try and see how far you can get before I catch you."',
		
		'choices'	=> [
			['Restart', 'start'],
		],
	],
	
	'demon_freeze'		=> [
		'title'		=> 'Ritual Chamber',
		'text'		=> '"So scared you can\'t even move? Mortals are so boring." You don\'t remember what happens after that.',
		
		'choices'	=> [
			['Restart', 'start'],
		],
	],
	
	'armor_death'	=> [
		'title'		=> 'Armor Stand',
		'text'		=> "The armor was only waiting for someone to try to sneak past. Its sword swings.",
		'onEnter'	=> function(){
			$_SESSION['fight'] = true; //Marks that there is currently a battle.
			
			if(!isset($_SESSION['armor'])){
				$_SESSION['enemy'] = new Enemy("Armor", 10, 5, 80);
				$_SESSION['armor'] = true;
			}			
			
			$player = $_SESSION['player'];
			$armor = $_SESSION['enemy'];
			
			if($armor->getHealth() > 0){ //Attacks if it is not dead
				if($armor->attack()){ //Rolls for accuracy
					$player->setHealth($player->getHealth() - 1);//Always one damage
				}
			}
			
			if($player->getStamina() > 0){
				$armor->setHealth($armor->getHealth() - $player->getWeapon()->getStat());
				$player->setStamina($player->getStamina() - 1);
			}else $player->setStamina(2);
			
			if(null != $player->getSpecial() && $player->getSpecial()->getName() == 'Baby Cub')
				$troll->setHealth($troll->getHealth() - $player->getSpecial()->getStat());
		},
		'choices'	=> [
			['Fight', 'armor_death'],
		],
	],
	
	'armor_win'		=> [
		'title'		=> 'Empty Armor Stand',
		'text'		=> 'The armor stand falls over lifeless. There wasn\'t anybody inside. You take the armor for yourself.',
		'onEnter'	=> function(){
			$_SESSION['player']->setArmor(new Item('Silver Armor', 'Polished armor from a magic armor stand. +5 Defense.', usable::armor, 5));
		},
		
		'choices' => [
			['Continue', 'chest_room']
		],
	],
	
	'treasure'	=> [
		'title'		=> 'Treasure!',
		'text'		=> "Inside the chest you find more gold than you know you can carry. But you frown. This wasn\'t the treasure you expected to find. The story must have been fake.",
		'onEnter'	=> function(){
			for($i=0; $i<10; $i++){
				$_SESSION['items'][] = new Item('Gold Pile', 'A pile of 50 gold coins. A single coin is enough to pay for a month of expenses.', usable::special, 50);
			}
		},
		'choices'	=> [
			['Restart', 'start'],
		],
	],
	
	'treasure_secret'	=> [
		'title'		=> 'Treasure!',
		'text'		=> "Before you open the chest, you stop. You pull out the rusty key and enter it into the lock. It breaks and the chest opens in front of you. Inside is exactly what you were looking for. The Dagger of Agarthus. It's power now rests in your hands and you smile.",
		'onEnter'	=> function(){
			foreach($_SESSION['items'] as $key => $item){
				if($item->getName() == 'Rusty Key'){
					unset($_SESSION['items'][$key]);
				}
			}
			
			$_SESSION['player']->setWeapon(new Item('Dagger of Agarthus', 'A legendary dagger with unmatched power. Nobody stands a chance against you. +10 Attack', usable::weapon, 10));
		},
		'choices'	=> [
			['Restart', 'start'],
		],
	],
	
	'trail'	=> [
		'title'		=> 'Trail',
		'text'		=> "The trail narrows and twists through ferns and fallen logs. Something large is blocking the path: a hulking, moss-covered creature, hunched over and breathing heavily. It has a thorn the size of a spear stuck in its foot, and it’s growling more from pain than anger.",
		'choices'	=> [
			['Offer it food or help with the thorn', 'trail_friend'],
			['Attack it before it attacks you', 'trail_death'],
			['Back away and run', 'trail_run'],
		],
	],
	
	'trail_friend'	=> [
		'title'		=> 'A New Friend?',
		'text'		=> "You pull out the thorn, and the creature lets out a long, relieved rumble. It nods toward the castle and leads you through the trees to the gate. Before it leaves you, it enchants your sword.",
		'onEnter'	=> function(){
			$_SESSION['player']->setWeapon(new Item('Enchanted Sword', 'This new blade is coated with magical thorns. +4 Attack', usable::weapon, 4));
		},
		'choices'	=> [
			['Continue to the castle', 'gate'],
		],
	],
	
	'trail_run'	=> [
		'title'		=> 'You Run Away',
		'text'		=> "You bolt through the undergrowth, branches whipping at you, and burst out onto the main road. You can still hear the creature crashing somewhere behind you, but it doesn’t follow.",
		'choices'	=> [
			['Continue to the castle', 'gate'],
			['Go home', 'home'],
		],
	],
	
	'trail_death'	=> [
		'title'		=> 'Wild Creature',
		'text'		=> "You charge. It's bigger and stronger than it seemed, but a wounded creature is a vulnerable one.",
		'onEnter'	=> function(){
			$_SESSION['fight'] = true; //Marks that there is currently a battle.
			
			if(!isset($_SESSION['creature'])){
				$_SESSION['enemy'] = new Enemy("Creature", 5, 3, 60);
				$_SESSION['creature'] = true;
			}			
			
			$player = $_SESSION['player'];
			$creature = $_SESSION['enemy'];
			
			if($creature->getHealth() > 0){ //Attacks if it is not dead
				if($creature->attack()){ //Rolls for accuracy
					$player->setHealth($player->getHealth() - 1);//Always one damage
				}
			}
			
			if($player->getStamina() > 0){
				$creature->setHealth($creature->getHealth() - $player->getWeapon()->getStat());
				$player->setStamina($player->getStamina() - 1);
			}else $player->setStamina(2);
		},
		'choices'	=> [
			['Fight', 'trail_death'],
		],
	],
	
	'home'	=> [
		'title'		=> 'Home',
		'text'		=> "You go home and eat a warm bowl of soup. Apparently, the treasure in the castle isn't worth dying.",
		'choices'	=> [
			['Restart', 'start'],
		],
	],
	
	
	'creature_win'	=> [
		'title'		=> 'Creature Nest',
		'text'		=> "The creature wasn't alone. You find a small cub. It tilts its head to you curiously and squeels.",
		'choices'	=> [
			['Continue to the castle', 'gate'],
			['Take the cub as your own', 'cub'],
		],
	],	
	
	'cub'	=> [
		'title'		=> 'Creature Nest',
		'text'		=> "The cub is ignorant that you killed its mother and joins your side. Although small, it could likely help you fight in battle.",
		'onEnter'	=> function(){
			$_SESSION['player']->setSpecial(new Item('Baby Cub', 'A cub with adorable eyes. It follows behind you and occasionally asks you for snacks.', usable::special, 2));
		},
		'choices'	=> [
			['Continue to the castle', 'gate'],
		],
	],	
];