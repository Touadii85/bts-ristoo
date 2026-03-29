<?php include_once "ManagerInterface.php";//inclure le programme ManagerInterface.php
include_once "Boisson.php";//inclure le programme Boisson.php

class BoissonDAO implements ManagerInterface{//nom de la classe | respecter ce qu'il y a dans ManagerInterface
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
  	 public function select(int $id):Boisson {//recuper id 
	        try {
            $sql="SELECT * FROM boisson where id = ".$id;//selectionner la boisson corespondant a l'id
           // echo $sql;
            $statement=$this->connection->query($sql,PDO::FETCH_ASSOC);//transformer le sql récuperer en tab php
            $row=$statement->fetch();//ce met sur la first case du tab
         
            $maBoisson=new Boisson($row['designation'], $row['prix'],$row['id']);//crée un objet php de type boisson
        return $maBoisson;
        } catch (PDOException $e){//récupere s'il y a erreur
            echo'select échoué:'.$e->getMessage();//afficher si ça a échoué
        }
    }
  public function selectN(string $designation):Boisson {
             try {             
             $sql="SELECT * FROM boisson where designation = '".$designation."' limit 1";
             echo $sql;
             $statement=$this->connection->query($sql,PDO::FETCH_ASSOC);
             $row=$statement->fetch();
             var_dump($row);
             $maBoisson=new Boisson($row["designation"], $row["prix"],$row["id"]);
             return $maBoisson;
         }catch (PDOException $e){//récupere s'il y a erreur
             echo'select échoué:'.$e->getMessage();//afficher si ça a échoué 
         }
     }
	public function insert($obj):bool{
		$result=false;
		try{//essayer
			$designation=$obj->getDesignation();
			$prix=$obj->getPrix();
			$sql="INSERT INTO boisson(designation, prix) VALUES ('$designation', '$prix')";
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
            $sql="UPDATE boisson SET designation = '$nom' WHERE id = '$id'";
            echo $sql;//afficher sql
            $nbLignes=$this->connection->exec($sql);
            if($nbLignes==1)
              $result=true;
        }catch (PDOException $e){
           echo'update échoué:'.$e->getMessage(); 
        }
        return $result;
    }
    public function delete($obj): bool{
    }
  	public function findAll():array{
  		$personnes = array();
  		try{
  			$sql="SELECT * FROM boisson";
  			$statement=$this->connection->query($sql);
  			$personnes = $statement->fetchAll(PDO::FETCH_CLASS, "Boisson");
  		}catch (PDOException $e){
  			echo'select all échoué:'.$e->getMessage();
  		}
  		return $personnes; }
	}
echo "Début du programme";
$maBoisson=new Boisson("Pepsi", 5);//nouvelle boisson

$boissondao=new BoissonDAO();
$boissondao->setConnection();
$boissondao->insert($maBoisson);//inserer la nouvelle boisson
var_dump($boissondao);

$b=$boissondao->select(18);//selectionne la boisson selon l'id
var_dump($b);

$maBoisson=$boissondao->selectN("fanta orange");//selectionner une boisson en trant sa designation
//var_dump($maBoisson);
//$maBoisson->setDesignation("riri");
//var_dump($maBoisson);
// $boissondao->update($maBoisson);
?>