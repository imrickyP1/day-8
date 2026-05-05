<?php

class PatientModel
{
    private $db;

	public function __construct()
	{
		$this->db = new Database;
	}

	public function upsertPatient($jsonData)
	{
		$this->db->query('CALL UpsertPatient(:jsonData)');
		$this->db->bind(':jsonData', $jsonData);  

		return $this->db->execute() ? true : false;
	}


	public function upsertMedicalHistory($jsonData)
	{
		$this->db->query('CALL UpsertMedicalHistory(:jsonData)');
		$this->db->bind(':jsonData', $jsonData);  

		return $this->db->execute() ? true : false;
	}


	public function upsertConsultation($jsonData)
	{
		$this->db->query('CALL UpsertConsultation(:jsonData)');
		$this->db->bind(':jsonData', $jsonData);  

		return $this->db->execute() ? true : false;
	}


	public function upsertTreatment($jsonData)
	{
		$this->db->query('CALL UpsertTreatment(:jsonData)');
		$this->db->bind(':jsonData', $jsonData);  

		return $this->db->execute() ? true : false;
	}


	public function upsertImmunization($jsonData)
	{
		$this->db->query('CALL UpsertImmunization(:jsonData)');
		$this->db->bind(':jsonData', $jsonData);  

		return $this->db->execute() ? true : false;
	}


	public function upsertPrenatal($jsonData)
	{
		$this->db->query('CALL UpsertPrenatal(:jsonData)');
		$this->db->bind(':jsonData', $jsonData);  

		return $this->db->execute() ? true : false;
	}

	public function getTreatmentsByConsultation($consultation_id)
	{
		$this->db->query('CALL GetTreatmentsByConsultation(:consultation_id)');
		$this->db->bind(':consultation_id', $consultation_id);  

		return $this->db->resultSet();
	}

	public function searchMedicalHistories($patient_id, $p_search, $from_date, $to_date)
	{
		$this->db->query('CALL SearchMedicalHistories(:patient_id, :p_search, :from_date, :to_date)');
		$this->db->bind(':patient_id', $patient_id);  
		$this->db->bind(':p_search', $p_search);  
		$this->db->bind(':from_date', $from_date);  
		$this->db->bind(':to_date', $to_date);  

		return $this->db->resultSet();
	}

	public function searchConsultations($patient_id, $p_search, $from_date, $to_date)
	{
		$this->db->query('CALL searchConsultations(:patient_id, :p_search, :from_date, :to_date)');
		$this->db->bind(':patient_id', $patient_id);  
		$this->db->bind(':p_search', $p_search);  
		$this->db->bind(':from_date', $from_date);  
		$this->db->bind(':to_date', $to_date);  

		return $this->db->resultSet();
	}

	public function searchImmunizations($patient_id, $p_search, $from_date, $to_date)
	{
		$this->db->query('CALL SearchImmunizations(:patient_id, :p_search, :from_date, :to_date)');
		$this->db->bind(':patient_id', $patient_id);  
		$this->db->bind(':p_search', $p_search);  
		$this->db->bind(':from_date', $from_date);  
		$this->db->bind(':to_date', $to_date);  

		return $this->db->resultSet();
	}

	public function searchPrenatals($patient_id, $p_search, $from_date, $to_date)
	{
		$this->db->query('CALL SearchPrenatals(:patient_id, :p_search, :from_date, :to_date)');
		$this->db->bind(':patient_id', $patient_id);  
		$this->db->bind(':p_search', $p_search);  
		$this->db->bind(':from_date', $from_date);  
		$this->db->bind(':to_date', $to_date);  

		return $this->db->resultSet();
	}
}