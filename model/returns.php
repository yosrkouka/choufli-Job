<?php
class Returns
{
    private string $idRep;
    private string $userId;
    private string $statusR;
    private string $descriptionR;
    private string $dateR;
    private string $rep;
    private string $idRec; // Assuming this is a secondary key

    public function __construct(string $idRep, string $userId, string $statusR, string $descriptionR, string $dateR, string $rep, string $idRec)
    {
        $this->idRep = $idRep;
        $this->userId = $userId;
        $this->statusR = $statusR;
        $this->descriptionR = $descriptionR;
        $this->dateR = $dateR;
        $this->rep = $rep;
        $this->idRec = $idRec;
    }

    // Setter and Getter for $idRep
    public function setIdRep(string $idRep): void
    {
        $this->idRep = $idRep;
    }

    public function getIdRep(): string
    {
        return $this->idRep;
    }

    // Setter and Getter for $userId
    public function setUserId(string $userId): void
    {
        $this->userId = $userId;
    }

    public function getUserId(): string
    {
        return $this->userId;
    }

    // Setter and Getter for $statusR
    public function setStatusR(string $statusR): void
    {
        $this->statusR = $statusR;
    }

    public function getStatusR(): string
    {
        return $this->statusR;
    }

    // Setter and Getter for $descriptionR
    public function setDescriptionR(string $descriptionR): void
    {
        $this->descriptionR = $descriptionR;
    }

    public function getDescriptionR(): string
    {
        return $this->descriptionR;
    }

    // Setter and Getter for $dateR
    public function setDateR(string $dateR): void
    {
        $this->dateR = $dateR;
    }

    public function getDateR(): string
    {
        return $this->dateR;
    }

    // Setter and Getter for $rep
    public function setRep(string $rep): void
    {
        $this->rep = $rep;
    }

    public function getRep(): string
    {
        return $this->rep;
    }

    // Setter and Getter for $idRec
    public function setIdRec(string $idRec): void
    {
        $this->idRec = $idRec;
    }

    public function getIdRec(): string
    {
        return $this->idRec;
    }
}
?>
