<?php


class contrat{
    private int $id_contrat;
    private float $montant;
    private string $date_debut;
    private string $date_fin;
    private string $desc_contrat;
    private int $id_sponsor;

    
    public function __construct(int $id_contrat,string $date_debut,string $date_fin,float $montant,string $desc_contrat,int $id_sponsor)
    {
        $this->id_contrat = $id_contrat;
        $this->montant = $montant;
        $this->date_debut =$date_debut;
        $this->date_fin = $date_fin;
        $this->desc_contrat = $desc_contrat;
        $this->id_sponsor = $id_sponsor;


    }

    public  function getid_contrat(): int 
    {
        return $this->id_contrat;
    }

    public  function getmontant(): float  
    {
        return $this->montant;
    }

    public function getdate_debut(): string
    {
        return $this->date_debut;
    }
    public function getdate_fin(): string
    {
        return $this->date_fin;
    }
    
   
    public function getdesc_contrat(): string  
    {
        return $this->desc_contrat;
    }
    public function getid_sponsor(): int  
    {
        return $this->id_sponsor;
    }
   

    public function setid_contrat($id_contrat) {
        $this->$id_contrat=$id_contrat;

    }

    public function setmontant($montant) {
        $this->$montant=$montant;

    }

    public function setdate_debut($date_debut) {
        $this->$date_debut=$date_debut;

    }

    public function setdate_fin($date_fin) {
        $this->$date_fin=$date_fin;

    }
    public function setdesc_contrat($desc_contrat) {
        $this->$desc_contrat=$desc_contrat;

    }
    public function setid_sponsor($id_sponsor) {
        $this->$id_sponsor=$id_sponsor;

    }
    
    

}
?>

