<?php include_once "ManagerInterface.php";//inclure le programme ManagerInterface.php
include_once "dessert.php";//inclure le programme dessert.php

class DessertDAO implements ManagerInterface{//nom de la classe | respecter ce qu'il y a dans ManagerInterface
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
     public function select(int $id):Dessert {//recuper id 
            try {
            $sql="SELECT * FROM desserts where id = ".$id;//selectionner la dessert corespondant a l'id
           // echo $sql;
            $statement=$this->connection->query($sql,PDO::FETCH_ASSOC);//transformer le sql récuperer en tab php
            $row=$statement->fetch();//ce met sur la first case du tab
         
            $mondessert=new Dessert($row['designation'], $row['prix'],$row['id']);//crée un objet php de type dessert
        return $mondessert;
        } catch (PDOException $e){//récupere s'il y a erreur
            echo'select échoué:'.$e->getMessage();//afficher si ça a échoué
        }
    }
  public function selectN(string $designation):Dessert {
             try {             
             $sql="SELECT * FROM desserts where designation = '".$designation."' limit 1";
             echo $sql;
             $statement=$this->connection->query($sql,PDO::FETCH_ASSOC);
             $row=$statement->fetch();
             var_dump($row);
             $mondessert=new Dessert($row["designation"], $row["prix"],$row["id"]);
             return $mondessert;
         }catch (PDOException $e){//récupere s'il y a erreur
             echo'select échoué:'.$e->getMessage();//afficher si ça a échoué 
         }
     }
    public function insert($obj):bool{
        $result=false;
        try{//essayer
            $designation=$obj->getDesignation();
            $prix=$obj->getPrix();
            $sql="INSERT INTO dessert(designation, prix) VALUES ('$designation', '$prix')";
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
            $sql="UPDATE dessert SET designation = '$nom' WHERE id = '$id'";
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
            $sql="SELECT * FROM dessert";
            $statement=$this->connection->query($sql);
            $personnes = $statement->fetchAll(PDO::FETCH_CLASS, "dessert");
        }catch (PDOException $e){
            echo'select all échoué:'.$e->getMessage();
        }
        return $personnes; }
    }
echo "Début du programme";
$mondessert=new Dessert("Activia",2);//nouvelle dessert

$dessertdao=new DessertDAO();
$dessertdao->setConnection();
$dessertdao->insert($mondessert);//inserer la nouvelle dessert
var_dump($dessertdao);

$b=$dessertdao->select(20);//selectionne la dessert selon l'id
var_dump($b);

$mondessert=$dessertdao->selectN("fanta citron");//selectionner une dessert en trant sa designation
//var_dump($mondessert);
//$mondessert->setDesignation("riri");
//var_dump($mondessert);
// $dessertdao->update($mondessert);
?>