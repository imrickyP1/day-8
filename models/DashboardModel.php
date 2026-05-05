<?php

class DashboardModel
{
    private $db;

	public function __construct()
	{
		$this->db = new Database;
	}

	public function getDashboardMetrics()
	{
		$this->db->query('CALL GetDashboardMetrics()');

		$this->db->execute();

		$results = $this->db->fetchMultipleResultSet();

		return (!empty($results)) ? $results : false;
	}
}