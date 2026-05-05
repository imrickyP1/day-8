<?php

class HealthModel
{
    private $db;

	public function __construct()
	{
		$this->db = new Database;
	}

	public function upsertProviders($jsonData)
	{
		$this->db->query('CALL UpsertUser(:jsonData)');
		$this->db->bind(':jsonData', $jsonData);  

		return $this->db->execute() ? true : false;
	}
}