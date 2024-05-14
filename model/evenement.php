<?php
class evenement {
    private $id;
    private $nom;
    private $pays;
    private $date;
    private $nbrs;
    private $description;

    public function __construct($id=null, $nom, $pays, $nbrs, $description) {
        $this->id = $id;
        $this->nom = $nom;
        $this->pays = $pays;
        $this->nbrs = $nbrs;
        $this->description = $description;
    }

    //les getters 
    function getid(){
        return $this->id;
    } 
    function getnom(){
        return $this->nom;
    } 
    function getpays(){
        return $this->pays;
    } 
    function getdate(){
        return $this->date;
    }
    function getnbrs(){
        return $this->nbrs;
    } 
    function getdes(){
        return $this->description;
    } 

    // Les Setters
    function setid($id){
        $this->id= $id;
    }
    function setnom($nom){
        $this->nom= $nom;
    }
    function settlf($pays){
        $this->pays= $pays;
    }
    function setdate($date){
        $this->date= $date;
    }
    function setnbrs($nbrs){
        $this->nbrs= $nbrs;
    }
	function setdescription($description){
        $this->description= $description;
    }

}
?>