<?php
class sponsor{
    private int $id;
    private string $nom;
    private string $descrp;
    private ?string $img;
    private string $type;
    
    public function __construct(int $id, string $nom, string $img,string $descrp, string $type)
    {
        $this->id = $id;
        $this->nom = $nom;
        $this->img = $img;
        $this->descrp =$descrp;
        $this->type = $type;
        
    }

    public  function getid(): int 
    {
        return $this->id;
    }

    public function getnom(): string
    {
        return $this->nom;
    }

    public function getimg(): string
    {
        return $this->img;
    }

    public function getdescrp(): string
    {
        return $this->descrp;
    }
    
   
    public function gettype(): string  
    {
        return $this->type;
    }
   

    public function setid($id) {
        $this->$id=$id;

    }
    public function setdescrp($descrp) {
        $this->$descrp=$descrp;

    }

    public function setnom($nom) {
        $this->$nom=$nom;

    }

    public function setimg($img) {
        $this->$img=$img;

    }
    public function settype($type) {
        $this->$type=$type;

    }
    
    

}



