<?php

class BaseModel
{
    private $db;

	public function __construct()
	{
		$this->db = new Database;
	}

    public function searchTable($procedureName, $query, $limit, $offset)
	{
		$this->db->query("CALL {$procedureName}(:query, :limit, :offset)");
		$this->db->bind(':query', $query);
		$this->db->bind(':limit', $limit);
		$this->db->bind(':offset', $offset);

		$row = $this->db->resultSet();
		return ($this->db->rowCount() > 0) ? $row : false;
	}

	// Delete data by id
	public function deleteDataById($tablename, $userId)
	{
		$this->db->query('CALL DeleteDataById(:tablename, :userId)');
		$this->db->bind(':tablename', $tablename);  
		$this->db->bind(':userId', $userId);  

		// Execute the statement
		$this->db->execute();

		// Check if any rows were affected
		return $this->db->rowCount() > 0;
	}
}