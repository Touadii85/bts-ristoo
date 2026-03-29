<?php
interface ManagerInterface{//
	function setConnection();//
	function select(int $id);//
	function selectN(string $designation);//
	function insert($obj);//
	function update($obj);//
	function delete($obj);//
	function findALL():array;//
}?>