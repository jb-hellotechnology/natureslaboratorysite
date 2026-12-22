<?php

// Options for the "who did this" dropdowns: every enabled Perch user, by first name.
// Surnames are added only where two users share a first name.
// $current is the value already saved on the record. It is kept as an option even
// if that person is no longer a user, so saving the form does not blank it.
function natlab_user_options($current='')
{
	static $names = null;

	if($names===null){
		$PerchUsers = new PerchUsers();
		$users = $PerchUsers->all();
		$people = array();
		foreach($users ? $users : array() as $User){
			if(!$User->userEnabled()) continue;
			$people[] = array(trim($User->userGivenName()), trim($User->userFamilyName()));
		}
		$counts = array_count_values(array_column($people, 0));
		$names = array();
		foreach($people as $person){
			$name = $counts[$person[0]]>1 ? trim($person[0].' '.$person[1]) : $person[0];
			if($name!=='') $names[] = $name;
		}
		$names = array_unique($names);
		natcasesort($names);
	}

	$options = array(array('label'=>'Please Select', 'value'=>''));
	foreach($names as $name){
		$options[] = array('label'=>$name, 'value'=>$name);
	}
	if((string)$current!=='' && !in_array($current, $names)){
		$options[] = array('label'=>$current, 'value'=>$current);
	}

	return $options;
}
