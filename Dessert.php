<?php

class Dessert{//nom de la class en php
	private string $designation;//atrribut de la variable privée en php
	private float $prix;//atrribut de la variable privée en php
	private int $id;//atrribut de la variable privée en php

	public function __construct($designation, $prix, $id=0){//constructeur en php
		$this->designation=$designation;
		$this->id=$id;
		$this->prix=$prix;
	}

	public function getDesigation():string{//accesseur en php
		return $this->designation;//variable acceder
	}
	public function setDesignation(string $designationM){//modificateur en php
		$this->designation=$designationM;//variable modifier
	}

	public function getId():int{//accesseur en php
		return $this->id; //variable acceder
	}
	public function setId(int $idM){//modificateur en php
		$this->id=$idM;//variable modifier
	}

	public function getPrix():float{//accesseur en php
		return $this->prix;//variable acceder
	}
	public function setPrix(float $prixM){//modificateur en php
		$this->prix=$prixM;//variable modifier
	}

	public function __toString(){//toString en php
		return "id=".$this->id." "."designation=".$this->designation." "."prix".$this->prix;
	}
}?>