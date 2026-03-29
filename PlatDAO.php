<?php include_once "ManagerInterface.php";//inclure le programme MannagerInterface.php
include_once "Plat.php";//inclure le programme Boisson.php

class PlatDAO implements ManagerInterface{//nom de la classe | respecter ce qu'il y a dans ManagerInterface
	private PDO $connection;//atrribut privée de la variable

	public function setConnection(){
		$dsn='mysql:dbname=ristoo;host=127.0.0.1';
        $user='root';
        $password='';
    try{//essayer
    	$dbh=new PDO($dsn,$user,$password);
    	$this->connection=$dbh;
    }catch(PDOException $e){//récupere l'erreur
    	echo'Connexion échouée:'.$e->getMessage();//afficher si la connexion échoue
    	}	
	}
	 public function select(int $id):Plat {//recuper id 
	        try {
            $sql="SELECT * FROM Plats where id = '$id'";//selectionner la Plat corespondant a l'id
            $statement=$this->connection->query($sql,PDO::FETCH_ASSOC);//transformer le sql récuperer en tab php
            $row=$statement->fetch();//ce met sur la first case du tab
            $monPlat = new Plat($row['nom_Plats'], $row['prix'],$row['id']);//crée un objet php de type Plat
        return $monPlat;
        } catch (PDOException $e){//récupere s'il y a erreur
            echo'select échoué:'.$e->getMessage();//afficher si ça a échoué
        }
    }
    public function selectN(string $designation):Plat {
             try {             
             $sql="SELECT * FROM Plats where nom_Plats = '".$designation."' limit 1";
             echo $sql;
             $statement=$this->connection->query($sql,PDO::FETCH_ASSOC) ;
             $row  = $statement -> fetch();
             $monPlat = new Plat($row['designation_Plats'], $row['prix'],$row['id']);
         return $monPlat;
         } catch (PDOException $e){//récupere s'il y a erreur
             echo'select échoué:'.$e->getMessage();//afficher si ça a échoué 
         }
     }
	public function insert($obj):bool{
		$result=false;
		try{//essayer
			$designation=$obj->getDesignation();
			$prix=$obj->getPrix();
			$sql="INSERT INTO Plats (designation_Plats, prix) VALUES ('$designation', '$prix')";
			echo $sql;//afficher
			$nbLignes=$this->connection->exec($sql);
			if($nbLignes==1)
              $result=true;
		}catch(PDOException $e){//récupere s'il y a erreur
    		echo'insert échouée:'.$e->getMessage();//afficher si la connexion échoue
    	}
    	return $result;//retourne la variable result
	}
	public function update($obj): bool{
        $result=false;
        try {//essayer
            $id=$obj->getId();        
            $designation=$obj->getDesignation();
          $sql="UPDATE Plats SET designation_Plats = '$nom' WHERE id = '$id'";
            echo $sql;//afficher sql
            $nbLignes=$this->connection->exec($sql) ;
            if($nbLignes==1)
              $result=true;
        }catch (PDOException $e) {
           echo'update échoué:'.$e->getMessage(); 
        }
        return $result;
    }
    public function delete($obj): bool{
    }
  	public function findAll():array{
  		$personnes = array();
  		try{
  			$sql="SELECT * FROM Plat";
  			$statement=$this->connection->query($sql);
  			$personnes = $statement->fetchAll(PDO::FETCH_CLASS, "Plat");
  		}catch (PDOException $e){
  			echo'select all échoué:'.$e->getMessage();
  		}
  		return $personnes; }
	}
echo "Début du programme";/*
$monPlat=new Plat("Pepsi", 5);   
$monPlat->getDesignation();
$monPlat->getPrix();
$Platdao=new PlatDAO();
$Platdao->setConnection();
$Platdao->insert($monPlat);
var_dump($Platdao);
$b=$Platdao->select(9);
var_dump($b);
$monPlat=$Platdao->selectN("Pepsi");
var_dump($monPlat);
$monPlat->setDesignation("riri");
var_dump($monPlat);
$Platdao->update($monPlat);*/
?>