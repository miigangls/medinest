<?php

/*=============================================
Helpers para las respuestas JSON de la API
=============================================*/

function json_response($data, $code = 200){

	http_response_code($code);
	header('Content-Type: application/json; charset=utf-8');
	echo json_encode($data, JSON_UNESCAPED_UNICODE);
	exit;

}

function json_body(){

	$raw = file_get_contents('php://input');
	$data = json_decode($raw, true);

	return is_array($data) ? $data : array();

}

function required_fields($data, $fields){

	foreach($fields as $field){

		if(!isset($data[$field]) || $data[$field] === '' || $data[$field] === null){
			json_response(array('error' => 'El campo '.$field.' es obligatorio'), 422);
		}

	}

}

function valid_date($value){

	$date = DateTime::createFromFormat('Y-m-d', $value);

	return $date && $date->format('Y-m-d') === $value;

}
