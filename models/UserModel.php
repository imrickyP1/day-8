<?php

class UserModel
{
    private $db;

	public function __construct()
	{
		$this->db = new Database;
	}

    // Find user by username
	public function findUserByUsername($username)
	{
		$this->db->query('CALL FindUserByUsername(:username)');
		$this->db->bind(':username', $username);

		$row = $this->db->single();
		return ($this->db->rowCount() > 0) ? $row : false;
	}

	public function findUserByID($uuid)
	{
		$this->db->query('CALL FindUserByID(:uuid)');
		$this->db->bind(':uuid', $uuid);

		$row = $this->db->single();
		return ($this->db->rowCount() > 0) ? $row : false;
	}

    // Fetch user session token
	public function fetchUserSessionToken($userId)
	{
		$this->db->query('CALL FetchUserSessionToken(:userId)');
		$this->db->bind(':userId', $userId);

		$row = $this->db->single();
		return ($this->db->rowCount() > 0) ? $row : false;
	}

    // Update user session token
	public function updateUserSessionToken($userId, $sessionToken)
	{
		$this->db->query('CALL UpdateUserSessionToken(:userId, :sessionToken)');
		$this->db->bind(':userId', $userId);
		$this->db->bind(':sessionToken', $sessionToken);

		return $this->db->execute() ? true : false;
	}
}